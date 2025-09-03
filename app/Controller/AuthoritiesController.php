<?php
App::uses('AppController', 'Controller');
/**
 * Authorities Controller
 *
 * @property Authority $Authority
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class AuthoritiesController extends AppController {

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
		$this->Authority->recursive = 0;
		$this->set('authorities', $this->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->Authority->exists($id)) {
			throw new NotFoundException(__('Invalid authority'));
		}
		$options = array('conditions' => array('Authority.' . $this->Authority->primaryKey => $id));
		$this->set('authority', $this->Authority->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->Authority->create();
			if ($this->Authority->save($this->request->data)) {
				$this->Session->setFlash(__('The authority has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The authority could not be saved. Please, try again.'), 'flash/error');
			}
		}
		$periods = $this->Authority->Period->find('list');
		$this->set(compact('periods'));
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($id = null) {
        $this->Authority->id = $id;
		if (!$this->Authority->exists($id)) {
			throw new NotFoundException(__('Invalid authority'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->Authority->save($this->request->data)) {
				$this->Session->setFlash(__('The authority has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The authority could not be saved. Please, try again.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('Authority.' . $this->Authority->primaryKey => $id));
			$this->request->data = $this->Authority->find('first', $options);
		}
		$periods = $this->Authority->Period->find('list');
		$this->set(compact('periods'));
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
		$this->Authority->id = $id;
		if (!$this->Authority->exists()) {
			throw new NotFoundException(__('Invalid authority'));
		}
		if ($this->Authority->delete()) {
			$this->Session->setFlash(__('Authority deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Authority was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}
}
