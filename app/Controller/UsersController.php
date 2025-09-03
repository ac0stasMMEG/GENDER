<?php
App::uses('AppController', 'Controller');
App::uses('HttpSocket', 'Network/Http');
/**
 * Users Controller
 *
 * @property User $User
 * @property PaginatorComponent $Paginator
 */
class UsersController extends AppController {

/**
 * Components
 *
 * @var array
 */
	public $components = array('Paginator', 'Captcha.Captcha'=>array('field'=>'security_code'), 'Cookie');

/**
 * index method
 *
 * @return void
 */
	public function index() {
		$this->User->recursive = 0;
		$this->set('users', $this->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->User->exists($id)) {
			throw new NotFoundException(__('Invalid user'));
		}
		$options = array('conditions' => array('User.' . $this->User->primaryKey => $id));
		$this->set('user', $this->User->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->User->create();
			if ($this->User->save($this->request->data)) {
				$this->Session->setFlash(__('The user has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The user could not be saved. Please, try again.'), 'flash/error');
			}
		}
		$people = $this->User->Person->find('list');
		$groups = $this->User->Group->find('list');
		$this->set(compact('people', 'groups'));
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($personId = null) {

        $id = $this->User->field('id', array('person_id' => $personId));

        $this->User->id = $id;
		if (!$this->User->exists($id)) {
			throw new NotFoundException(__('Invalid user'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->User->save($this->request->data)) {
				$this->Session->setFlash(__('La usuaria o usuario ha sido modificada/o correctamente.'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('La usuaria o usuario no pudo ser editado. Por favor, inténtelo otra vez.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('User.' . $this->User->primaryKey => $id));
			$this->request->data = $this->User->find('first', $options);
		}
		
        $groupId = $this->Session->read('Auth.User.group_id');
        
        if(($groupId === '1') OR ($groupId === '3')):
            $peopleList = $this->User->find('all', array('recursive' => 0, 'fields' => array('Person.id', 'Person.name', 'Person.lastname'), 'conditions' => array('User.id' => $id))); 
        else:
            $peopleList = $this->User->Person->find('all', array('recursive' => 0, 'fields' => array('Person.id', 'Person.name', 'Person.lastname'), 'conditions' => array('Person.id' => $personId))); 
        
        endif;
        
        
        $people = Set::combine($peopleList, '{n}.Person.id', array('{0} {1}', '{n}.Person.name', '{n}.Person.lastname'));
		$groups = $this->User->Group->find('list');
        
		$this->set(compact('people', 'groups', 'groupId'));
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
		$this->User->id = $id;
		if (!$this->User->exists()) {
			throw new NotFoundException(__('Invalid user'));
		}
		if ($this->User->delete()) {
			$this->Session->setFlash(__('User deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('User was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}
    
/**
 * login method
 *
 * @return void
 */
	public function login() { 
        
        $HttpSocket = new HttpSocket();

        $this->loadModel('AnswerWorkProgram');

        $this->theme = 'Login'; 

        /*   Clave Única activa*/
        $response = $HttpSocket->head('https://accounts.claveunica.gob.cl/openid/token/'); //debug($response);

        // Verificamos si el código de respuesta es 200 o 405 (ya que HEAD podría no estar habilitado)
        if ($response->code == 200 || $response->code == 405) {
            // El servicio está operativo
            $status = true;
        } else {
            // El servicio no responde o hay un problema
            $status = false;
        }
        /***********************/
        
        if ($this->request->is('post')){
            
            $captchaCode = $this->Captcha->getCode('Signup.security_code');
            $captchaInsert = strtolower($this->request->data['Signup']['security_code']);
            
            if (($this->Auth->login()) AND ($captchaCode === $captchaInsert)) { 
                
                $groupId = $this->Session->read('Auth.User.group_id'); 
                $this->home($groupId);
            
            }else{
                $this->Session->setFlash(__('Error, los datos ingresados no corresponden'), 'flash/error');
            }

        }
        
        ////////////////////// CLAVE UNICA /////////////////////////////////////
        
        $code = (@$this->params->query['code']) ? : null;
        $state = (@$this->params->query['state']) ? : null;
    
        if(is_null($state)): 
            $this->Cookie->write('state', CakeText::uuid());
            $stateCookies = $this->Cookie->read('state'); //debug($stateCookies);
        
        else: 
            $stateCookies = $this->Cookie->read('state');
            if($stateCookies == $state):
                $results = $HttpSocket->post('https://accounts.claveunica.gob.cl/openid/token/', array('client_id' => '364e8666ea5c424186bfdda989f186a9', 'client_secret' => 'dbbf63d21c474d8cbcc8a4c3aa9efb3e', 'redirect_uri' => 'https%3A%2F%2Ftransversalizaciongenero.minmujeryeg.gob.cl%2Fusers%2Flogin', 'grant_type' => 'authorization_code', 'code' => $code, 'state' => $state));
        
                $token = json_decode($results->body, true);
                
                if(@$token['access_token']):
                    $url = "https://accounts.claveunica.gob.cl/openid/userinfo/";

                    $curl = curl_init($url);
                    curl_setopt($curl, CURLOPT_URL, $url);
                    curl_setopt($curl, CURLOPT_POST, true);
                    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

                    $headers = array(
                       "Accept: application/json",
                       "Authorization: Bearer ".$token['access_token'],
                       "Content-Type: ",
                       "Content-Length: 0",
                    );
        
                    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
                    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

                    $resp = curl_exec($curl);
                    $run = json_decode($resp, true);
        
                    curl_close($curl);
        
                    $user = $this->User->find('first', array('conditions' => array('Person.run' => $run['RolUnico']['numero'], 'Person.div' => $run['RolUnico']['DV'])));
                    
                    if($user):
                        $this->Session->write('Auth.User', $user['User']);
                        $this->Session->write('Auth.User.Person', $user['Person']);
                        $this->Session->write('Auth.User.Group', $user['Group']);

                        $groupId = $this->Session->read('Auth.User.group_id'); 
                        
                        $this->home($groupId);
                    else:
                        $url = Router::url('/', true);
                        $this->redirect('https://accounts.claveunica.gob.cl/api/v1/accounts/app/logout?redirect='.$url.'users/logout/1');
                    endif;
        
                else:
                    $this->redirect(array('controller' => 'users', 'action' => 'logout', true));
                endif;
            else:
                $this->redirect(array('controller' => 'users', 'action' => 'logout', true));
            endif;
        endif;
            
        $stateCookies = 'state='.$stateCookies;
        $url = $this->url_gob.$this->client_id.$this->reponse_type.$this->scope.$this->uri.$stateCookies;
        
        /////////////////////////////////////////////////////////////////////////////////////
        
        $this->set(compact('url', 'status'));
    }
    
/**
 * captcha method
 *
 * @return void
 */    
    public function captcha()	{
        $this->autoRender = false;
        $this->layout='ajax';
        if(!isset($this->Captcha))	{ //if you didn't load in the header
            $this->Captcha = $this->Components->load('Captcha.Captcha'); //load it
        }
        $this->Captcha->create();
    }
    
/**
 * logout method
 *
 * @return void
 */
	public function logout($uniqueKey= null) {
        
        $this->Cookie->delete('state'); // Eliminar cookie de estado para Clave Única
        $this->Session->destroy();
        
        $message = ($uniqueKey) ? __('La usuaria o usuario indicado no presenta la Clave Única activada en la plataforma.') : __('Sesión cerrada correctamente.');

        $this->Session->setFlash($message, 'flash/error');
        
        if($uniqueKey){
            $this->Session->setFlash(__('Para saber más de la plataforma de Transversalización de Género, será redireccionado en <b><span class="count_down" id="10">10</span> segundos</b> a una página informativa.'), 'flash/success');
        }
        
        $this->redirect($this->Auth->logout());

    }
    
/**
 * home method
 *
 * @return void
 */
	public function home($groupId = null) { //debug($this->Session->read('Auth.User')); exit;
        
        $this->Session->setFlash(__('Bienvenida/o a la Plataforma de Transversalización de Género'), 'flash/success');
        
        if($groupId === '2'):
            $this->Session->write('Auth.User.Person.home','home_sector_validator');
            $this->redirect(array('controller' => 'people', 'action' => 'home_sector_validator'));
        elseif($groupId === '3'):
            $this->Session->write('Auth.User.Person.home','home_sectorist_admin');
            $this->redirect(array('controller' => 'people', 'action' => 'home_sectorist_admin'));
        elseif($groupId === '4'):
            $this->Session->write('Auth.User.Person.home','home_sector'); 
            $this->redirect(array('controller' => 'people', 'action' => 'home_sector'));
        elseif($groupId === '5'):
            $this->Session->write('Auth.User.Person.home','home_sectorist'); 
            $this->redirect(array('controller' => 'people', 'action' => 'home_sectorist'));
        elseif($groupId === '6'):
            $this->Session->write('Auth.User.Person.home','home_leadership'); 
            $this->redirect(array('controller' => 'people', 'action' => 'home_leadership'));
        elseif($groupId === '7'):
            $this->Session->write('Auth.User.Person.home','home_undersecretary'); 
            $this->redirect(array('controller' => 'people', 'action' => 'home_undersecretary'));
        elseif($groupId === '8'):
                $this->Session->write('Auth.User.Person.home','home_ministerial_representative'); 
                $this->redirect(array('controller' => 'people', 'action' => 'home_ministerial_representative'));
        elseif($groupId === '9'):
            $this->Session->write('Auth.User.Person.home','home_ministry'); 
            $this->redirect(array('controller' => 'people', 'action' => 'home_ministry'));
        elseif($groupId === '10'):
            $this->Session->write('Auth.User.Person.home','home_ministry'); 
            $this->redirect(array('controller' => 'people', 'action' => 'home_observer'));    
        else:
            $this->Session->write('Auth.User.Person.home','home');
            $this->redirect(array('controller' => 'people', 'action' => 'home'));
        endif;

    }     
    
/**
 * beforeFilter method
 *
 * @throws NotFoundException
 * @throws MethodNotAllowedException
 * @param string $id
 * @return void
 */
    
    public function beforeFilter() {

        $this->loadModel('AnswerWorkProgram');

        parent::beforeFilter();
        
        // For CakePHP 2.1 and up
        $this->Auth->allow('initDB', 'logout', 'captcha', 'home');
    }
    
/**
 * initDB method
 *
 * @throws NotFoundException
 * @throws MethodNotAllowedException
 * @param string $id
 * @return void
 */
    
    public function initDB() {
        $group = $this->User->Group;

        // Allow "Administrador" to everything
        $group->id = 1;
        $this->Acl->allow($group, 'controllers');
        
        // allow "Sector Validador" to posts and widgets
        $group->id = 2;
        $this->Acl->deny($group, 'controllers');

        $this->Acl->allow($group, 'controllers/attachments/program_evaluation_view');
        $this->Acl->allow($group, 'controllers/attachments/repository_view');
        
        $this->Acl->allow($group, 'controllers/people/home_sector_validator');
        $this->Acl->allow($group, 'controllers/people/run');
        
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/new_pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/description_measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_one');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_two');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_four');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/find_field');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/valued_checkbox');
        
        $this->Acl->allow($group, 'controllers/personMessages/add'); 
        $this->Acl->allow($group, 'controllers/personMessages/add_implementation'); 
        $this->Acl->allow($group, 'controllers/personMessages/add_evaluation'); 
        $this->Acl->allow($group, 'controllers/personMessages/pdf');
        $this->Acl->allow($group, 'controllers/personMessages/count_days');
        $this->Acl->allow($group, 'controllers/personMessages/periods_technical_assistance');
           
        $this->Acl->allow($group, 'controllers/formProgresses/list_items');   
        $this->Acl->allow($group, 'controllers/formProgresses/items');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress');
        $this->Acl->allow($group, 'controllers/formProgresses/list_items_evaluations');   
        $this->Acl->allow($group, 'controllers/formProgresses/items_evaluations');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_view'); 
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_evaluations_view');
        $this->Acl->allow($group, 'controllers/formProgresses/checkers_pdf'); 
        
        $this->Acl->allow($group, 'controllers/formEvaluations/pdf');
        $this->Acl->allow($group, 'controllers/formEvaluations/pattern_count');
        $this->Acl->allow($group, 'controllers/formEvaluations/guide_status');
        $this->Acl->allow($group, 'controllers/formEvaluations/description');
        $this->Acl->allow($group, 'controllers/formEvaluations/verifiers_status');
        
        // allow "Sectorialista Administradora" to posts and widgets
        $group->id = 3;
        $this->Acl->deny($group, 'controllers');

        $this->Acl->allow($group, 'controllers/detailVariables/index');
        $this->Acl->allow($group, 'controllers/detailVariables/edit');
        
        $this->Acl->allow($group, 'controllers/people/index');
        $this->Acl->allow($group, 'controllers/people/home_sectorist_admin');
        $this->Acl->allow($group, 'controllers/people/run');
        $this->Acl->allow($group, 'controllers/people/add');
        $this->Acl->allow($group, 'controllers/people/view');
        $this->Acl->allow($group, 'controllers/people/edit');
        
        $this->Acl->allow($group, 'controllers/ministries/index');
        $this->Acl->allow($group, 'controllers/ministries/add');
        $this->Acl->allow($group, 'controllers/ministries/edit');
        $this->Acl->allow($group, 'controllers/ministries/view');
        $this->Acl->allow($group, 'controllers/ministries/find');
        $this->Acl->allow($group, 'controllers/ministries/work_program');
        
        $this->Acl->allow($group, 'controllers/periods/index');
        $this->Acl->allow($group, 'controllers/periods/add');
        $this->Acl->allow($group, 'controllers/periods/edit');
        $this->Acl->allow($group, 'controllers/periods/view');
        
        $this->Acl->allow($group, 'controllers/periodPhases/index');
        $this->Acl->allow($group, 'controllers/periodPhases/view');
        $this->Acl->allow($group, 'controllers/periodPhases/edit');
        
        $this->Acl->allow($group, 'controllers/workPrograms/index');
        $this->Acl->allow($group, 'controllers/workPrograms/add');
        $this->Acl->allow($group, 'controllers/workPrograms/edit');
        $this->Acl->allow($group, 'controllers/workPrograms/view');
        
        $this->Acl->allow($group, 'controllers/progresses/index');
        $this->Acl->allow($group, 'controllers/progresses/add');
        $this->Acl->allow($group, 'controllers/progresses/edit');
        $this->Acl->allow($group, 'controllers/progresses/view');
        
        $this->Acl->allow($group, 'controllers/feedback/index');
        $this->Acl->allow($group, 'controllers/feedback/add');
        $this->Acl->allow($group, 'controllers/feedback/edit');
        $this->Acl->allow($group, 'controllers/feedback/view');
        
        $this->Acl->allow($group, 'controllers/evaluations/index');
        $this->Acl->allow($group, 'controllers/evaluations/add');
        $this->Acl->allow($group, 'controllers/evaluations/edit');
        $this->Acl->allow($group, 'controllers/evaluations/view');
        
        $this->Acl->allow($group, 'controllers/authorities/index');
        $this->Acl->allow($group, 'controllers/authorities/add');
        $this->Acl->allow($group, 'controllers/authorities/edit');
        $this->Acl->allow($group, 'controllers/authorities/view');
        
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/index');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/new_pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/description_measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/valued_checkbox');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_one');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_one_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_two');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_two_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_three_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_four');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_four_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/find_field');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/section_two_edit');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/section_three_edit');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/section_four_edit');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/list_items');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/pmg_indicator');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/delete');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/upload_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/summary');
        
        $this->Acl->allow($group, 'controllers/personMessages/add');
        $this->Acl->allow($group, 'controllers/personMessages/add_implementation'); 
        $this->Acl->allow($group, 'controllers/personMessages/add_evaluation'); 
        $this->Acl->allow($group, 'controllers/personMessages/records');
        $this->Acl->allow($group, 'controllers/personMessages/index');
        $this->Acl->allow($group, 'controllers/personMessages/pdf');
        $this->Acl->allow($group, 'controllers/personMessages/count_days');
        $this->Acl->allow($group, 'controllers/personMessages/periods_technical_assistance');
        
        $this->Acl->allow($group, 'controllers/formProgresses/list_items');
        $this->Acl->allow($group, 'controllers/formProgresses/items');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_view');
        $this->Acl->allow($group, 'controllers/formProgresses/list_items_evaluations');   
        $this->Acl->allow($group, 'controllers/formProgresses/items_evaluations');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_evaluations_view');
        $this->Acl->allow($group, 'controllers/formProgresses/checkers_pdf');
        
        $this->Acl->allow($group, 'controllers/formFeedbacks/index_feedback');
        $this->Acl->allow($group, 'controllers/formFeedbacks/add');
        $this->Acl->allow($group, 'controllers/formFeedbacks/pdf');
        
        $this->Acl->allow($group, 'controllers/attachments/communique');
        $this->Acl->allow($group, 'controllers/attachments/broadcasting');
        $this->Acl->allow($group, 'controllers/attachments/program_evaluation_view');
        $this->Acl->allow($group, 'controllers/attachments/repository_view');
        $this->Acl->allow($group, 'controllers/attachments/status_program_evaluation_view');
        
        $this->Acl->allow($group, 'controllers/formEvaluations/index_evaluations');
        $this->Acl->allow($group, 'controllers/formEvaluations/list_evaluations');
        $this->Acl->allow($group, 'controllers/formEvaluations/list_pattern');
        $this->Acl->allow($group, 'controllers/formEvaluations/list_services');
        $this->Acl->allow($group, 'controllers/formEvaluations/pattern_one');
        $this->Acl->allow($group, 'controllers/formEvaluations/pattern_two');
        $this->Acl->allow($group, 'controllers/formEvaluations/pattern_three');
        $this->Acl->allow($group, 'controllers/formEvaluations/pdf');
        $this->Acl->allow($group, 'controllers/formEvaluations/pattern_count');
        $this->Acl->allow($group, 'controllers/formEvaluations/guide_status');
        $this->Acl->allow($group, 'controllers/formEvaluations/description');
        $this->Acl->allow($group, 'controllers/formEvaluations/verifiers_status');
        
        $this->Acl->allow($group, 'controllers/approvals/add');
        $this->Acl->allow($group, 'controllers/approvals/search_status');
        $this->Acl->allow($group, 'controllers/approvals/view');

        $this->Acl->allow($group, 'controllers/technicalAssistances/list_technical_assistances');
        
        $this->Acl->allow($group, 'controllers/users/edit');
        $this->Acl->allow($group, 'controllers/users/login');
        $this->Acl->allow($group, 'controllers/users/home');
        
        // allow "Sector Ejecutor" to posts and widgets
        $group->id = 4;
        $this->Acl->deny($group, 'controllers');
        
        $this->Acl->allow($group, 'controllers/attachments/delete');
        $this->Acl->allow($group, 'controllers/attachments/program_evaluation');
        $this->Acl->allow($group, 'controllers/attachments/repository');
        
        $this->Acl->allow($group, 'controllers/people/home_sector');
        $this->Acl->allow($group, 'controllers/people/run');
        
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/section_one');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/section_one_edit');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/section_two');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/section_two_edit');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/section_one_edit');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/section_three');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/section_three_edit');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/section_four');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/section_four_edit');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/list_items');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/new_pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/pmg_indicator');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/valued_checkbox');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/description_measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/valued_checkbox');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_one');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_two');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_four');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/find_field');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/delete');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/summary');
        
        $this->Acl->allow($group, 'controllers/formEvaluations/pattern_count');
        $this->Acl->allow($group, 'controllers/formEvaluations/guide_status');
        $this->Acl->allow($group, 'controllers/formEvaluations/description');
        
        $this->Acl->allow($group, 'controllers/personMessages/add');
        $this->Acl->allow($group, 'controllers/personMessages/add_implementation'); 
        $this->Acl->allow($group, 'controllers/personMessages/add_evaluation'); 
        $this->Acl->allow($group, 'controllers/personMessages/pdf');
        $this->Acl->allow($group, 'controllers/personMessages/count_days');
        $this->Acl->allow($group, 'controllers/personMessages/periods_technical_assistance');
           
        $this->Acl->allow($group, 'controllers/formProgresses/list_items');   
        $this->Acl->allow($group, 'controllers/formProgresses/items');  
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress');
        $this->Acl->allow($group, 'controllers/formProgresses/list_items_evaluations');   
        $this->Acl->allow($group, 'controllers/formProgresses/items_evaluations');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_evaluations');
        $this->Acl->allow($group, 'controllers/formProgresses/checkers_pdf');
        
        $this->Acl->allow($group, 'controllers/formEvaluations/pdf');  
        $this->Acl->allow($group, 'controllers/formEvaluations/pattern_count');
        $this->Acl->allow($group, 'controllers/formEvaluations/verifiers_status');
        
        $this->Acl->allow($group, 'controllers/users/edit');
        $this->Acl->allow($group, 'controllers/users/login');
        $this->Acl->allow($group, 'controllers/users/home');
        
        // allow "Sectorialista" to posts and widgets
        $group->id = 5;
        $this->Acl->deny($group, 'controllers');
        
        $this->Acl->allow($group, 'controllers/people/run');
        $this->Acl->allow($group, 'controllers/people/home_sectorist');
        
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/index');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/new_pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/description_measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/valued_checkbox');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_one');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_one_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_two');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_two_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_three_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_four');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_four_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/find_field');
        
        $this->Acl->allow($group, 'controllers/personMessages/add');
        $this->Acl->allow($group, 'controllers/personMessages/add_implementation'); 
        $this->Acl->allow($group, 'controllers/personMessages/add_evaluation'); 
        $this->Acl->allow($group, 'controllers/personMessages/records');
        $this->Acl->allow($group, 'controllers/personMessages/pdf');
        $this->Acl->allow($group, 'controllers/personMessages/count_days');
        $this->Acl->allow($group, 'controllers/personMessages/periods_technical_assistance');
        
        $this->Acl->allow($group, 'controllers/formProgresses/list_items');
        $this->Acl->allow($group, 'controllers/formProgresses/items');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_view');
        $this->Acl->allow($group, 'controllers/formProgresses/list_items_evaluations');   
        $this->Acl->allow($group, 'controllers/formProgresses/items_evaluations');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_evaluations_view');
        $this->Acl->allow($group, 'controllers/formProgresses/checkers_pdf');
        
        $this->Acl->allow($group, 'controllers/formFeedbacks/index_feedback');
        $this->Acl->allow($group, 'controllers/formFeedbacks/add');
        $this->Acl->allow($group, 'controllers/formFeedbacks/pdf');
        
        $this->Acl->allow($group, 'controllers/attachments/communique');
        $this->Acl->allow($group, 'controllers/attachments/broadcasting');
        $this->Acl->allow($group, 'controllers/attachments/program_evaluation_view');
        $this->Acl->allow($group, 'controllers/attachments/repository_view');
        $this->Acl->allow($group, 'controllers/attachments/status_program_evaluation_view');
        
        $this->Acl->allow($group, 'controllers/formEvaluations/index_evaluations');
        $this->Acl->allow($group, 'controllers/formEvaluations/list_evaluations');
        $this->Acl->allow($group, 'controllers/formEvaluations/list_pattern');
        $this->Acl->allow($group, 'controllers/formEvaluations/list_services');
        $this->Acl->allow($group, 'controllers/formEvaluations/pattern_one');
        $this->Acl->allow($group, 'controllers/formEvaluations/pattern_two');
        $this->Acl->allow($group, 'controllers/formEvaluations/pattern_three');
        $this->Acl->allow($group, 'controllers/formEvaluations/pdf');
        $this->Acl->allow($group, 'controllers/formEvaluations/pattern_count');
        $this->Acl->allow($group, 'controllers/formEvaluations/guide_status');
        $this->Acl->allow($group, 'controllers/formEvaluations/description');
        $this->Acl->allow($group, 'controllers/formEvaluations/verifiers_status');
        
        $this->Acl->allow($group, 'controllers/approvals/add');
        $this->Acl->allow($group, 'controllers/approvals/search_status');
        $this->Acl->allow($group, 'controllers/approvals/view');
        
        $this->Acl->allow($group, 'controllers/users/edit');
        $this->Acl->allow($group, 'controllers/users/login');
        $this->Acl->allow($group, 'controllers/users/home');

        $this->Acl->allow($group, 'controllers/ministries/work_program');
        
        // allow "Jefatura División" to posts and widgets
        $group->id = 6;
        $this->Acl->deny($group, 'controllers');

        $this->Acl->allow($group, 'controllers/attachments/program_evaluation_view');
        $this->Acl->allow($group, 'controllers/attachments/repository_view');
        
        $this->Acl->allow($group, 'controllers/people/home_leadership');
        $this->Acl->allow($group, 'controllers/people/run');
        
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/index');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/new_pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/description_measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/valued_checkbox');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_one');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_one_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_two');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_two_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_three_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_four');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_four_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/find_field');
        
        $this->Acl->allow($group, 'controllers/approvals/add');
        $this->Acl->allow($group, 'controllers/approvals/search_status');
        $this->Acl->allow($group, 'controllers/approvals/view');
        
        $this->Acl->allow($group, 'controllers/personMessages/add');
        $this->Acl->allow($group, 'controllers/personMessages/add_implementation'); 
        $this->Acl->allow($group, 'controllers/personMessages/add_evaluation'); 
        $this->Acl->allow($group, 'controllers/personMessages/records');
        $this->Acl->allow($group, 'controllers/personMessages/pdf');
        $this->Acl->allow($group, 'controllers/personMessages/count_days');
        $this->Acl->allow($group, 'controllers/personMessages/periods_technical_assistance');
        
        $this->Acl->allow($group, 'controllers/formProgresses/list_items');
        $this->Acl->allow($group, 'controllers/formProgresses/items');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_view');
        $this->Acl->allow($group, 'controllers/formProgresses/list_items_evaluations');   
        $this->Acl->allow($group, 'controllers/formProgresses/items_evaluations');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_evaluations_view');
        $this->Acl->allow($group, 'controllers/formProgresses/checkers_pdf');
        
        $this->Acl->allow($group, 'controllers/formFeedbacks/index_feedback');
        $this->Acl->allow($group, 'controllers/formFeedbacks/edit');
        
        $this->Acl->allow($group, 'controllers/formEvaluations/list_services');
        $this->Acl->allow($group, 'controllers/formEvaluations/list_evaluations');
        $this->Acl->allow($group, 'controllers/formEvaluations/pdf');
        $this->Acl->allow($group, 'controllers/formEvaluations/guide_status');
        $this->Acl->allow($group, 'controllers/formEvaluations/pattern_count');
        $this->Acl->allow($group, 'controllers/formEvaluations/guide_status');
        $this->Acl->allow($group, 'controllers/formEvaluations/description');
        $this->Acl->allow($group, 'controllers/formEvaluations/verifiers_status');
        
        $this->Acl->allow($group, 'controllers/approvals/add');
        $this->Acl->allow($group, 'controllers/approvals/search_status');
        $this->Acl->allow($group, 'controllers/approvals/view');
        
        $this->Acl->allow($group, 'controllers/users/edit');
        $this->Acl->allow($group, 'controllers/users/login');
        
        // allow "Subsecretaria" to posts and widgets
        $group->id = 7;
        $this->Acl->deny($group, 'controllers');

        $this->Acl->allow($group, 'controllers/attachments/program_evaluation_view');
        $this->Acl->allow($group, 'controllers/attachments/repository_view');
        
        $this->Acl->allow($group, 'controllers/people/home_undersecretary');
        $this->Acl->allow($group, 'controllers/people/run');
        
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/index');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/new_pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/description_measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/valued_checkbox');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_one');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_one_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_two');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_two_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_three_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_four');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_four_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/find_field');
        
        $this->Acl->allow($group, 'controllers/approvals/add');
        $this->Acl->allow($group, 'controllers/approvals/search_status');
        $this->Acl->allow($group, 'controllers/approvals/view');
        
        $this->Acl->allow($group, 'controllers/personMessages/add');
        $this->Acl->allow($group, 'controllers/personMessages/add_implementation'); 
        $this->Acl->allow($group, 'controllers/personMessages/add_evaluation'); 
        $this->Acl->allow($group, 'controllers/personMessages/records');
        $this->Acl->allow($group, 'controllers/personMessages/pdf');
        $this->Acl->allow($group, 'controllers/personMessages/count_days');
        $this->Acl->allow($group, 'controllers/personMessages/periods_technical_assistance');
        
        $this->Acl->allow($group, 'controllers/formProgresses/list_items');
        $this->Acl->allow($group, 'controllers/formProgresses/items');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_view');
        $this->Acl->allow($group, 'controllers/formProgresses/list_items_evaluations');   
        $this->Acl->allow($group, 'controllers/formProgresses/items_evaluations');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_evaluations_view');
        $this->Acl->allow($group, 'controllers/formProgresses/checkers_pdf');

        $this->Acl->allow($group, 'controllers/formFeedbacks/index_feedback');
        $this->Acl->allow($group, 'controllers/formFeedbacks/edit');
        
        $this->Acl->allow($group, 'controllers/formEvaluations/list_services');
        $this->Acl->allow($group, 'controllers/formEvaluations/list_evaluations');
        $this->Acl->allow($group, 'controllers/formEvaluations/pdf');
        $this->Acl->allow($group, 'controllers/formEvaluations/guide_status');
        $this->Acl->allow($group, 'controllers/formEvaluations/pattern_count');
        $this->Acl->allow($group, 'controllers/formEvaluations/guide_status');
        $this->Acl->allow($group, 'controllers/formEvaluations/description');
        $this->Acl->allow($group, 'controllers/formEvaluations/verifiers_status');
        
        $this->Acl->allow($group, 'controllers/approvals/add');
        $this->Acl->allow($group, 'controllers/approvals/search_status');
        $this->Acl->allow($group, 'controllers/approvals/view');
        
        $this->Acl->allow($group, 'controllers/users/edit');
        $this->Acl->allow($group, 'controllers/users/login');

        // allow "Representante Ministerial" to posts and widgets
        $group->id = 8;
        $this->Acl->deny($group, 'controllers');

        $this->Acl->allow($group, 'controllers/attachments/program_evaluation_view');
        $this->Acl->allow($group, 'controllers/attachments/repository_view');
        
        $this->Acl->allow($group, 'controllers/people/home_ministerial_representative');
        $this->Acl->allow($group, 'controllers/people/run');
        
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/index');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/new_pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/description_measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/valued_checkbox');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_one');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_one_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_two');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_two_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_three_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_four');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_four_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/find_field');
        
        $this->Acl->allow($group, 'controllers/approvals/search_status');
        $this->Acl->allow($group, 'controllers/approvals/view');
        
        $this->Acl->allow($group, 'controllers/personMessages/add');
        $this->Acl->allow($group, 'controllers/personMessages/add_implementation'); 
        $this->Acl->allow($group, 'controllers/personMessages/add_evaluation'); 
        $this->Acl->allow($group, 'controllers/personMessages/records');
        $this->Acl->allow($group, 'controllers/personMessages/pdf');
        $this->Acl->allow($group, 'controllers/personMessages/count_days');
        $this->Acl->allow($group, 'controllers/personMessages/periods_technical_assistance');
        
        $this->Acl->allow($group, 'controllers/formProgresses/list_items');
        $this->Acl->allow($group, 'controllers/formProgresses/items');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_view');
        $this->Acl->allow($group, 'controllers/formProgresses/list_items_evaluations');   
        $this->Acl->allow($group, 'controllers/formProgresses/items_evaluations');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_evaluations_view');
        $this->Acl->allow($group, 'controllers/formProgresses/checkers_pdf');
        
        $this->Acl->allow($group, 'controllers/formFeedbacks/index_feedback');
        $this->Acl->allow($group, 'controllers/formFeedbacks/edit');
        
        $this->Acl->allow($group, 'controllers/formEvaluations/list_services_view');
        $this->Acl->allow($group, 'controllers/formEvaluations/list_evaluations');
        $this->Acl->allow($group, 'controllers/formEvaluations/pdf');
        $this->Acl->allow($group, 'controllers/formEvaluations/guide_status');
        $this->Acl->allow($group, 'controllers/formEvaluations/pattern_count');
        $this->Acl->allow($group, 'controllers/formEvaluations/guide_status');
        $this->Acl->allow($group, 'controllers/formEvaluations/description');
        $this->Acl->allow($group, 'controllers/formEvaluations/verifiers_status');
        
        $this->Acl->allow($group, 'controllers/approvals/add');
        $this->Acl->allow($group, 'controllers/approvals/search_status');
        $this->Acl->allow($group, 'controllers/approvals/view');
        
        $this->Acl->allow($group, 'controllers/users/edit');
        $this->Acl->allow($group, 'controllers/users/login');

        // allow "Ministra" to posts and widgets
        $group->id = 9;
        $this->Acl->deny($group, 'controllers');

        $this->Acl->allow($group, 'controllers/attachments/program_evaluation_view');
        $this->Acl->allow($group, 'controllers/attachments/repository_view');
        
        $this->Acl->allow($group, 'controllers/people/home_ministry');
        $this->Acl->allow($group, 'controllers/people/run');
        
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/index');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/new_pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/description_measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/valued_checkbox');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_one');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_one_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_two');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_two_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_three_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_four');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_four_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/find_field');
        
        $this->Acl->allow($group, 'controllers/approvals/search_status');
        $this->Acl->allow($group, 'controllers/approvals/view');
        
        $this->Acl->allow($group, 'controllers/personMessages/add');
        $this->Acl->allow($group, 'controllers/personMessages/add_implementation'); 
        $this->Acl->allow($group, 'controllers/personMessages/add_evaluation'); 
        $this->Acl->allow($group, 'controllers/personMessages/records');
        $this->Acl->allow($group, 'controllers/personMessages/pdf');
        $this->Acl->allow($group, 'controllers/personMessages/count_days');
        $this->Acl->allow($group, 'controllers/personMessages/periods_technical_assistance');
        
        $this->Acl->allow($group, 'controllers/formProgresses/list_items');
        $this->Acl->allow($group, 'controllers/formProgresses/items');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_view');
        $this->Acl->allow($group, 'controllers/formProgresses/list_items_evaluations');   
        $this->Acl->allow($group, 'controllers/formProgresses/items_evaluations');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_evaluations_view');
        $this->Acl->allow($group, 'controllers/formProgresses/checkers_pdf');
        
        $this->Acl->allow($group, 'controllers/formFeedbacks/index_feedback');
        $this->Acl->allow($group, 'controllers/formFeedbacks/edit');
        
        $this->Acl->allow($group, 'controllers/formEvaluations/list_services_view');
        $this->Acl->allow($group, 'controllers/formEvaluations/list_evaluations');
        $this->Acl->allow($group, 'controllers/formEvaluations/pdf');
        $this->Acl->allow($group, 'controllers/formEvaluations/guide_status');
        $this->Acl->allow($group, 'controllers/formEvaluations/pattern_count');
        $this->Acl->allow($group, 'controllers/formEvaluations/guide_status');
        $this->Acl->allow($group, 'controllers/formEvaluations/description');
        $this->Acl->allow($group, 'controllers/formEvaluations/verifiers_status');
        
        $this->Acl->allow($group, 'controllers/approvals/add');
        $this->Acl->allow($group, 'controllers/approvals/search_status');
        $this->Acl->allow($group, 'controllers/approvals/view');
        
        $this->Acl->allow($group, 'controllers/users/edit');
        $this->Acl->allow($group, 'controllers/users/login');

        // allow "Observador(a)" to posts and widgets
        $group->id = 10;
        $this->Acl->deny($group, 'controllers');

        $this->Acl->allow($group, 'controllers/attachments/program_evaluation_view');
        
        $this->Acl->allow($group, 'controllers/people/home_observer');
        $this->Acl->allow($group, 'controllers/people/run');
        
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/index');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/new_pdf');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/description_measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/valued_checkbox');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_one');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_one_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_two');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_two_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_three_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_four');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/report_four_excel');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/measure');
        $this->Acl->allow($group, 'controllers/answerWorkPrograms/find_field');
        
        $this->Acl->allow($group, 'controllers/approvals/search_status');
        $this->Acl->allow($group, 'controllers/approvals/view');
        
        $this->Acl->allow($group, 'controllers/personMessages/add');
        $this->Acl->allow($group, 'controllers/personMessages/add_implementation'); 
        $this->Acl->allow($group, 'controllers/personMessages/add_evaluation'); 
        $this->Acl->allow($group, 'controllers/personMessages/records');
        $this->Acl->allow($group, 'controllers/personMessages/pdf');
        $this->Acl->allow($group, 'controllers/personMessages/count_days');
        $this->Acl->allow($group, 'controllers/personMessages/periods_technical_assistance');
        
        $this->Acl->allow($group, 'controllers/formProgresses/list_items');
        $this->Acl->allow($group, 'controllers/formProgresses/items');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_view');
        $this->Acl->allow($group, 'controllers/formProgresses/list_items_evaluations');   
        $this->Acl->allow($group, 'controllers/formProgresses/items_evaluations');
        $this->Acl->allow($group, 'controllers/formProgresses/items_progress_evaluations_view');
        $this->Acl->allow($group, 'controllers/formProgresses/checkers_pdf');
        
        $this->Acl->allow($group, 'controllers/formFeedbacks/index_feedback');
        $this->Acl->allow($group, 'controllers/formFeedbacks/edit');
        
        $this->Acl->allow($group, 'controllers/formEvaluations/list_services_view');
        $this->Acl->allow($group, 'controllers/formEvaluations/list_evaluations');
        $this->Acl->allow($group, 'controllers/formEvaluations/pdf');
        $this->Acl->allow($group, 'controllers/formEvaluations/guide_status');
        $this->Acl->allow($group, 'controllers/formEvaluations/pattern_count');
        $this->Acl->allow($group, 'controllers/formEvaluations/guide_status');
        $this->Acl->allow($group, 'controllers/formEvaluations/description');
        $this->Acl->allow($group, 'controllers/formEvaluations/verifiers_status');
        
        $this->Acl->allow($group, 'controllers/approvals/add');
        $this->Acl->allow($group, 'controllers/approvals/search_status');
        $this->Acl->allow($group, 'controllers/approvals/view');
        
        $this->Acl->allow($group, 'controllers/users/edit');
        $this->Acl->allow($group, 'controllers/users/login');

        // we add an exit to avoid an ugly "missing views" error message
        echo "all done";
        exit;
    }
		
}
