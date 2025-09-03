<?php
App::uses('AppController', 'Controller');
/**
 * MessageTypes Controller
 *
 * @property MessageType $MessageType
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class MessageTypesController extends AppController {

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
		$this->MessageType->recursive = 0;
		$this->set('messageTypes', $this->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->MessageType->exists($id)) {
			throw new NotFoundException(__('Invalid message type'));
		}
		$options = array('conditions' => array('MessageType.' . $this->MessageType->primaryKey => $id));
		$this->set('messageType', $this->MessageType->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->MessageType->create();
			if ($this->MessageType->save($this->request->data)) {
				$this->Session->setFlash(__('The message type has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The message type could not be saved. Please, try again.'), 'flash/error');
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
        $this->MessageType->id = $id;
		if (!$this->MessageType->exists($id)) {
			throw new NotFoundException(__('Invalid message type'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->MessageType->save($this->request->data)) {
				$this->Session->setFlash(__('The message type has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The message type could not be saved. Please, try again.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('MessageType.' . $this->MessageType->primaryKey => $id));
			$this->request->data = $this->MessageType->find('first', $options);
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
		$this->MessageType->id = $id;
		if (!$this->MessageType->exists()) {
			throw new NotFoundException(__('Invalid message type'));
		}
		if ($this->MessageType->delete()) {
			$this->Session->setFlash(__('Message type deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Message type was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}
}
