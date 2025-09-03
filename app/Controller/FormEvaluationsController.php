<?php
App::uses('AppController', 'Controller');
/**
 * FormEvaluations Controller
 *
 * @property FormEvaluation $FormEvaluation
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class FormEvaluationsController extends AppController
{

	/**
	 * Components
	 *
	 * @var array
	 */
	public $components = array('Paginator', 'Session', 'Flash', 'RequestHandler');

	/**
	 * index method
	 *
	 * @return void
	 */
	public function index()
	{
		$this->FormEvaluation->recursive = 0;
		$this->set('formEvaluations', $this->paginate());
	}

	/**
	 * index method
	 *
	 * @return void
	 */
	public function index_evaluations()
	{

		$groupId = $this->Session->read('Auth.User.group_id');
		$personId = $this->Session->read('Auth.User.person_id');
		$period = $this->Session->read('Auth.User.period');

		if ($groupId == 5):
			$ministriesList = $this->FormEvaluation->AnswerWorkProgram->Person->find('all', array('conditions' => array('Person.parent_id' => $personId), 'group' => array('Person.ministry_id')));
			$ministryList = Hash::combine($ministriesList, '{n}.Ministry.id', '{n}.Ministry.id');
			$ministries = ($ministriesList) ? $this->FormEvaluation->AnswerWorkProgram->Person->Ministry->find('all', array('recursive' => 2, 'conditions' => array('Ministry.id IN' => $ministryList), 'order' => array('Ministry.name' => 'ASC'))) : NULL;
		else:
			$ministries = $this->FormEvaluation->AnswerWorkProgram->Person->Ministry->find('all', array('recursive' => 2, 'conditions' => array('Ministry.parent_id IS NOT NULL'), 'order' => array('Ministry.name' => 'ASC'))); //debug($ministries); exit;
		endif;  //debug($ministries); exit;

		$year = $period;

		$this->set(compact('ministries', 'year'));
	}

	/**
	 * index method
	 *
	 * @return void
	 */
	public function list_evaluations($view = 0)
	{

		$this->loadModel('Period');

		$groupId = $this->Session->read('Auth.User.group_id');
		$personId = $this->Session->read('Auth.User.person_id');
		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$period = $this->Session->read('Auth.User.period');
		$periodId = $this->Period->field('id', array('name' => $period));

		if ($groupId == 5): // Sectoialista
			$ministriesList = $this->FormEvaluation->AnswerWorkProgram->Person->find('all', array('conditions' => array('Person.parent_id' => $personId), 'group' => array('Person.ministry_id')));
			$ministryList = Hash::combine($ministriesList, '{n}.Ministry.id', '{n}.Ministry.id');
			$ministries = ($ministryList) ? $this->FormEvaluation->AnswerWorkProgram->Person->Ministry->find('all', array('recursive' => 2, 'conditions' => array('Ministry.id IN' => $ministryList), 'order' => array('Ministry.name' => 'ASC'))) : NULL;
		elseif ($groupId == 8): // Representante Ministerial
			$ministries = $this->FormEvaluation->AnswerWorkProgram->Person->Ministry->find('all', array('recursive' => 2, 'conditions' => array('Ministry.parent_id' => $ministryId), 'order' => array('Ministry.name' => 'ASC')));
		else:
			$ministries = $this->FormEvaluation->AnswerWorkProgram->Person->Ministry->find('all', array('recursive' => 2, 'conditions' => array('Ministry.parent_id IS NOT NULL'), 'order' => array('Ministry.name' => 'ASC'))); //debug($ministries); exit;
		endif;  //debug($ministries); exit;

		$year = $period;

		$this->set(compact('ministries', 'year', 'view', 'periodId'));
	}

	/**
	 * view method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function view($id = null)
	{
		if (!$this->FormEvaluation->exists($id)) {
			throw new NotFoundException(__('Invalid form evaluation'));
		}
		$options = array('conditions' => array('FormEvaluation.' . $this->FormEvaluation->primaryKey => $id));
		$this->set('formEvaluation', $this->FormEvaluation->find('first', $options));
	}

	/**
	 * add method
	 *
	 * @return void
	 */
	public function add()
	{
		if ($this->request->is('post')) {
			$this->FormEvaluation->create();
			if ($this->FormEvaluation->save($this->request->data)) {
				$this->Session->setFlash(__('The form evaluation has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The form evaluation could not be saved. Please, try again.'), 'flash/error');
			}
		}
		$evaluations = $this->FormEvaluation->Evaluation->find('list');
		$answerWorkPrograms = $this->FormEvaluation->AnswerWorkProgram->find('list');
		$this->set(compact('evaluations', 'answerWorkPrograms'));
	}

	/**
	 * edit method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function edit($id = null)
	{
		$this->FormEvaluation->id = $id;
		if (!$this->FormEvaluation->exists($id)) {
			throw new NotFoundException(__('Invalid form evaluation'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->FormEvaluation->save($this->request->data)) {
				$this->Session->setFlash(__('The form evaluation has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The form evaluation could not be saved. Please, try again.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('FormEvaluation.' . $this->FormEvaluation->primaryKey => $id));
			$this->request->data = $this->FormEvaluation->find('first', $options);
		}
		$evaluations = $this->FormEvaluation->Evaluation->find('list');
		$answerWorkPrograms = $this->FormEvaluation->AnswerWorkProgram->find('list');
		$this->set(compact('evaluations', 'answerWorkPrograms'));
	}

	/**
	 * delete method
	 *
	 * @throws NotFoundException
	 * @throws MethodNotAllowedException
	 * @param string $id
	 * @return void
	 */
	public function delete($id = null)
	{
		if (!$this->request->is('post')) {
			throw new MethodNotAllowedException();
		}
		$this->FormEvaluation->id = $id;
		if (!$this->FormEvaluation->exists()) {
			throw new NotFoundException(__('Invalid form evaluation'));
		}
		if ($this->FormEvaluation->delete()) {
			$this->Session->setFlash(__('Form evaluation deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Form evaluation was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}

	/**
	 * add method
	 *
	 * @return void
	 */
	public function list_pattern($ministryId = null)
	{

		$this->loadModel('Ministry');

		$period = $this->Session->read('Auth.User.period');
		//$personId = $this->FormEvaluation->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
		$periodId = $this->FormEvaluation->AnswerWorkProgram->Period->field('id', array('name' => $period));

		$peopleSector = $this->FormEvaluation->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $ministryId)));

		$count = 0;
		foreach ($peopleSector as $personIdSector):

			$countAswers = $this->FormEvaluation->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' => $periodId)));

			if ($countAswers > $count):
				$count = $countAswers;
				$personId = $personIdSector;
			endif;

		endforeach;

		$workPrograms = $this->FormEvaluation->AnswerWorkProgram->find('all', array(
			'conditions' => array('WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141', 'person_id' => $personId, 'period_id' => $periodId),
			'joins' => array(
				array(
					'alias' => 'Section',
					'table' => 'sections',
					'type' => 'LEFT',
					'conditions' => array(
						'Section.id = WorkProgram.section_id'
					),
				)
			),
			'fields' => array('*'),
			'order' => array('WorkProgram.order' => 'ASC')
		)); //debug($workPrograms);

		$openings = $this->active;
		$ministries = $this->Ministry->find('list', array('conditions' => array('parent_id IS NOT NULL'), 'order' => array('name' => 'ASC')));
		$ministryName = $this->Ministry->field('name', array('id' => $ministryId));

		$this->set(compact('workPrograms', 'openings', 'ministries', 'ministryId', 'ministryName'));
	}

	/**
	 * pattern_one method
	 *
	 * @return void
	 */
	public function pattern_one($section = null, $ministryId = null)
	{

		$this->loadModel('Ministry');

		$period = $this->Session->read('Auth.User.period');
		//$personId = $this->FormEvaluation->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
		$periodId = $this->FormEvaluation->AnswerWorkProgram->Period->field('id', array('name' => $period));
		$data = null;
		$peopleSector = $this->FormEvaluation->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $ministryId)));

		$count = 0;
		foreach ($peopleSector as $personIdSector):

			$countAswers = $this->FormEvaluation->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' => $periodId)));

			if ($countAswers > $count):
				$count = $countAswers;
				$personIdsAll[$personIdSector] = $personIdSector;
			endif;

		endforeach;

		if ($this->request->is('post')) { //debug($this->request->data); exit;
			if ($this->FormEvaluation->saveAll($this->request->data['FormEvaluation'])) {
				$this->Session->setFlash(__('La evaluación ha sido guardada.'), 'flash/success');
				$this->redirect(array('action' => 'list_pattern', $ministryId));
			} else {
				$this->Session->setFlash(__('La evaluación no se pudo guardar. Por favor, inténtelo nuevamente.'), 'flash/error');
			}
		} else {
			$data = $this->FormEvaluation->find('all', array('conditions' => array('Evaluation.order' => $section, 'type_evaluation_id' => '62684e76-f410-413a-9231-59cc85ff8141', 'AND' => array('OR' => array('AnswerWorkProgram.person_id' => $personIdsAll)), 'AnswerWorkProgram.period_id' => $periodId), 'order' => array('Evaluation.created' => 'ASC'))); //debug($data);
		}

		$measure = $this->FormEvaluation->AnswerWorkProgram->find('first', array('conditions' => array('AND' => array('OR' => array('AnswerWorkProgram.person_id' => $personIdsAll)), 'period_id' => $periodId, 'section' => $section . '.00', 'answer' => 1))); //debug($measure);
		$evaluations = ($data) ? $data : $this->FormEvaluation->Evaluation->find('all', array('conditions' => array('order' => $section, 'type_evaluation_id' => '62684e76-f410-413a-9231-59cc85ff8141'), 'order' => array('Evaluation.created' => 'ASC'))); //debug($evaluations);
		$options = array('Si' => 'Si', 'No' => 'No', 'No Aplica' => 'No Aplica');
		$ministryName = $this->Ministry->field('name', array('id' => $ministryId));

		$this->set(compact('evaluations', 'options', 'measure', 'ministryId', 'ministryName'));
	}

	/**
	 * pattern_two method
	 *
	 * @return void
	 */
	public function pattern_two($section = null, $ministryId = null)
	{

		$this->loadModel('Ministry');

		$period = $this->Session->read('Auth.User.period');
		//$personId = $this->FormEvaluation->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
		$periodId = $this->FormEvaluation->AnswerWorkProgram->Period->field('id', array('name' => $period));


		$peopleSector = $this->FormEvaluation->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $ministryId)));

		$count = 0;
		foreach ($peopleSector as $personIdSector):

			$countAswers = $this->FormEvaluation->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' => $periodId)));

			if ($countAswers > $count):
				$count = $countAswers;
				$personIdsAll[$personIdSector] = $personIdSector;
			endif;

		endforeach;

		$data = null;
		$measure = $this->FormEvaluation->AnswerWorkProgram->find('first', array('conditions' => array('AND' => array('OR' => array('AnswerWorkProgram.person_id' => $personIdsAll)), 'period_id' => $periodId, 'section' => $section . '.00', 'answer' => 1))); //debug($measure);

		if ($this->request->is('post')) { //debug($this->request->data); exit;
			if ($this->FormEvaluation->saveAll($this->request->data['FormEvaluation'])) {
				$this->Session->setFlash(__('La evaluación ha sido guardada.'), 'flash/success');
				$this->redirect(array('action' => 'list_pattern', $ministryId));
			} else {
				$this->Session->setFlash(__('La evaluación no se pudo guardar. Por favor, inténtelo nuevamente.'), 'flash/error');
			}
		} else {
			$data = $this->FormEvaluation->find('all', array('conditions' => array('type_evaluation_id' => '62684e9d-6a00-4b96-8a38-59cc85ff8141', 'AND' => array('OR' => array('AnswerWorkProgram.person_id' => $personIdsAll)), 'AnswerWorkProgram.period_id' => $periodId, 'answer_work_program_id' => $measure['AnswerWorkProgram']['id']), 'order' => array('Evaluation.created' => 'ASC'))); //debug($data);
		}

		$evaluations = ($data) ? $data : $this->FormEvaluation->Evaluation->find('all', array('conditions' => array('type_evaluation_id' => '62684e9d-6a00-4b96-8a38-59cc85ff8141'), 'order' => array('Evaluation.created' => 'ASC')));
		$options = array('Si' => 'Si', 'No' => 'No');
		$ministryName = $this->Ministry->field('name', array('id' => $ministryId));

		$this->set(compact('evaluations', 'options', 'measure', 'ministryId', 'ministryName'));
	}

	/**
	 * pattern_three method
	 *
	 * @return void
	 */
	public function pattern_three($section = null, $ministryId = null)
	{

		$this->loadModel('Ministry');

		$period = $this->Session->read('Auth.User.period');
		//$personId = $this->FormEvaluation->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
		$periodId = $this->FormEvaluation->AnswerWorkProgram->Period->field('id', array('name' => $period));

		$peopleSector = $this->FormEvaluation->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $ministryId)));

		$count = 0;
		foreach ($peopleSector as $personIdSector):

			$countAswers = $this->FormEvaluation->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' => $periodId)));

			if ($countAswers > $count):
				$count = $countAswers;
				$personIdsAll[$personIdSector] = $personIdSector;
			endif;

		endforeach;


		$data = null;
		$measure = $this->FormEvaluation->AnswerWorkProgram->find('first', array('conditions' => array('AND' => array('OR' => array('AnswerWorkProgram.person_id' => $personIdsAll)), 'period_id' => $periodId, 'section' => $section . '.00', 'answer' => 1))); //debug($measure);

		if ($this->request->is('post')) { //debug($this->request->data); exit;
			$this->FormEvaluation->create();
			if ($this->FormEvaluation->saveAll($this->request->data['FormEvaluation'])) {
				$this->Session->setFlash(__('La evaluación ha sido guardada.'), 'flash/success');
				$this->redirect(array('action' => 'list_pattern', $ministryId));
			} else {
				$this->Session->setFlash(__('La evaluación no se pudo guardar. Por favor, inténtelo nuevamente.'), 'flash/error');
			}
		} else {
			$data = $this->FormEvaluation->find('all', array('conditions' => array('type_evaluation_id' => '62684eb9-af2c-4867-afe8-59cc85ff8141', 'AND' => array('OR' => array('AnswerWorkProgram.person_id' => $personIdsAll)), 'AnswerWorkProgram.period_id' => $periodId, 'answer_work_program_id' => $measure['AnswerWorkProgram']['id']), 'order' => array('Evaluation.created' => 'ASC'))); //debug($data);
		}

		$evaluations = ($data) ? $data : $this->FormEvaluation->Evaluation->find('all', array('conditions' => array('type_evaluation_id' => '62684eb9-af2c-4867-afe8-59cc85ff8141'), 'order' => array('Evaluation.created' => 'ASC')));
		$options = array('Si' => 'Si', 'No' => 'No');
		$ministryName = $this->Ministry->field('name', array('id' => $ministryId));

		$this->set(compact('evaluations', 'options', 'measure', 'ministryId', 'ministryName'));
	}

	/**
	 * list_services method
	 *
	 * @return void
	 */
	public function list_services($levelId = null)
	{

		$this->loadModel('Person');
		$this->loadModel('Approval');

		$groupId = $this->Session->read('Auth.User.group_id');
		$personId = $this->Session->read('Auth.User.person_id');
		$period = $this->Session->read('Auth.User.period');

		if ($groupId == 5):
			$ministriesList = $this->FormEvaluation->AnswerWorkProgram->Person->find('all', array('conditions' => array('Person.parent_id' => $personId), 'group' => array('Person.ministry_id')));
			$ministryList = Hash::combine($ministriesList, '{n}.Ministry.id', '{n}.Ministry.id');
			$services = ($ministryList) ? $this->FormEvaluation->AnswerWorkProgram->Person->Ministry->find('all', array('recursive' => 2, 'conditions' => array('Ministry.id IN' => $ministryList), 'order' => array('Ministry.name' => 'ASC'))) : NULL;
		else:
			$services = $this->Person->Ministry->find('all', array('recursive' => 2, 'conditions' => array('Ministry.parent_id <>' => NULL)));
		endif;  //debug($services); exit;

		$ministries = $this->Person->Ministry->find('list', array('conditions' => array('parent_id IS NOT NULL')));
		$levels = $this->Approval->Level->find('list');
		$year = $period;
		$approve = $this->approve;

		$this->set(compact('services', 'levels', 'year', 'approve', 'levelId', 'ministries'));
	}

	/**
	 * list_services_view method
	 *
	 * @return void
	 */
	public function list_services_view()
	{

		$this->loadModel('Person');
		$this->loadModel('Approval');

		$groupId = $this->Session->read('Auth.User.group_id');
		$personId = $this->Session->read('Auth.User.person_id');
		$period = $this->Session->read('Auth.User.period');

		$services = $this->Person->Ministry->find('all', array('recursive' => 2, 'conditions' => array('Ministry.parent_id <>' => NULL))); //debug($services); exit;

		$ministries = $this->Person->Ministry->find('list', array('conditions' => array('parent_id IS NOT NULL')));
		$levels = $this->Approval->Level->find('list');
		$year = $period;
		$approve = $this->approve;

		$this->set(compact('services', 'levels', 'year', 'approve', 'levelId', 'ministries'));
	}

	/**
	 * pdf method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function pdf($id = null, $download = false, $dipres = null)
	{

		$this->loadModel('Ministry');
		$this->loadModel('Authority');

		$myMinistry = $this->Session->read('Auth.User.Person.ministry_id');
		$subrogance = $this->Session->read('Auth.User.Person.subrogance');
		$ministry = $this->Ministry->find('first', array('conditions' => array('Ministry.id' => $id)));
		$period = $this->Session->read('Auth.User.period');
		$periodId = $this->FormEvaluation->AnswerWorkProgram->Period->field('id', array('name' => $period));
		//$personId = $this->FormEvaluation->AnswerWorkProgram->Person->field('id', array('ministry_id' => $id, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));

		$peopleSector = $this->FormEvaluation->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $id)));

		$count = 0;
		foreach ($peopleSector as $personIdSector):

			$countAswers = $this->FormEvaluation->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' => $periodId)));

			if ($countAswers > $count):
				$count = $countAswers;
				$personId = $personIdSector;
			endif;

		endforeach;

		//$measures = $this->FormEvaluation->AnswerWorkProgram->find('all', array('conditions' => array('person_id' => $personId, 'period_id' => $periodId, 'answer' => 1, 'type_question_id' => '62559685-e228-4f9e-abb3-48580a220051'))); //debug($measures); exit;

		//$name = ($dipres == 1) ? $ministry['Ministry']['code'].'_Informe_Genero_'.$period.'.pdf' : $ministry['Ministry']['name'].'.pdf';
		$name = $ministry['Ministry']['code'] . '_Informe_Genero_' . $period . '.pdf';


		$this->pdfConfig = array(
			'download' => (!$download) ? false : true,
			'filename' => $name
		);

		$measures2 = $this->FormEvaluation->AnswerWorkProgram->find('all', array(
			'conditions' => array('WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141', 'person_id' => $personId, 'period_id' => $periodId),
			'joins' => array(
				array(
					'alias' => 'Section',
					'table' => 'sections',
					'type' => 'LEFT',
					'conditions' => array(
						'Section.id = WorkProgram.section_id'
					),
				)
			),
			'fields' => array('*'),
			'order' => array('WorkProgram.order' => 'ASC')
		)); //debug($measures2); exit;

		$personAuthorityId = $this->Ministry->Approval->field('person_id', array('level_id' => '62866383-d7e0-424a-9014-1d4085ff8141', 'ministry_id' => $id, 'period' => $period));
		$authority = $this->Authority->find('first', array('conditions' => array('Authority.person_id' => $personAuthorityId)));
		//debug($authority);exit;
		/*$authority = $this->Authority->find('first', array(
				  'conditions' => array('Authority.person_id' => $personAuthorityId),
				  'limit' => 1, // Devuelve un solo registro
				  'offset' => 1, // Omite el primer registro (índice 0)
				  'order' => array('Authority.created' => 'ASC') // Ordenar por fecha de creación (opcional)
			  ));*/




		$statusFP = $this->Ministry->Approval->find('first', array('conditions' => array('ministry_id' => $id, 'period' => $period, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141', 'view' => 0)));
		$statusSub = $this->Ministry->Approval->find('first', array('conditions' => array('ministry_id' => $id, 'period' => $period, 'level_id' => '62866383-d7e0-424a-9014-1d4085ff8141', 'view' => 0)));

		$this->set(compact('ministry', 'authority', 'statusFP', 'statusSub', 'myMinistry', 'measures2', 'subrogance', 'periodId'));

	}



	/**
	 * pdf method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function pattern_count($var = null, $patternNum = null, $ministryId = null, $negation = 0)
	{//debug($var);

		$period = $this->Session->read('Auth.User.period');
		$periodId = $this->FormEvaluation->AnswerWorkProgram->Period->field('id', array('name' => $period));
		//$personId = $this->FormEvaluation->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));

		$peopleSector = $this->FormEvaluation->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $ministryId)));

		$count = 0;
		foreach ($peopleSector as $personIdSector):

			$countAswers = $this->FormEvaluation->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' => $periodId)));

			if ($countAswers > $count):
				$count = $countAswers;
				$personIdsAll[$personIdSector] = $personIdSector;
			endif;

		endforeach;


		if ($negation == 0):
			if ($patternNum == 1):
				$pattern = $this->FormEvaluation->find('all', array('conditions' => array('type_evaluation_id' => '62684e76-f410-413a-9231-59cc85ff8141', 'AND' => array('OR' => array('person_id' => $personIdsAll)), 'period_id' => $periodId, 'answer_work_program_id' => $var, 'FormEvaluation.name' => 'No')));

				$patternQuery = $this->FormEvaluation->find('all', array('conditions' => array('type_evaluation_id' => '62684e76-f410-413a-9231-59cc85ff8141', 'AND' => array('OR' => array('person_id' => $personIdsAll)), 'period_id' => $periodId, 'answer_work_program_id' => $var)));
			elseif ($patternNum == 2): debug($var);
				$pattern = $this->FormEvaluation->find('all', array('conditions' => array('type_evaluation_id' => '62684e9d-6a00-4b96-8a38-59cc85ff8141', 'AND' => array('OR' => array('person_id' => $personIdsAll)), 'period_id' => $periodId, 'answer_work_program_id' => $var, 'FormEvaluation.name' => 'No')));

				$patternQuery = $this->FormEvaluation->find('all', array('conditions' => array('type_evaluation_id' => '62684e9d-6a00-4b96-8a38-59cc85ff8141', 'AND' => array('OR' => array('person_id' => $personIdsAll)), 'period_id' => $periodId, 'answer_work_program_id' => $var)));
			elseif ($patternNum == 3):
				$pattern = $this->FormEvaluation->find('all', array('conditions' => array('type_evaluation_id' => '62684eb9-af2c-4867-afe8-59cc85ff8141', 'AND' => array('OR' => array('person_id' => $personIdsAll)), 'period_id' => $periodId, 'answer_work_program_id' => $var, 'FormEvaluation.name' => 'No')));

				$patternQuery = $this->FormEvaluation->find('all', array('conditions' => array('type_evaluation_id' => '62684eb9-af2c-4867-afe8-59cc85ff8141', 'AND' => array('OR' => array('person_id' => $personIdsAll)), 'period_id' => $periodId, 'answer_work_program_id' => $var)));
			endif; debug(count($patternQuery));

			if (count(@$patternQuery) > 0):
				$countNot = (count($pattern) > 0) ? 'No' : 'Si';
			else:
				$countNot = '-';
			endif;

			return $countNot;

		else:
			if ($patternNum == 1):
				$pattern = $this->FormEvaluation->find('first', array('conditions' => array('type_evaluation_id' => '62684e76-f410-413a-9231-59cc85ff8141', 'AND' => array('OR' => array('person_id' => $personIdsAll)), 'period_id' => $periodId, 'answer_work_program_id' => $var, 'Evaluation.name' => 'Tabla Opinión Técnica de medidas No implementadas', 'FormEvaluation.name <>' => 'sin información')));
			elseif ($patternNum == 2):
				$pattern = $this->FormEvaluation->find('first', array('conditions' => array('type_evaluation_id' => '62684e9d-6a00-4b96-8a38-59cc85ff8141', 'AND' => array('OR' => array('person_id' => $personIdsAll)), 'period_id' => $periodId, 'answer_work_program_id' => $var, 'Evaluation.name' => 'Tabla Opinión Técnica de medidas No implementadas', 'FormEvaluation.name <>' => 'sin información')));
			elseif ($patternNum == 3):
				$pattern = $this->FormEvaluation->find('first', array('conditions' => array('type_evaluation_id' => '62684eb9-af2c-4867-afe8-59cc85ff8141', 'AND' => array('OR' => array('person_id' => $personIdsAll)), 'period_id' => $periodId, 'answer_work_program_id' => $var, 'Evaluation.name' => 'Tabla Opinión Técnica de medidas No implementadas', 'FormEvaluation.name <>' => 'sin información')));
			endif;

			$val = !empty($pattern['FormEvaluation']['name']) ? $pattern['FormEvaluation']['name'] . '<br><br>' : null;

			return $val;
		endif;
	}

	/**
	 * guide_status method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function guide_status($ministryId = null)
	{

		$period = $this->Session->read('Auth.User.period');
		$periodId = $this->FormEvaluation->AnswerWorkProgram->Period->field('id', array('name' => $period));
		$personId = $this->FormEvaluation->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141')); // Encargado PMG

		/*$workPrograms = $this->FormEvaluation->AnswerWorkProgram->find('all', array(
						'conditions' => array('WorkProgram.type_question_id' => '62559685-e228-4f9e-abb3-48580a220051', 'WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141', 'person_id' => $personId, 'period_id' => $periodId, 'answer' => 1),
						'fields' => array('*'),
						'order' => array('WorkProgram.order' => 'ASC')
					)); debug($workPrograms); exit;*/

		$workPrograms = $this->FormEvaluation->AnswerWorkProgram->find('all', array(
			'conditions' => array('WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141', 'person_id' => $personId, 'period_id' => $periodId),
			'joins' => array(
				array(
					'alias' => 'Section',
					'table' => 'sections',
					'type' => 'LEFT',
					'conditions' => array(
						'Section.id = WorkProgram.section_id'
					),
				)
			),
			'fields' => array('*'),
			'order' => array('WorkProgram.order' => 'ASC')
		)); //debug($workPrograms); exit;

		$countPattern = $countWorkPrograms = 0;
		if (!empty($workPrograms)):
			foreach ($workPrograms as $num => $workProgram):
				if (($workProgram['WorkProgram']['type_question_id'] == '62559685-e228-4f9e-abb3-48580a220051') and ($workProgram['AnswerWorkProgram']['answer']) and ($workPrograms[($num + 1)]['AnswerWorkProgram']['answer'])): // Tipo Indicador

					$patternOne = $this->FormEvaluation->find('first', array('conditions' => array('type_evaluation_id' => '62684e76-f410-413a-9231-59cc85ff8141', 'person_id' => $personId, 'period_id' => $periodId, 'answer_work_program_id' => $workProgram['AnswerWorkProgram']['id'])));

					$patternTwo = $this->FormEvaluation->find('first', array('conditions' => array('type_evaluation_id' => '62684e9d-6a00-4b96-8a38-59cc85ff8141', 'person_id' => $personId, 'period_id' => $periodId, 'answer_work_program_id' => $workProgram['AnswerWorkProgram']['id'])));

					$patternThree = $this->FormEvaluation->find('first', array('conditions' => array('type_evaluation_id' => '62684eb9-af2c-4867-afe8-59cc85ff8141', 'person_id' => $personId, 'period_id' => $periodId, 'answer_work_program_id' => $workProgram['AnswerWorkProgram']['id'])));

					$countWorkPrograms++;

					$countPattern += !empty($patternOne) ? 1 : 0;
					$countPattern += !empty($patternTwo) ? 1 : 0;
					$countPattern += !empty($patternThree) ? 1 : 0;

				endif;
			endforeach;
		endif;

		$countFormEvaluation = ($countWorkPrograms * 3);

		if (($countFormEvaluation == $countPattern) and ($countFormEvaluation > 0)):
			return '<span class="label label-success">Finalizada</span>';
		elseif ($countPattern == 0):
			return '<span class="label label-danger">No iniciada</span>';
		else:
			return '<span class="label label-warning">En proceso</span>';
		endif;

	}

	/**
	 * guide_status method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function description($id = null)
	{

		$this->loadModel('AnswerWorkProgram');

		$section = $this->AnswerWorkProgram->field('section', array('id' => $id));
		$personId = $this->AnswerWorkProgram->field('person_id', array('id' => $id));
		$periodId = $this->AnswerWorkProgram->field('period_id', array('id' => $id));

		$workPrograms = $this->AnswerWorkProgram->find(
			'all',
			array(
				'conditions' => array(
					'AnswerWorkProgram.work_program_id = WorkProgram.id',
					'AnswerWorkProgram.answer <>' => '',
					'AnswerWorkProgram.period_id' => $periodId,
					'AnswerWorkProgram.person_id' => $personId,
					'AnswerWorkProgram.section LIKE' => intval($section) . '.%',
					'AnswerWorkProgram.work_program_id IN ' => array('6183dfed-ccfc-48b4-a0fd-391085ff8141', '6183ded3-15ac-413d-82b7-391085ff8141')
				),
				'order' => array('AnswerWorkProgram.modified' => 'DESC'),
				'group' => array('section', 'work_program_id')
			)
		); //debug($workPrograms);

		$namesList = Hash::combine($workPrograms, '{n}.AnswerWorkProgram.section', '{n}.AnswerWorkProgram.answer'); //debug($namesList); //exit;

		return $namesList;

	}

	/**
	 * verifiers_status method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	/*public function verifiers_status($ministryId = null, $phase = null){

		   $period = $this->Session->read('Auth.User.period');
		   $periodId = $this->FormEvaluation->AnswerWorkProgram->Period->field('id', array('name' => $period));
		   $personId = $this->FormEvaluation->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141')); // Ecargado/a PMG

		   $workPrograms = $this->FormEvaluation->AnswerWorkProgram->find('all', array(
			   'conditions' => array('WorkProgram.section_id' => '6183cc6d-2ec0-4972-b4f9-391085ff8141', 'person_id' => $personId, 'period_id' => $periodId),
			   'fields' => array('*'),
			   'order' => array('WorkProgram.order' => 'ASC')
		   )); //debug($workPrograms); exit;
		   
		   $countAttachments = 0;

		   if(!empty($workPrograms)):
			   foreach($workPrograms as $workProgram):
				   $attach = count($workProgram['Attachment']);
				   if(!empty($phase)):
					   foreach($workProgram['Attachment'] as $attachment):
						   if($attachment['attachment_type_id'] == '634959d4-a6e0-4290-89df-32b03438719f'):
							   $countAttachments++;
							   break;
						   endif;
					   endforeach;
				   else:
					   if($attach > 0):
						   $countAttachments++;
						   break;
					   endif;
				   endif;
			   endforeach;
		   endif;		


		   if(($countAttachments > 0)):
			   return '<span class="label label-success">En Proceso</span>';
		   else:
			   return '<span class="label label-danger">No iniciada</span>';	
		   endif;		

	   }*/
	public function verifiers_status($ministryId = null, $phase = null)
	{
		$period = $this->Session->read('Auth.User.period');
		$periodId = $this->FormEvaluation->AnswerWorkProgram->Period->field('id', array('name' => $period));

		// Obtener todos los usuarios del sector
		$peopleSector = $this->FormEvaluation->AnswerWorkProgram->Person->find('list', array(
			'fields' => array('Person.id', 'Person.id'),
			'conditions' => array('Person.ministry_id' => $ministryId)
		));

		// Obtener todos los WorkPrograms relacionados con estos usuarios
		$workPrograms = $this->FormEvaluation->AnswerWorkProgram->find('all', array(
			'conditions' => array(
				'WorkProgram.section_id' => '6183cc6d-2ec0-4972-b4f9-391085ff8141',
				'person_id' => $peopleSector, // Considerar múltiples usuarios
				'period_id' => $periodId
			),
			'fields' => array('*'),
			'order' => array('WorkProgram.order' => 'ASC')
		));

		$countAttachments = 0;

		if (!empty($workPrograms)) {
			foreach ($workPrograms as $workProgram) {
				$attach = count($workProgram['Attachment']);
				if (!empty($phase)) {
					foreach ($workProgram['Attachment'] as $attachment) {
						if ($attachment['attachment_type_id'] == '634959d4-a6e0-4290-89df-32b03438719f') {
							$countAttachments++;
							break;
						}
					}
				} else {
					if ($attach > 0) {
						$countAttachments++;
						break;
					}
				}
			}
		}

		// Determinar el estado en función de los adjuntos
		if (($countAttachments > 0)) {
			return '<span class="label label-success">En Proceso</span>';
		} else {
			return '<span class="label label-danger">No iniciada</span>';
		}
	}



}
