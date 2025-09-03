<?php
App::uses('AppController', 'Controller');
/**
 * Approvals Controller
 *
 * @property Approval $Approval
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class ApprovalsController extends AppController {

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
		$this->Approval->recursive = 0;
		$this->set('approvals', $this->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($ministryId = null, $year = null, $levelId = null) {
        
        $approvals = $this->Approval->find('all', array('conditions' => array('ministry_id' => $ministryId, 'period' => $year), 'order' => array('Approval.created' => 'DESC'))); //debug($approvalFP);
        
        $this->set(compact('approvals', 'levelId'));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {//debug($this->request->data); //exit;
                                         
            $this->Approval->updateAll(
                array('Approval.view' => 1),
                array(
                    'Approval.ministry_id' => $this->request->data['Approval']['ministry_id'], 'Approval.level_id' => $this->request->data['Approval']['level_id'], 'Approval.period' => $this->request->data['Approval']['period']
                )
            );                             
            
            foreach($this->request->data['Approval']['ministry_id'] as $count => $ministriesId):
                                         
                $this->request->data['Massive'][$count]['ministry_id'] = $ministriesId;
                $this->request->data['Massive'][$count]['level_id'] = $this->request->data['Approval']['level_id'];
				$this->request->data['Massive'][$count]['person_id'] = $this->Session->read('Auth.User.Person.id');
                $this->request->data['Massive'][$count]['period'] = $this->request->data['Approval']['period'];
                $this->request->data['Massive'][$count]['approved'] = $this->request->data['Approval']['approved'];
                $this->request->data['Massive'][$count]['observation'] = $this->request->data['Approval']['observation'];  
                    
            endforeach; //debug($this->request->data); exit;                          
                                         

			if ($this->Approval->saveAll($this->request->data['Massive'])) {
				$this->Session->setFlash(__('La evaluación ha sido guardada correctamente.'), 'flash/success');
				$this->redirect(array('controller' => 'form_evaluations', 'action' => 'list_services', $this->request->data['Data']['level_id']));
			} else {
				$this->Session->setFlash(__('La evaluación no pudo ser guardada. Por favor, inténtelo nuevamente.'), 'flash/error');
			}
		}
		$ministries = $this->Approval->Ministry->find('list');
		$levels = $this->Approval->Level->find('list');
		$this->set(compact('ministries', 'levels'));
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($id = null) {
        $this->Approval->id = $id;
		if (!$this->Approval->exists($id)) {
			throw new NotFoundException(__('Invalid approval'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->Approval->save($this->request->data)) {
				$this->Session->setFlash(__('The approval has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The approval could not be saved. Please, try again.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('Approval.' . $this->Approval->primaryKey => $id));
			$this->request->data = $this->Approval->find('first', $options);
		}
		$ministries = $this->Approval->Ministry->find('list');
		$levels = $this->Approval->Level->find('list');
        $approve = $this->approve;
		$this->set(compact('ministries', 'levels', 'approve'));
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
		$this->Approval->id = $id;
		if (!$this->Approval->exists()) {
			throw new NotFoundException(__('Invalid approval'));
		}
		if ($this->Approval->delete()) {
			$this->Session->setFlash(__('Approval deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Approval was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}
    
/**
 * search_status method
 *
 * @throws NotFoundException
 * @throws MethodNotAllowedException
 * @param string $id
 * @return void
 */
	public function search_status($ministryId = null, $period = null) {
        
        $levels = $this->Approval->Level->find('list');
        
        foreach($levels as $id => $level):
            $status[$id] = $this->Approval->field('approved', array('ministry_id' => $ministryId, 'period' => $period, 'level_id' => $id, 'view' => 0));
        endforeach;        
        
        return $status;
        
	}
}
