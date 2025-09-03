<?php
App::uses('AppController', 'Controller');
/**
 * GlobalVariables Controller
 *
 * @property GlobalVariable $GlobalVariable
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class GlobalVariablesController extends AppController {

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
		$this->GlobalVariable->recursive = 0;
		$this->set('globalVariables', $this->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->GlobalVariable->exists($id)) {
			throw new NotFoundException(__('Invalid global variable'));
		}
		$options = array('conditions' => array('GlobalVariable.' . $this->GlobalVariable->primaryKey => $id));
		$this->set('globalVariable', $this->GlobalVariable->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->GlobalVariable->create();
			if ($this->GlobalVariable->save($this->request->data)) {
				$this->Session->setFlash(__('The global variable has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The global variable could not be saved. Please, try again.'), 'flash/error');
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
        $this->GlobalVariable->id = $id;
		if (!$this->GlobalVariable->exists($id)) {
			throw new NotFoundException(__('Invalid global variable'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->GlobalVariable->save($this->request->data)) {
				$this->Session->setFlash(__('The global variable has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The global variable could not be saved. Please, try again.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('GlobalVariable.' . $this->GlobalVariable->primaryKey => $id));
			$this->request->data = $this->GlobalVariable->find('first', $options);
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
		$this->GlobalVariable->id = $id;
		if (!$this->GlobalVariable->exists()) {
			throw new NotFoundException(__('Invalid global variable'));
		}
		if ($this->GlobalVariable->delete()) {
			$this->Session->setFlash(__('Global variable deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Global variable was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}
}
