<?php
App::uses('AppController', 'Controller');
/**
 * TypeQuestions Controller
 *
 * @property TypeQuestion $TypeQuestion
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class TypeQuestionsController extends AppController {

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
		$this->TypeQuestion->recursive = 0;
		$this->set('typeQuestions', $this->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->TypeQuestion->exists($id)) {
			throw new NotFoundException(__('Invalid type question'));
		}
		$options = array('conditions' => array('TypeQuestion.' . $this->TypeQuestion->primaryKey => $id));
		$this->set('typeQuestion', $this->TypeQuestion->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->TypeQuestion->create();
			if ($this->TypeQuestion->save($this->request->data)) {
				$this->Session->setFlash(__('The type question has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The type question could not be saved. Please, try again.'), 'flash/error');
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
        $this->TypeQuestion->id = $id;
		if (!$this->TypeQuestion->exists($id)) {
			throw new NotFoundException(__('Invalid type question'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->TypeQuestion->save($this->request->data)) {
				$this->Session->setFlash(__('The type question has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The type question could not be saved. Please, try again.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('TypeQuestion.' . $this->TypeQuestion->primaryKey => $id));
			$this->request->data = $this->TypeQuestion->find('first', $options);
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
		$this->TypeQuestion->id = $id;
		if (!$this->TypeQuestion->exists()) {
			throw new NotFoundException(__('Invalid type question'));
		}
		if ($this->TypeQuestion->delete()) {
			$this->Session->setFlash(__('Type question deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Type question was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}
}
