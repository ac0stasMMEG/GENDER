<?php
App::uses('AppController', 'Controller');
/**
 * FormFeedbacks Controller
 *
 * @property FormFeedback $FormFeedback
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class FormFeedbacksController extends AppController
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
		$this->FormFeedback->recursive = 0;
		$this->set('formFeedbacks', $this->paginate());
	}

	/**
	 * index method
	 *
	 * @return void
	 */
	public function index_feedback()
	{

		$groupId = $this->Session->read('Auth.User.group_id');
		$personId = $this->Session->read('Auth.User.person_id');
		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$period = $this->Session->read('Auth.User.period');

		if ($groupId == 5): // Sectorialista
			$ministriesList = $this->FormFeedback->AnswerWorkProgram->Person->find('all', array('conditions' => array('Person.parent_id' => $personId), 'group' => array('Person.ministry_id')));
			$ministryList = Hash::combine($ministriesList, '{n}.Ministry.id', '{n}.Ministry.id');
			$ministries = $this->FormFeedback->AnswerWorkProgram->Person->Ministry->find('all', array('recursive' => 2, 'conditions' => array('Ministry.id IN' => $ministryList), 'order' => array('Ministry.name' => 'ASC')));
		elseif ($groupId == 8): // Representante Ministerial
			$ministries = $this->FormFeedback->AnswerWorkProgram->Person->Ministry->find('all', array('recursive' => 2, 'conditions' => array('Ministry.parent_id' => $ministryId), 'order' => array('Ministry.name' => 'ASC')));
		else:
			$ministries = $this->FormFeedback->AnswerWorkProgram->Person->Ministry->find('all', array('recursive' => 2, 'conditions' => array('Ministry.parent_id IS NOT NULL'), 'order' => array('Ministry.name' => 'ASC')));
		endif;  //debug($ministries); exit;

		$year = $period;

		$this->set(compact('ministries', 'year'));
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
		if (!$this->FormFeedback->exists($id)) {
			throw new NotFoundException(__('Invalid form feedback'));
		}
		$options = array('conditions' => array('FormFeedback.' . $this->FormFeedback->primaryKey => $id));
		$this->set('formFeedback', $this->FormFeedback->find('first', $options));
	}

	/**
	 * add method
	 *
	 * @return void
	 */
	public function add($ministryId = null)
	{

		$this->loadModel('Ministry');

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			$datas = $this->request->data['FormFeedback'];

			foreach ($datas as $num => $data):
				if (is_array($data['name'])):
					$this->request->data['FormFeedback'][$num]['name'] = implode("/", $data['name']);
				endif;
			endforeach;	//debug($this->request->data); exit;

			if ($this->FormFeedback->saveAll($this->request->data['FormFeedback'])) {
				$this->Session->setFlash(__('El informe de avance se ha ingresado correctamente.'), 'flash/success');
				$this->redirect(array('action' => 'index_feedback'));
			} else {
				$this->Session->setFlash(__('EL inform de avance no se pudo guardar. Por favor, inténtelo nuevamnete.'), 'flash/error');
			}
		}

		$period = $this->Session->read('Auth.User.period');
		$periodId = $this->FormFeedback->AnswerWorkProgram->Period->field('id', array('name' => $period));
		$personId = $this->FormFeedback->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));

		$feedbacks = $this->FormFeedback->Feedback->find('all', array('order' => array('Feedback.order' => 'ASC'))); //debug($feedbacks);
		$measures = $this->FormFeedback->AnswerWorkProgram->find('all', array('conditions' => array('person_id' => $personId, 'period_id' => $periodId, 'WorkProgram.type_question_id' => '62559685-e228-4f9e-abb3-48580a220051'), 'order' => array('section' => 'ASC'))); //debug($measures);

		$data = $this->FormFeedback->AnswerWorkProgram->find(
			'all',
			array(
				'conditions' => array(
					'WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141',
					'WorkProgram.type_question_id' => '62559685-e228-4f9e-abb3-48580a220051',
					'person_id' => $personId,
					'period_id' => $periodId
				),
				'order' => array('WorkProgram.order' => 'ASC'),
				'joins' => array(
					array(
						'alias' => 'FormFeedback',
						'table' => 'form_feedbacks',
						'type' => 'LEFT',
						'conditions' => array(
							'FormFeedback.answer_work_program_id = AnswerWorkProgram.id'
						),
					)
				),
				'fields' => array('*')
			)
		); //debug($data);

		$workPrograms = $this->FormFeedback->AnswerWorkProgram->find('all', array(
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
		));

		foreach ($workPrograms as $num => $question):
			if ($question['WorkProgram']['type_question_id'] == '62559685-e228-4f9e-abb3-48580a220051'):
				$id = $question['WorkProgram']['id'];
				$value = $question['AnswerWorkProgram']['answer'];
				$value2 = $workPrograms[($num + 1)]['AnswerWorkProgram']['answer'];

				$tools[$id][1] = $value;
				$tools[$id][2] = $value2;
			endif;
		endforeach; //debug($tools);

		for ($section = 1; $section <= 8; $section++):
			$actions[$section] = $this->FormFeedback->AnswerWorkProgram->find(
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
			);
		endfor; //debug($actions);

		$values = Hash::combine($data, '{n}.FormFeedback.feedback_id', '{n}', '{n}.WorkProgram.id');//debug($values);
		$openings = $this->active;
		$criterions = $this->criterions;
		$ministry = $this->Ministry->find('first', array('conditions' => array('Ministry.id' => $ministryId)));

		$this->set(compact('feedbacks', 'measures', 'openings', 'criterions', 'values', 'ministry', 'tools', 'actions'));
	}

	/**
	 * edit method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function edit($ministryId = null)
	{

		$this->loadModel('Ministry');

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			$datas = $this->request->data['FormFeedback'];

			foreach ($datas as $num => $data):
				if (is_array($data['name'])):
					$this->request->data['FormFeedback'][$num]['name'] = implode("/", $data['name']);
				endif;
			endforeach;	//debug($this->request->data); exit;

			if ($this->FormFeedback->saveAll($this->request->data['FormFeedback'])) {
				$this->Session->setFlash(__('El informe de avance se ha ingresado correctamente.'), 'flash/success');
				$this->redirect(array('action' => 'index_feedback'));
			} else {
				$this->Session->setFlash(__('EL inform de avance no se pudo guardar. Por favor, inténtelo nuevamnete.'), 'flash/error');
			}
		}

		$period = $this->Session->read('Auth.User.period');
		$periodId = $this->FormFeedback->AnswerWorkProgram->Period->field('id', array('name' => $period));
		//$personId = $this->FormFeedback->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
		$peopleSector = $this->FormFeedback->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $ministryId)));
		$count = 0;
        foreach($peopleSector as $personIdSector):
            
            $countAswers = $this->FormFeedback->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' =>  $periodId)));

            if($countAswers > $count):
                $count = $countAswers;
                $personId = $personIdSector;
            endif;

        endforeach; 

		$feedbacks = $this->FormFeedback->Feedback->find('all', array('order' => array('Feedback.order' => 'ASC'))); //debug($feedbacks);
		$measures = $this->FormFeedback->AnswerWorkProgram->find('all', array('conditions' => array('person_id' => $personId, 'period_id' => $periodId, 'WorkProgram.type_question_id' => '62559685-e228-4f9e-abb3-48580a220051'))); //debug($measures);

		$data = $this->FormFeedback->AnswerWorkProgram->find(
			'all',
			array(
				'conditions' => array(
					'WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141',
					'WorkProgram.type_question_id' => '62559685-e228-4f9e-abb3-48580a220051',
					'person_id' => $personId,
					'period_id' => $periodId
				),
				'order' => array('WorkProgram.order' => 'ASC'),
				'joins' => array(
					array(
						'alias' => 'FormFeedback',
						'table' => 'form_feedbacks',
						'type' => 'LEFT',
						'conditions' => array(
							'FormFeedback.answer_work_program_id = AnswerWorkProgram.id'
						),
					)
				),
				'fields' => array('*')
			)
		); //debug($data);
		$values = Hash::combine($data, '{n}.FormFeedback.feedback_id', '{n}', '{n}.WorkProgram.id');
		//debug($values);
		$openings = $this->active;
		$criterions = $this->criterions;
		$ministry = $this->Ministry->find('first', array('conditions' => array('Ministry.id' => $ministryId)));

		$this->set(compact('feedbacks', 'measures', 'openings', 'criterions', 'values', 'ministry'));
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
		$this->FormFeedback->id = $id;
		if (!$this->FormFeedback->exists()) {
			throw new NotFoundException(__('Invalid form feedback'));
		}
		if ($this->FormFeedback->delete()) {
			$this->Session->setFlash(__('Form feedback deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Form feedback was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}

	/**
	 * pdf method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function pdf($ministryId = null)
	{

		$this->layout = false;

		$this->loadModel('Ministry');
		$this->loadModel('PersonMessage');

		$period = $this->Session->read('Auth.User.period');
		$periodId = $this->FormFeedback->AnswerWorkProgram->Period->field('id', array('name' => $period));
		//$personId = $this->FormFeedback->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));

		$peopleSector = $this->FormFeedback->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $ministryId)));
        
        $count = 0;
        foreach($peopleSector as $personIdSector):
            
            $countAswers = $this->FormFeedback->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' =>  $periodId)));

            if($countAswers > $count):
                $count = $countAswers;
                $personId = $personIdSector;
            endif;

        endforeach;   

		$personPMG = $this->FormFeedback->AnswerWorkProgram->Person->find('first', array('conditions' => array('Person.ministry_id' => $ministryId, 'Person.charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'))); //debug($personPMG); exit;
		//$sendSectorialist = $this->PersonMessage->find('first', array('conditions' => array('phase' => 2, 'message_type_id' => '6512ebaa-99c4-4db4-8661-59c43438719f', 'period_id' => $periodId))); //debug($sendSectorialist); exit;

		$sendSectorialist = $this->PersonMessage->find('first', array('conditions' => array('phase' => 2, 'message_type_id' => '6512ebaa-99c4-4db4-8661-59c43438719f','period_id' => $periodId, 'PersonMessage.ministry_id' => $ministryId)));//debug($sendSectorialist); exit;





		$feedbacks = $this->FormFeedback->Feedback->find('all', array('order' => array('Feedback.order' => 'ASC'))); //debug($feedbacks);
		$measures = $this->FormFeedback->AnswerWorkProgram->find('all', array('conditions' => array('person_id' => $personId, 'period_id' => $periodId, 'WorkProgram.type_question_id' => '62559685-e228-4f9e-abb3-48580a220051'), 'order' => array('section' => 'ASC'))); //debug($measures);

		$data = $this->FormFeedback->AnswerWorkProgram->find(
			'all',
			array(
				'conditions' => array(
					'WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141',
					'WorkProgram.type_question_id' => '62559685-e228-4f9e-abb3-48580a220051',
					'person_id' => $personId,
					'period_id' => $periodId
				),
				'order' => array('WorkProgram.order' => 'ASC'),
				'joins' => array(
					array(
						'alias' => 'FormFeedback',
						'table' => 'form_feedbacks',
						'type' => 'LEFT',
						'conditions' => array(
							'FormFeedback.answer_work_program_id = AnswerWorkProgram.id'
						),
					)
				),
				'fields' => array('*')
			)
		); //debug($data);

		$values = Hash::combine($data, '{n}.FormFeedback.feedback_id', '{n}', '{n}.WorkProgram.id');//debug($values);
		$openings = $this->active;
		$criterions = $this->criterions;
		$ministry = $this->Ministry->find('first', array('conditions' => array('Ministry.id' => $ministryId)));

		/*$this->pdfConfig = array(
									'download' => false ,
									'filename' => $ministry['Ministry']['name'].'.pdf',
									//'orientation' => 'landscape'
								);*/

		$this->set(compact('feedbacks', 'measures', 'openings', 'criterions', 'values', 'ministry', 'period', 'personPMG', 'sendSectorialist'));

	}

	/**
	 * beforeFilter method
	 *
	 * @throws NotFoundException
	 * @throws MethodNotAllowedException
	 * @param string $id
	 * @return void
	 */

	public function beforeFilter()
	{

		parent::beforeFilter();

		// For CakePHP 2.1 and up
		$this->Auth->allow('pdf');
	}
}
