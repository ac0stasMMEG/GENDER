<?php
App::uses('AppController', 'Controller');
/**
 * TypeEvaluations Controller
 *
 * @property TypeEvaluation $TypeEvaluation
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class TypeEvaluationsController extends AppController {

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
		$this->TypeEvaluation->recursive = 0;
		$this->set('typeEvaluations', $this->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->TypeEvaluation->exists($id)) {
			throw new NotFoundException(__('Invalid type evaluation'));
		}
		$options = array('conditions' => array('TypeEvaluation.' . $this->TypeEvaluation->primaryKey => $id));
		$this->set('typeEvaluation', $this->TypeEvaluation->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->TypeEvaluation->create();
			if ($this->TypeEvaluation->save($this->request->data)) {
				$this->Session->setFlash(__('The type evaluation has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The type evaluation could not be saved. Please, try again.'), 'flash/error');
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
	public function edit($id = null) {
        $this->TypeEvaluation->id = $id;
		if (!$this->TypeEvaluation->exists($id)) {
			throw new NotFoundException(__('Invalid type evaluation'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->TypeEvaluation->save($this->request->data)) {
				$this->Session->setFlash(__('The type evaluation has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The type evaluation could not be saved. Please, try again.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('TypeEvaluation.' . $this->TypeEvaluation->primaryKey => $id));
			$this->request->data = $this->TypeEvaluation->find('first', $options);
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
		$this->TypeEvaluation->id = $id;
		if (!$this->TypeEvaluation->exists()) {
			throw new NotFoundException(__('Invalid type evaluation'));
		}
		if ($this->TypeEvaluation->delete()) {
			$this->Session->setFlash(__('Type evaluation deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Type evaluation was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}
}
