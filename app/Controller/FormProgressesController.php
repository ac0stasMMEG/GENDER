<?php
App::uses('AppController', 'Controller');
/**
 * FormProgresses Controller
 *
 * @property FormProgress $FormProgress
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class FormProgressesController extends AppController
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
		$this->FormProgress->recursive = 0;
		$this->set('formProgresses', $this->paginate());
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
		if (!$this->FormProgress->exists($id)) {
			throw new NotFoundException(__('Invalid form progress'));
		}
		$options = array('conditions' => array('FormProgress.' . $this->FormProgress->primaryKey => $id));
		$this->set('formProgress', $this->FormProgress->find('first', $options));
	}

	/**
	 * add method
	 *
	 * @return void
	 */
	public function add()
	{
		if ($this->request->is('post')) {
			$this->FormProgress->create();
			if ($this->FormProgress->save($this->request->data)) {
				$this->Session->setFlash(__('The form progress has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The form progress could not be saved. Please, try again.'), 'flash/error');
			}
		}
		$progresses = $this->FormProgress->Progress->find('list');
		$answerWorkPrograms = $this->FormProgress->AnswerWorkProgram->find('list');
		$this->set(compact('progresses', 'answerWorkPrograms'));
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
		$this->FormProgress->id = $id;
		if (!$this->FormProgress->exists($id)) {
			throw new NotFoundException(__('Invalid form progress'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->FormProgress->save($this->request->data)) {
				$this->Session->setFlash(__('The form progress has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The form progress could not be saved. Please, try again.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('FormProgress.' . $this->FormProgress->primaryKey => $id));
			$this->request->data = $this->FormProgress->find('first', $options);
		}
		$progresses = $this->FormProgress->Progress->find('list');
		$answerWorkPrograms = $this->FormProgress->AnswerWorkProgram->find('list');
		$this->set(compact('progresses', 'answerWorkPrograms'));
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
		$this->FormProgress->id = $id;
		if (!$this->FormProgress->exists()) {
			throw new NotFoundException(__('Invalid form progress'));
		}
		if ($this->FormProgress->delete()) {
			$this->Session->setFlash(__('Form progress deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Form progress was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}

	/**
	 * add method
	 *
	 * @return void
	 */
	public function list_items($ministryId = null)
	{
		$this->loadModel('PersonMessage');

		$period = $this->Session->read('Auth.User.period');
		$periodId = $this->FormProgress->AnswerWorkProgram->Period->field('id', array('name' => $period));
		$groupId = $this->Session->read('Auth.User.group_id');


		//$personId = $this->FormProgress->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
		$peopleSector = $this->FormProgress->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $ministryId)));

		$count = 0;
		foreach ($peopleSector as $personIdSector):

			$countAswers = $this->FormProgress->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' => $periodId)));

			if ($countAswers > $count):
				$count = $countAswers;
				$personId = $personIdSector;
			endif;

		endforeach;



		$workPrograms = $this->FormProgress->AnswerWorkProgram->find('all', array(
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
		$max = $this->FormProgress->AnswerWorkProgram->Period->field('committed', array('name' => $period));
		$sendSectorialist = $this->PersonMessage->find('first', array('conditions' => array('phase' => 2, 'message_type_id' => '6512ebaa-99c4-4db4-8661-59c43438719f', 'period_id' => $periodId))); //debug($sendSectorialist); exit;

		$this->set(compact('workPrograms', 'openings', 'max', 'groupId', 'ministryId', 'sendSectorialist'));
	}

	/**
	 * list_items_evaluations method
	 *
	 * @return void
	 */
	public function list_items_evaluations($ministryId = null)
	{

		$this->loadModel('Ministry');

		$period = $this->Session->read('Auth.User.period');
		$ministryName = $this->Ministry->field('name', array('id' => $ministryId));
		//$personId = $this->FormProgress->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
		$groupId = $this->Session->read('Auth.User.group_id');
		$periodId = $this->FormProgress->AnswerWorkProgram->Period->field('id', array('name' => $period));

		$peopleSector = $this->FormProgress->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $ministryId)));

		$count = 0;
		foreach ($peopleSector as $personIdSector):

			$countAswers = $this->FormProgress->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' => $periodId)));

			if ($countAswers > $count):
				$count = $countAswers;
				$personId = $personIdSector;
			endif;

		endforeach;

		$workPrograms = $this->FormProgress->AnswerWorkProgram->find('all', array(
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
		$max = $this->FormProgress->AnswerWorkProgram->Period->field('committed', array('name' => $period));
		$this->set(compact('workPrograms', 'openings', 'max', 'groupId', 'ministryId', 'ministryName'));
	}

	/**
	 * edit method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function items($section = null, $ministryId = null)
	{

		$period = $this->Session->read('Auth.User.period');
		//$personId = $this->FormProgress->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
		$groupId = $this->Session->read('Auth.User.group_id');
		$periodId = $this->FormProgress->AnswerWorkProgram->Period->field('id', array('name' => $period));

		$peopleSector = $this->FormProgress->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $ministryId)));

		$count = 0;
		foreach ($peopleSector as $personIdSector):

			$countAswers = $this->FormProgress->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' => $periodId)));

			if ($countAswers > $count):
				$count = $countAswers;
				$personId = $personIdSector;
			endif;

		endforeach;



		$measure = $this->FormProgress->AnswerWorkProgram->find('first', array('conditions' => array('person_id' => $personId, 'period_id' => $periodId, 'section' => $section, 'answer' => 1))); //debug($measure);

		$workPrograms = $this->FormProgress->AnswerWorkProgram->find(
			'all',
			array(
				'conditions' => array(
					'AnswerWorkProgram.work_program_id = WorkProgram.id',
					'AnswerWorkProgram.period_id' => $periodId,
					'AnswerWorkProgram.person_id' => $personId,
					'AnswerWorkProgram.section LIKE' => intval($section) . '.%',
					'AnswerWorkProgram.work_program_id' => '61f82722-3a68-4874-9307-1cc485ff8141'
				),
				'order' => array('AnswerWorkProgram.modified' => 'DESC')
			)
		); //debug($workPrograms);   

		$this->set(compact('workPrograms', 'measure', 'sectionNew', 'groupId', 'ministryId'));
	}

	/**
	 * items_evaluations method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function items_evaluations($section = null, $ministryId = null)
	{

		$this->loadModel('Ministry');

		$period = $this->Session->read('Auth.User.period');
		$ministryName = $this->Ministry->field('name', array('id' => $ministryId));
		//$personId = $this->FormProgress->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
		$groupId = $this->Session->read('Auth.User.group_id');
		$periodId = $this->FormProgress->AnswerWorkProgram->Period->field('id', array('name' => $period));

		$peopleSector = $this->FormProgress->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $ministryId)));

		$count = 0;
		foreach ($peopleSector as $personIdSector):

			$countAswers = $this->FormProgress->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' => $periodId)));

			if ($countAswers > $count):
				$count = $countAswers;
				$personId = $personIdSector;
			endif;

		endforeach;

		$measure = $this->FormProgress->AnswerWorkProgram->find('first', array('conditions' => array('person_id' => $personId, 'period_id' => $periodId, 'section' => $section, 'answer' => 1))); //debug($measure);

		$workPrograms = $this->FormProgress->AnswerWorkProgram->find(
			'all',
			array(
				'conditions' => array(
					'AnswerWorkProgram.work_program_id = WorkProgram.id',
					'AnswerWorkProgram.period_id' => $periodId,
					'AnswerWorkProgram.person_id' => $personId,
					'AnswerWorkProgram.section LIKE' => intval($section) . '.%',
					'AnswerWorkProgram.work_program_id' => '61f82722-3a68-4874-9307-1cc485ff8141'
				),
				'order' => array('AnswerWorkProgram.modified' => 'DESC')
			)
		); //debug($workPrograms);   

		$this->set(compact('workPrograms', 'measure', 'sectionNew', 'groupId', 'ministryId', 'ministryName', 'section'));
	}

	/**
	 * edit method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function items_progress($id = null, $action = 0)
	{

		$this->loadModel('Attachment');
		$this->loadModel('DetailVariable');

		App::import('Controller', 'Attachments');
		$attachController = new AttachmentsController;

		$dataAttach = null;
		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');

		if ($this->request->is('post') || $this->request->is('put')) { //debug($this->request->data); exit;
			if ($this->FormProgress->saveAll($this->request->data['FormProgress'])) {

				foreach ($this->request->data['Attachment']['data'] as $attachemnts):
					if ($attachemnts['name']):

						$attachController->attach_file($attachemnts);

					endif;
				endforeach;


				$this->Session->setFlash(__('El avance ha sido guardado.'), 'flash/success');
				$this->redirect(array('action' => 'list_items', $ministryId));
			} else {
				$this->Session->setFlash(__('El avance no pudo ser guardado. Por favor, inténtelo nuevamente'), 'flash/error');
			}
		} else {
			$data = $this->FormProgress->find('all', array('conditions' => array('Progress.action' => $action, 'FormProgress.answer_work_program_id' => $id), 'order' => array('Progress.order' => 'ASC'))); //debug($data);

			$dataAttach = $this->Attachment->find('all', array('conditions' => array('Attachment.answer_work_program_id' => $id, 'Attachment.attachment_type_id' => '6261bd64-b64c-44a0-9c74-59cc85ff8141', 'Attachment.view' => 1))); //debug($dataAttach);
		}

		$maxUpload = $this->DetailVariable->field('name', array('id' => '63c6da31-eb50-4d31-802e-430c3438719f'));
		$item = $this->FormProgress->AnswerWorkProgram->find('first', array('conditions' => array('AnswerWorkProgram.id' => $id)));
		$progresses = ($data) ? $data : $this->FormProgress->Progress->find('all', array('conditions' => array('action' => $action), 'order' => array('Progress.order' => 'ASC')));

		$this->set(compact('progresses', 'id', 'item', 'action', 'dataAttach', 'ministryId', 'maxUpload'));
	}

	/**
	 * items_progress_evaluations method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function items_progress_evaluations($id = null, $action = 0)
	{

		$this->loadModel('Attachment');
		$this->loadModel('DetailVariable');

		App::import('Controller', 'Attachments');
		$attachController = new AttachmentsController;

		$dataAttach = null;
		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');

		if ($this->request->is('post') || $this->request->is('put')) { //debug($this->request->data); exit;

			foreach ($this->request->data['Attachment']['data'] as $attachemnts):
				if ($attachemnts['name']):
					$attachController->attach_file($attachemnts);
				endif;
			endforeach;

			$this->Session->setFlash(__('El avance ha sido guardado.'), 'flash/success');
			$this->redirect($this->referer());
		} else {
			$dataAttach = $this->Attachment->find('all', array('conditions' => array('Attachment.answer_work_program_id' => $id, 'Attachment.attachment_type_id' => '634959d4-a6e0-4290-89df-32b03438719f', 'view' => 1))); //debug($dataAttach);
		}

		$typeMeasure = $this->FormProgress->AnswerWorkProgram->find('first', array('conditions' => array('AnswerWorkProgram.id' => $id))); //debug($workPrograms);  
		$section = $typeMeasure['AnswerWorkProgram']['section'];
		$personId = $typeMeasure['AnswerWorkProgram']['person_id'];
		$peridoId = $typeMeasure['AnswerWorkProgram']['period_id'];
		$type = $typeMeasure['AnswerWorkProgram']['answer'];

		$number = $this->requestAction(array('controller' => 'answer_work_programs', 'action' => 'find_field'), array($section, $personId, $peridoId, 'number'));
		$name = $this->requestAction(array('controller' => 'answer_work_programs', 'action' => 'find_field'), array($section, $personId, $peridoId, 'name'));

		$item = $this->FormProgress->AnswerWorkProgram->find('first', array('conditions' => array('AnswerWorkProgram.id' => $id)));
		$maxUpload = $this->DetailVariable->field('name', array('id' => '63c6da31-eb50-4d31-802e-430c3438719f'));


		$this->set(compact('progresses', 'id', 'item', 'action', 'dataAttach', 'ministryId', 'number', 'name', 'maxUpload'));
	}

	/**
	 * items_progress_view method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function items_progress_view($id = null, $action = 0)
	{

		$this->loadModel('Attachment');

		App::import('Controller', 'Attachments');
		$attachController = new AttachmentsController;

		$id = !empty($this->params['data']['id']) ? $this->params['data']['id'] : $id;
		$op = !empty($this->params['data']['id']) ? true : null;
		!empty($this->params['data']['id']) ? $action = 1 : null;

		$data = $this->FormProgress->find('all', array('conditions' => array('Progress.action' => $action, 'FormProgress.answer_work_program_id' => $id), 'order' => array('Progress.order' => 'ASC'))); //debug($data);
		$dataAttach = $this->Attachment->find('all', array('conditions' => array('Attachment.answer_work_program_id' => $id, 'attachment_type_id' => '6261bd64-b64c-44a0-9c74-59cc85ff8141', 'view' => 1))); //debug($dataAttach);
		$item = $this->FormProgress->AnswerWorkProgram->find('first', array('conditions' => array('AnswerWorkProgram.id' => $id))); //debug($item);
		$progresses = ($data) ? $data : $this->FormProgress->Progress->find('all', array('conditions' => array('action' => $action), 'order' => array('Progress.order' => 'ASC')));
		$ministryId = $item['Person']['ministry_id'];

		$this->set(compact('progresses', 'id', 'item', 'action', 'dataAttach', 'ministryId'));

		is_null($op) ? null : $this->render('/Elements/form', 'ajax');
	}

	/**
	 * items_progress_evaluations_view method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function items_progress_evaluations_view($id = null, $action = 0)
	{

		$this->loadModel('Attachment');
		$this->loadModel('Ministry');

		App::import('Controller', 'Attachments');
		$attachController = new AttachmentsController;

		$typeMeasure = $this->FormProgress->AnswerWorkProgram->find('first', array('conditions' => array('AnswerWorkProgram.id' => $id)));
		$section = $typeMeasure['AnswerWorkProgram']['section'];
		$numSection = intval($section);
		$personId = $typeMeasure['AnswerWorkProgram']['person_id'];
		$peridoId = $typeMeasure['AnswerWorkProgram']['period_id'];
		$workProgramId = $typeMeasure['AnswerWorkProgram']['work_program_id'];
		$type = $typeMeasure['AnswerWorkProgram']['answer'];

		$item = $this->FormProgress->AnswerWorkProgram->find('first', array('conditions' => array('AnswerWorkProgram.id' => $id))); //debug($item);
		$ministryId = $item['Person']['ministry_id'];
		$ministryName = $this->Ministry->field('name', array('id' => $ministryId));

		$peopleSector = $this->FormProgress->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $ministryId)));

		$count = 0;
		foreach ($peopleSector as $personIdSector):

			$countAswers = $this->FormProgress->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' => $peridoId)));

			if ($countAswers > $count):
				$count = $countAswers;
				$personIdsAll[$personIdSector] = $personIdSector;
			endif;

		endforeach;

		$ids = $this->FormProgress->AnswerWorkProgram->find('list', array('field' => array('AnswerWorkProgram.id', 'AnswerWorkProgram.id'), 'conditions' => array('AnswerWorkProgram.period_id' => $peridoId, 'AnswerWorkProgram.work_program_id' => $workProgramId, 'AnswerWorkProgram.section LIKE' => $numSection . '.%', 'AND' => array('OR' => array('AnswerWorkProgram.person_id' => $personIdsAll)))));

		$number = $this->requestAction(array('controller' => 'answer_work_programs', 'action' => 'find_field'), array($section, $personId, $peridoId, 'number'));
		$name = $this->requestAction(array('controller' => 'answer_work_programs', 'action' => 'find_field'), array($section, $personId, $peridoId, 'name'));
		$dataAttach = $this->Attachment->find('all', array('conditions' => array('AND' => array('OR' => array('Attachment.answer_work_program_id' => $ids)), 'attachment_type_id' => '634959d4-a6e0-4290-89df-32b03438719f', 'view' => 1))); //debug($dataAttach);



		$this->set(compact('id', 'item', 'action', 'dataAttach', 'ministryId', 'number', 'name', 'ministryName'));
	}




	/**
	 * items_progress_evaluations_view method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	/*public function checkers_pdf($ministryId = null)
	   {

		   $this->loadModel('Attachment');
		   $this->loadModel('Ministry');

		   $personPMG = $this->FormProgress->AnswerWorkProgram->Person->find('first', array('conditions' => array('Person.ministry_id' => $ministryId, 'Person.charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'))); //debug($personPMG); exit;

		   $period = $this->Session->read('Auth.User.period');
		   $ministry = $this->Ministry->find('first', array('conditions' => array('Ministry.id' => $ministryId)));
		   $personId = $this->FormProgress->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
		   $periodId = $this->FormProgress->AnswerWorkProgram->Period->field('id', array('name' => $period));

		   $workPrograms = $this->FormProgress->AnswerWorkProgram->find(
			   'all',
			   array(
				   'conditions' => array(
					   'AnswerWorkProgram.work_program_id = WorkProgram.id',
					   'AnswerWorkProgram.period_id' => $periodId,
					   'AnswerWorkProgram.person_id' => $personId,
					   'AnswerWorkProgram.work_program_id' => '61f82722-3a68-4874-9307-1cc485ff8141'
				   ),
				   'order' => array('AnswerWorkProgram.modified' => 'DESC')
			   )
		   ); //debug($workPrograms); exit;

		   $this->set(compact('workPrograms', 'ministry', 'personPMG'));
	   }*/
	public function checkers_pdf($ministryId = null)
	{
		$this->loadModel('Attachment');
		$this->loadModel('Ministry');

		// Obtener todos los usuarios del sector relacionados al ministerio
		$peopleSector = $this->FormProgress->AnswerWorkProgram->Person->find('list', array(
			'fields' => array('Person.id', 'Person.id'),
			'conditions' => array('Person.ministry_id' => $ministryId)
		));

		// Obtener el período actual
		$period = $this->Session->read('Auth.User.period');
		$periodId = $this->FormProgress->AnswerWorkProgram->Period->field('id', array('name' => $period));

		// Información del ministerio y del encargado PMG
		$ministry = $this->Ministry->find('first', array('conditions' => array('Ministry.id' => $ministryId)));
		$personPMG = $this->FormProgress->AnswerWorkProgram->Person->find('first', array(
			'conditions' => array(
				'Person.ministry_id' => $ministryId,
				'Person.charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'
			)
		));

		// Obtener todas las respuestas de los usuarios del sector
		$workPrograms = $this->FormProgress->AnswerWorkProgram->find('all', array(
			'conditions' => array(
				'AnswerWorkProgram.person_id' => $peopleSector,
				'AnswerWorkProgram.period_id' => $periodId,
				'AnswerWorkProgram.work_program_id' => '61f82722-3a68-4874-9307-1cc485ff8141'
			),
			'order' => array('AnswerWorkProgram.modified' => 'DESC')
		));

		// Depuración (opcional)
		// debug($workPrograms); exit;

		// Pasar datos a la vista
		$this->set(compact('workPrograms', 'ministry', 'personPMG'));
	}

}
