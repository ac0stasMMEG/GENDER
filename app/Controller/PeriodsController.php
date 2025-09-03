<?php
App::uses('AppController', 'Controller');
/**
 * Periods Controller
 *
 * @property Period $Period
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class PeriodsController extends AppController {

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
        $periods = $this->Period->find('all');
        $openings = $this->active;
        
        $this->set(compact('openings', 'periods'));
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->Period->exists($id)) {
			throw new NotFoundException(__('Invalid period'));
		}
		$options = array('conditions' => array('Period.' . $this->Period->primaryKey => $id));
        $openings = $this->active;
		$this->set('period', $this->Period->find('first', $options), 'openings');
        $this->set(compact('openings'));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
            
            if($this->request->data['Period']['opening'] == '1'){
                $this->Period->updateAll(array('Period.opening' => 0));    
            }
            
			$this->Period->create();
			if ($this->Period->save($this->request->data)) {
				$this->Session->setFlash(__('The period has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The period could not be saved. Please, try again.'), 'flash/error');
			}
		}
        
        $openings = $this->active;
        
        $this->set(compact('openings'));
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($id = null) {
        $this->Period->id = $id;
		if (!$this->Period->exists($id)) {
			throw new NotFoundException(__('Invalid period'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {//debug($this->request->data); exit;
            if($this->request->data['Period']['opening'] == '1'){
                $this->Period->updateAll(array('Period.opening' => 0));    
            }
			
            if ($this->Period->save($this->request->data)) {
				$this->Session->setFlash(__('The period has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The period could not be saved. Please, try again.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('Period.' . $this->Period->primaryKey => $id));
			$this->request->data = $this->Period->find('first', $options);
		}
        
        $openings = $this->active;
        
        $this->set(compact('openings'));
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
		$this->Period->id = $id;
		if (!$this->Period->exists()) {
			throw new NotFoundException(__('Invalid period'));
		}
		if ($this->Period->delete()) {
			$this->Session->setFlash(__('Period deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Period was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}
}
