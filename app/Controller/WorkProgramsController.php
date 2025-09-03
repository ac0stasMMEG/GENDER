<?php
App::uses('AppController', 'Controller');
/**
 * WorkPrograms Controller
 *
 * @property WorkProgram $WorkProgram
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class WorkProgramsController extends AppController {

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
        $workPrograms = $this->WorkProgram->find('all');
        
        $this->set(compact('workPrograms'));
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->WorkProgram->exists($id)) {
			throw new NotFoundException(__('Invalid work program'));
		}
		$options = array('conditions' => array('WorkProgram.' . $this->WorkProgram->primaryKey => $id));
		$this->set('workProgram', $this->WorkProgram->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->WorkProgram->create();
			if ($this->WorkProgram->save($this->request->data)) {
				$this->Session->setFlash(__('The work program has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The work program could not be saved. Please, try again.'), 'flash/error');
			}
		}
		$sections = $this->WorkProgram->Section->find('list');
		$typeQuestions = $this->WorkProgram->TypeQuestion->find('list');
		$this->set(compact('sections', 'typeQuestions'));
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($id = null) {
        $this->WorkProgram->id = $id;
		if (!$this->WorkProgram->exists($id)) {
			throw new NotFoundException(__('Invalid work program'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->WorkProgram->save($this->request->data)) {
				$this->Session->setFlash(__('The work program has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The work program could not be saved. Please, try again.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('WorkProgram.' . $this->WorkProgram->primaryKey => $id));
			$this->request->data = $this->WorkProgram->find('first', $options);
		}
		$sections = $this->WorkProgram->Section->find('list');
		$typeQuestions = $this->WorkProgram->TypeQuestion->find('list');
		$this->set(compact('sections', 'typeQuestions'));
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
		$this->WorkProgram->id = $id;
		if (!$this->WorkProgram->exists()) {
			throw new NotFoundException(__('Invalid work program'));
		}
		if ($this->WorkProgram->delete()) {
			$this->Session->setFlash(__('Work program deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Work program was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}
}
