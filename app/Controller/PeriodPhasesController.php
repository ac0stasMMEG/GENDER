<?php
App::uses('AppController', 'Controller');
/**
 * PeriodPhases Controller
 *
 * @property PeriodPhase $PeriodPhase
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class PeriodPhasesController extends AppController {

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
		$this->PeriodPhase->recursive = 0;
		$this->set('periodPhases', $this->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->PeriodPhase->exists($id)) {
			throw new NotFoundException(__('Invalid period phase'));
		}
		$options = array('conditions' => array('PeriodPhase.' . $this->PeriodPhase->primaryKey => $id));
		$this->set('periodPhase', $this->PeriodPhase->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->PeriodPhase->create();
			if ($this->PeriodPhase->save($this->request->data)) {
				$this->Session->setFlash(__('The period phase has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The period phase could not be saved. Please, try again.'), 'flash/error');
			}
		}
        $months = $this->months;
		$periods = $this->PeriodPhase->Period->find('list');
		$phases = $this->PeriodPhase->Phase->find('list');
		$this->set(compact('periods', 'phases', 'months'));
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($id = null) {
        $this->PeriodPhase->id = $id;
		if (!$this->PeriodPhase->exists($id)) {
			throw new NotFoundException(__('Invalid period phase'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->PeriodPhase->save($this->request->data)) {
				$this->Session->setFlash(__('La fase ha sido editada.'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('la fase no pudo ser editada. Por favor, inténtelo nuevamente.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('PeriodPhase.' . $this->PeriodPhase->primaryKey => $id));
			$this->request->data = $this->PeriodPhase->find('first', $options);
		}
        $months = $this->months;
		$periods = $this->PeriodPhase->Period->find('list');
		$phases = $this->PeriodPhase->Phase->find('list');
        $monthStart = date("m",strtotime($this->request->data['PeriodPhase']['start'])); 
        $monthEnd = date("m",strtotime($this->request->data['PeriodPhase']['end'])); 
		$this->set(compact('periods', 'phases', 'months', 'monthStart', 'monthEnd'));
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
		$this->PeriodPhase->id = $id;
		if (!$this->PeriodPhase->exists()) {
			throw new NotFoundException(__('Invalid period phase'));
		}
		if ($this->PeriodPhase->delete()) {
			$this->Session->setFlash(__('Period phase deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Period phase was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}
}
