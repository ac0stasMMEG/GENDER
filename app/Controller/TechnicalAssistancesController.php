<?php
App::uses('AppController', 'Controller');
/**
 * TechnicalAssistances Controller
 *
 * @property TechnicalAssistance $TechnicalAssistance
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class TechnicalAssistancesController extends AppController {

/**
 * Components
 *
 * @var array
 */
	public $components = array('Paginator', 'Session', 'Flash');

/**
 * index method
 *
 * @return void
 */
	public function index() {
		$this->TechnicalAssistance->recursive = 0;
		$this->set('technicalAssistances', $this->paginate());
	}

/**
 * index method
 *
 * @return void
 */
	public function list_technical_assistances() {

		$this->loadModel('Ministry');

		$period = $this->Session->read('Auth.User.period');
		
		$ministries = $this->Ministry->find('all', array('recursive' => 2, 'conditions' => array('Ministry.parent_id IS NOT NULL'), 'order' => array('Ministry.name' => 'ASC')));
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
	public function view($id = null) {
		if (!$this->TechnicalAssistance->exists($id)) {
			throw new NotFoundException(__('Invalid technical assistance'));
		}
		$options = array('conditions' => array('TechnicalAssistance.' . $this->TechnicalAssistance->primaryKey => $id));
		$this->set('technicalAssistance', $this->TechnicalAssistance->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->TechnicalAssistance->create();
			if ($this->TechnicalAssistance->save($this->request->data)) {
				$this->Session->setFlash(__('The technical assistance has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The technical assistance could not be saved. Please, try again.'), 'flash/error');
			}
		}
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($id = null, $serviceId = null) {
        $this->TechnicalAssistance->id = $id;
		if (!$this->TechnicalAssistance->exists($id)) {
			throw new NotFoundException(__('Invalid technical assistance'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {

			$period = $this->Session->read('Auth.User.period');

			if ($this->TechnicalAssistance->save($this->request->data)) {
				$this->Session->setFlash(__('La Ficha Asistencia Técnica fue editada'), 'flash/success');
				$this->redirect(array('controller' => 'person_messages', 'action' => 'add_implementation', $period, $serviceId ));
			} else {
				$this->Session->setFlash(__('La Ficha Asistencia Técnica no pudo ser edita. Por favor, inténtelo nuevamemte.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('TechnicalAssistance.' . $this->TechnicalAssistance->primaryKey => $id));
			$this->request->data = $this->TechnicalAssistance->find('first', $options);
		}
	}

/**
 * delete method
 *
 * @throws NotFoundException
 * @throws MethodNotAllowedException
 * @param string $id
 * @return void
 */
	public function delete($id = null) {
		if (!$this->request->is('post')) {
			throw new MethodNotAllowedException();
		}
		$this->TechnicalAssistance->id = $id;
		if (!$this->TechnicalAssistance->exists()) {
			throw new NotFoundException(__('Invalid technical assistance'));
		}
		if ($this->TechnicalAssistance->delete()) {
			$this->Session->setFlash(__('Technical assistance deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Technical assistance was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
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
		 $this->Auth->allow('edit');
	 }
}
