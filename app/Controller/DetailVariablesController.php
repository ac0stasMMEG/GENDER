<?php
App::uses('AppController', 'Controller');
/**
 * DetailVariables Controller
 *
 * @property DetailVariable $DetailVariable
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class DetailVariablesController extends AppController {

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

		$detailVariables = $this->DetailVariable->find('all');
		$regional = $this->active;

		$this->set(compact('detailVariables', 'regional'));
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->DetailVariable->exists($id)) {
			throw new NotFoundException(__('Invalid detail variable'));
		}
		$options = array('conditions' => array('DetailVariable.' . $this->DetailVariable->primaryKey => $id));
		$detailVariables = $this->DetailVariable->find('first', $options);
		$regional = $this->active;

		$this->set(compact('detailVariables', 'regional'));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->DetailVariable->create();
			if ($this->DetailVariable->save($this->request->data)) {
				$this->Session->setFlash(__('The detail variable has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The detail variable could not be saved. Please, try again.'), 'flash/error');
			}
		}
		$regional = $this->active;
		$globalVariables = $this->DetailVariable->GlobalVariable->find('list');
		$this->set(compact('globalVariables', 'regional'));
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($id = null) {
        $this->DetailVariable->id = $id;
		if (!$this->DetailVariable->exists($id)) {
			throw new NotFoundException(__('Invalid detail variable'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->DetailVariable->save($this->request->data)) {
				$this->Session->setFlash(__('The detail variable has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The detail variable could not be saved. Please, try again.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('DetailVariable.' . $this->DetailVariable->primaryKey => $id));
			$this->request->data = $this->DetailVariable->find('first', $options);
		}
		$regional = $this->active;
		$globalVariables = $this->DetailVariable->GlobalVariable->find('list');
		$this->set(compact('globalVariables', 'regional'));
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
		$this->DetailVariable->id = $id;
		if (!$this->DetailVariable->exists()) {
			throw new NotFoundException(__('Invalid detail variable'));
		}
		if ($this->DetailVariable->delete()) {
			$this->Session->setFlash(__('Detail variable deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Detail variable was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}
}
