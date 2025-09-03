<?php
App::uses('AppController', 'Controller');
/**
 * Progresses Controller
 *
 * @property Progress $Progress
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class ProgressesController extends AppController {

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
		$this->Progress->recursive = 0;
		$this->set('progresses', $this->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->Progress->exists($id)) {
			throw new NotFoundException(__('Invalid progress'));
		}
		$options = array('conditions' => array('Progress.' . $this->Progress->primaryKey => $id));
		$this->set('progress', $this->Progress->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->Progress->create();
			if ($this->Progress->save($this->request->data)) {
				$this->Session->setFlash(__('The progress has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The progress could not be saved. Please, try again.'), 'flash/error');
			}
		}
        
        $types = $this->active;
        
        $this->set(compact('types'));
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($id = null) {
        $this->Progress->id = $id;
		if (!$this->Progress->exists($id)) {
			throw new NotFoundException(__('Invalid progress'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->Progress->save($this->request->data)) {
				$this->Session->setFlash(__('The progress has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The progress could not be saved. Please, try again.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('Progress.' . $this->Progress->primaryKey => $id));
			$this->request->data = $this->Progress->find('first', $options);
		}
        
        $types = $this->active;
        
        $this->set(compact('types'));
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
		$this->Progress->id = $id;
		if (!$this->Progress->exists()) {
			throw new NotFoundException(__('Invalid progress'));
		}
		if ($this->Progress->delete()) {
			$this->Session->setFlash(__('Progress deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Progress was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}
}
