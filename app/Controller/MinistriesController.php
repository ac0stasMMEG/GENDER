<?php
App::uses('AppController', 'Controller');
/**
 * Ministries Controller
 *
 * @property Ministry $Ministry
 * @property PaginatorComponent $Paginator
 */
class MinistriesController extends AppController {

/**
 * Components
 *
 * @var array
 */
	public $components = array('Paginator');

/**
 * index method
 *
 * @return void
 */
	public function index() {
		$ministries = $this->Ministry->find('all');
        $this->set(compact('ministries'));
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->Ministry->exists($id)) {
			throw new NotFoundException(__('Invalid ministry'));
		}
		$options = array('conditions' => array('Ministry.' . $this->Ministry->primaryKey => $id), 'recursive' => 2);
		$this->set('ministry', $this->Ministry->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) { 
            
            $this->request->data['Ministry']['parent_id'] = ($this->request->data['Ministry']['parent_id'] == '')  ? NULL : $this->request->data['Ministry']['parent_id'];                        
			$this->Ministry->create();
			if ($this->Ministry->save($this->request->data)) {
				$this->Session->setFlash(__('The ministry has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The ministry could not be saved. Please, try again.'), 'flash/error');
			}
		}
		$parents = $this->Ministry->find('list', array('conditions' => array('parent_id' => NULL)));
        $regional = $this->active;
        
		$this->set(compact('parents', 'regional'));
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($id = null) {
        $this->Ministry->id = $id;
		if (!$this->Ministry->exists($id)) {
			throw new NotFoundException(__('Invalid ministry'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
            $this->request->data['Ministry']['parent_id'] = ($this->request->data['Ministry']['parent_id'] == '')  ? NULL : $this->request->data['Ministry']['parent_id'];                        
			if ($this->Ministry->save($this->request->data)) {
				$this->Session->setFlash(__('The ministry has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The ministry could not be saved. Please, try again.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('Ministry.' . $this->Ministry->primaryKey => $id));
			$this->request->data = $this->Ministry->find('first', $options);
		}
		$parents = $this->Ministry->find('list');
        $regional = $this->active;
        
		$this->set(compact('parents', 'regional'));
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
		$this->Ministry->id = $id;
		if (!$this->Ministry->exists()) {
			throw new NotFoundException(__('Invalid ministry'));
		}
		if ($this->Ministry->delete()) {
			$this->Session->setFlash(__('Ministry deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Ministry was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}
    
/**
 * find_user_fullname method
 *
 * @throws NotFoundException
 * @throws MethodNotAllowedException
 * @param string $id
 * @return void
 */
    public function find() {
        
        $this->autoRender = false;
        
        $name = $this->params['url']['term'];
		//$name = 'administrador';
        $all = array(0 => array('Ministry' => array('name' => 'Todos', 'id' => 'Todos')));
        $ministries = $this->Ministry->find('all', array('conditions' => array('Ministry.name LIKE' => '%'.$name.'%'), 'recursive' => 0));
        $people = $this->Ministry->Person->find('all', array('conditions' => array('OR' => array('Person.name LIKE' => '%'.$name.'%', 'Person.lastname LIKE' => '%'.$name.'%')), 'recursive' => 0));
		$charges = $this->Ministry->Person->Charge->find('all', array('conditions' => array('Charge.name LIKE' => '%'.$name.'%'), 'recursive' => 0));
		//debug($charges);

        $data = array_merge($ministries, $people, $all, $charges);
     
        $i = 0;
        foreach($data as $value):
            $response[$i]['label'] = (@$value['Person']['id']) ? $value['Person']['name'].' '.$value['Person']['lastname'].' - '.$value['Ministry']['name'] : ((@$value['Ministry']['name']) ? $value['Ministry']['name'] : $value['Charge']['name']);
            $response[$i]['value'] = (@$value['Person']['id']) ? $value['Person']['email'] : ((@$value['Ministry']['name']) ? $value['Ministry']['name'] : $value['Charge']['name']);
            $i++;
        endforeach;
        
        echo json_encode($response);
           
        
    }

/**
 * work_program method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function work_program($id = null, $val = null) { debug($id.' => '.$val);

		$this->autoRender = false;

		$this->Ministry->id = $id;
		$data['work_program'] = ($val === 'false') ? 0 : 1;

		$this->Ministry->save($data); //debug($this->Ministry->validationErrors);

	}
}
