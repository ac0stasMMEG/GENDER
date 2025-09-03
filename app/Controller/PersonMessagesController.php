<?php
App::uses('AppController', 'Controller');
/**
 * PersonMessages Controller
 *
 * @property PersonMessage $PersonMessage
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class PersonMessagesController extends AppController {

/**
 * Components
 *
 * @var array
 */
	public $components = array('Paginator', 'Session', 'Flash', 'RequestHandler');

/**
 * index method
 *
 * @return void
 */
	public function index() {

		$personMessages = $this->PersonMessage->find('all');
		$this->set(compact('personMessages'));
		
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->PersonMessage->exists($id)) {
			throw new NotFoundException(__('Invalid person message'));
		}
		$options = array('conditions' => array('PersonMessage.' . $this->PersonMessage->primaryKey => $id));
		$this->set('personMessage', $this->PersonMessage->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add($serviceId = null) {
        
        App::import('Controller', 'Attachments');
        $attachController = new AttachmentsController;
        
        $this->loadModel('Person');
        $this->loadModel('Period');
        
		if ($this->request->is('post')) { //debug($this->request->data); exit;
                                         
            $addressees = $this->request->data['PersonMessage']['to'];
			$send = true;  
			$this->request->data['PersonMessage']['to'] = implode(';', $addressees);

			if($this->request->data['PersonMessage']['message_type_id'] == '62a9f96e-f970-48c8-8957-4ac485ff8141'): //debug($this->request->data);
				if($this->request->data['TechnicalAssistance']['meet_date'] <> ''): //debug('Si'); exit;
					if($this->PersonMessage->TechnicalAssistance->save($this->request->data['TechnicalAssistance'])):
						$this->request->data['PersonMessage']['technical_assistance_id'] = $this->PersonMessage->TechnicalAssistance->getInsertID();
					endif;
				endif;
			endif;
			
			if($this->PersonMessage->save($this->request->data['PersonMessage'])){

				$serviceId = $this->request->data['PersonMessage']['ministry_id'];
				$insertedId = $this->PersonMessage->getLastInsertId();
				$attachIds = null;

				if($this->request->data['Attachment']['data'][0]['name'] <> ''):
					foreach($this->request->data['Attachment']['data'] as $attachemnts):
						if($attachemnts['name']):
							$attachemnts['attachment_type_id'] = '619b9627-3828-49b1-905d-070085ff8141'; //Tipo Informativo
							$attachId = $attachController->attach_file($attachemnts, $insertedId);
							$attachIds[$attachId] = $attachId;            
						endif; 
					endforeach;
				endif;	

				foreach($addressees as $addressee):
					$subject = $this->request->data['PersonMessage']['message_type_id'];
					$to = $addressee;
					$message = $this->request->data['PersonMessage']['message'];

					$statusQuery = $attachController->send_email($to, $subject, $message, $attachIds, $serviceId, true);
				endforeach;
			}else{
				$send = false;
			} //exit;
            
            if($send){
                $this->Session->setFlash(__('Mensaje enviado correctamente.'), 'flash/success');
            }else{
                $this->Session->setFlash(__('El mensaje no pudo ser enviado. Por favor, inténtelo nuevamente.'), 'flash/error');
            }     
            
			$this->redirect(array('action' => 'add', $serviceId));
		}
        
        $discardId = ''; 
		$tos = $messagesTos = null;
		$personId = $this->Session->read('Auth.User.person_id'); //debug($personId);
		$period = $this->Session->read('Auth.User.period');
		$periodId = $this->Period->field('id', array('name' => $period));
		$chargeId = $this->Session->read('Auth.User.Person.charge_id');
		$groupId = $this->Session->read('Auth.User.group_id');
		$email = $this->Session->read('Auth.User.Person.email');
		
		if($groupId === '1'): // Administrador

			$ministryListIds['62a9db2b-7e54-4402-94cc-4ac485ff8141'] = '62a9db2b-7e54-4402-94cc-4ac485ff8141';

			$ministryListName = ($ministryListIds) ? $this->PersonMessage->Person->Ministry->find('list', array('order' => array('name' => 'ASC'), 'conditions' => array('id IN' => $ministryListIds))) : $this->PersonMessage->Person->Ministry->find('list', array('conditions' => array('parent_id IS NOT NULL'), 'order' => array('name' => 'ASC')));

			if($serviceId):
				$tos = $this->PersonMessage->Person->find('all', array('conditions' => array('Person.ministry_id' => $serviceId))); //debug($tos);
				$messagesTos[$personId] = $personId; //debug($messagesTos);
				$messagesTos += Set::combine($tos, '{n}.Person.id', '{n}.Person.id'); //debug($messagesTos);
			endif;	

		elseif($groupId === '7'): // Subsecretaria
			
			$ministryListIds['62a9e48c-9054-449b-bcf9-4ac485ff8141'] = '62a9e48c-9054-449b-bcf9-4ac485ff8141';

			$ministryListName = ($ministryListIds) ? $this->PersonMessage->Person->Ministry->find('list', array('order' => array('name' => 'ASC'), 'conditions' => array('id IN' => $ministryListIds))) : $this->PersonMessage->Person->Ministry->find('list', array('conditions' => array('parent_id IS NOT NULL'), 'order' => array('name' => 'ASC')));

			if($serviceId):
				$tos = $this->PersonMessage->Person->find('all', array('conditions' => array('Person.ministry_id' => $serviceId))); //debug($tos);
				$messagesTos[$personId] = $personId; //debug($messagesTos);
				$messagesTos += Set::combine($tos, '{n}.Person.id', '{n}.Person.id'); //debug($messagesTos);
			endif;

        elseif($chargeId == '62b07526-b78c-430d-abad-4ac485ff8141'): // Sectorialista

			$ministriesList = $this->Person->find('all', array('conditions' => array('Person.id' => $personId)));
			$ministryList = Hash::combine($ministriesList[0]['ChildPerson'] , '{n}.id', '{n}.id'); //debug($ministriesList);
			$ministryListIds = Hash::combine($ministriesList[0]['ChildPerson'] , '{n}.ministry_id', '{n}.ministry_id'); //debug($ministryListIds);

			if($this->Session->read('Auth.User.group_id') == 1): // Administrador
				$ministryListIds['62a9db2b-7e54-4402-94cc-4ac485ff8141'] = '62a9db2b-7e54-4402-94cc-4ac485ff8141';
			endif;

			$ministryListName = ($ministryListIds) ? $this->PersonMessage->Person->Ministry->find('list', array('order' => array('name' => 'ASC'), 'conditions' => array('id IN' => $ministryListIds))) : $this->PersonMessage->Person->Ministry->find('list', array('conditions' => array('parent_id IS NOT NULL'), 'order' => array('name' => 'ASC')));

			if($serviceId):
				$tos = $this->PersonMessage->Person->find('all', array('conditions' => array('Person.ministry_id' => $serviceId))); //debug($tos);
				$messagesTos[$personId] = $personId; //debug($messagesTos);
				$messagesTos += Set::combine($tos, '{n}.Person.id', '{n}.Person.id'); //debug($messagesTos);
			endif;	

        else:
            $personParentId = $this->Session->read('Auth.User.Person.parent_id');
			$ministryId = $this->Session->read('Auth.User.Person.ministry_id');

			$serviceId = (is_null($serviceId)) ? $ministryId : $serviceId;

			$ministryListName = $this->PersonMessage->Person->Ministry->find('list', array('conditions' => array('id' => $ministryId)));
            $tos = $this->PersonMessage->Person->find('all', array('conditions' => array('Person.id <>' => $personId, 'OR' => array('Person.id' => $personParentId, 'Person.ministry_id' => $serviceId)))); //debug($tos);
            $discardId = '62a9f96e-f970-48c8-8957-4ac485ff8141'; // Registro Asignación Técnica
			$messagesTos = Set::combine($tos, '{n}.Person.id', '{n}.Person.id'); //debug($messagesTos);
        endif; 
        
        $to = Set::combine($tos, '{n}.Person.email', array('{0} {1} - {2}', '{n}.Person.name', '{n}.Person.lastname', '{n}.Charge.name')); //debug($to);

		if($serviceId == '62a9e48c-9054-449b-bcf9-4ac485ff8141'): // Subsecretaria de la Mujer
			$personPlus = $this->PersonMessage->Person->User->find('all', array('conditions' => array('group_id' => 7), 'recursive' => 2)); //debug($personPlus);
			
			foreach($personPlus as $personOne):
				$to[$personOne['Person']['email']] = $personOne['Person']['name'].' '.$personOne['Person']['lastname'].' - '.$personOne['Person']['Charge']['name'];
			endforeach; //debug($to);

			$personSectorialist = $this->PersonMessage->Person->find('first', array('conditions' => array('Person.id' => '632b0655-22ac-4a88-a56d-43600a500003', 'Person.charge_id' => '62b07526-b78c-430d-abad-4ac485ff8141')));
			$to[$personSectorialist['Person']['email']] = $personSectorialist['Person']['name'].' '.$personSectorialist['Person']['lastname'].' - '.$personSectorialist['Charge']['name'];

			unset($to[$email]);
		endif;

		if($chargeId == '61829092-a0ac-4528-bd7e-391085ff8141'): // Encargado/a PMG
			$messageTypes = [
				'Programa de Trabajo' => [
					'61ae1bdd-f134-493c-9640-321085ff8141' => 'en Proceso',
					'61ae1bd0-cc20-4aa4-99f3-321085ff8141' => 'Enviado a Formalización'
				],
				'Ficha Asistencia Técnica' => [
					'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso',
					'64874235-80c8-429b-9219-69443438719f' => 'Aprobado - Sector'
				]
			];
		elseif($chargeId == '6182907e-2c90-4bc6-be2a-391085ff8141'): // Encargado/a Planificación
			$messageTypes = [
				'Programa de Trabajo' => [
					'61ae1bdd-f134-493c-9640-321085ff8141' => 'en Proceso',
				],
				'Ficha Asistencia Técnica' => [
					'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso'
				]
			];
		elseif($chargeId == '61f7d95b-19d0-42b3-b2e4-1cc485ff8141'): // Jefe/a de Servicio
			$messageTypes = [
				'Programa de Trabajo' => [
					'61ae1bdd-f134-493c-9640-321085ff8141' => 'en Proceso',
					'61ae1bd6-9854-402a-a1b0-321085ff8141' => 'Aprobado - Jefa/e de Servicio'
				],
				'Ficha Asistencia Técnica' => [
					'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso'
				]
			];
		elseif($chargeId == '62b07526-b78c-430d-abad-4ac485ff8141'): // Sectorialista
			$messageTypes = $this->PersonMessage->MessageType->find('list', array('conditions' => array('id' => array('61ae1bdd-f134-493c-9640-321085ff8141', '0833e8fa-4ee6-11ed-9a30-005056966c5d', '62a9f96e-f970-48c8-8957-4ac485ff8141'))));
			$messageTypes = [
				'Programa de Trabajo' => [
					'61ae1bdd-f134-493c-9640-321085ff8141' => 'en Proceso',
					'0833e8fa-4ee6-11ed-9a30-005056966c5d' => 'Aprobado - Ministerio de la Mujer'
				],
				'Ficha Asistencia Técnica' => [
					'62a9f96e-f970-48c8-8957-4ac485ff8141' => 'Crear',
					'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso',
					'64242b12-5fd4-4197-affd-600c3438719f' => 'Aprobado - Sectorialista'
				]
			];
		elseif($groupId === '7'): // Subsecretaria
			$messageTypes = [
				'Programa de Trabajo' => [
					'61ae1bdd-f134-493c-9640-321085ff8141' => 'en Proceso',
					'61ae1bd6-9854-402a-a1b0-321085ff8141' => 'Aprobado - Jefa/e de Servicio'
				],
				'Ficha Asistencia Técnica' => [
					'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso'
				]
			];
		else:
			$messageTypes = [
				'Programa de Trabajo' => [
					'61ae1bdd-f134-493c-9640-321085ff8141' => 'en Proceso',
					'61ae1bd0-cc20-4aa4-99f3-321085ff8141' => 'Enviado a Formalización',
					'61ae1bd6-9854-402a-a1b0-321085ff8141' => 'Aprobado - Jefa/e de Servicio',
					'0833e8fa-4ee6-11ed-9a30-005056966c5d' => 'Aprobado - Ministerio de la Mujer'
				],
				'Ficha Asistencia Técnica' => [
					'62a9f96e-f970-48c8-8957-4ac485ff8141' => 'Crear',
					'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso',
					'64242b12-5fd4-4197-affd-600c3438719f' => 'Aprobado - Sectorialista'
				]
			];
		endif;
		
		$technicalAssistance = $this->PersonMessage->find('first', array('conditions' => array('PersonMessage.ministry_id' => $serviceId, 'PersonMessage.technical_assistance_id <>' => NULL, 'phase' => 1), 'order' => array('PersonMessage.created' => 'DESC'))); //debug($technicalAssistance);
		$attachments = $this->PersonMessage->Attachment->find('list');
        $messages = ($messagesTos) ? $this->PersonMessage->find('all', array('conditions' => array('message_type_id <>' =>  array('6234c68c-ea00-470f-8ce8-4f5885ff8141', '62ab9962-0944-4cb6-9b26-4ac485ff8141'), 'PersonMessage.period_id' => $periodId, 'PersonMessage.ministry_id' => $serviceId, 'phase' => 1), 'order' => array('PersonMessage.created' => 'ASC'))) : null; //debug($messages);
		$months = $this->months;

		$this->set(compact('messageTypes', 'attachments', 'messages', 'to', 'periodId', 'ministryListName', 'serviceId', 'test', 'months', 'technicalAssistance'));
	}

/**
 * add_implementation method
 *
 * @return void
 */
public function add_implementation($period = null, $serviceId = null) {
        
	App::import('Controller', 'Attachments');
	$attachController = new AttachmentsController;
	
	$this->loadModel('Person');
	$this->loadModel('Period');
        
	if ($this->request->is('post')) { //debug($this->request->data); exit;
										
		$addressees = $this->request->data['PersonMessage']['to'];
		$send = true;  
		$this->request->data['PersonMessage']['to'] = implode(';', $addressees);

		if($this->request->data['PersonMessage']['message_type_id'] == '62a9f96e-f970-48c8-8957-4ac485ff8141'): //debug($this->request->data);
			if($this->request->data['TechnicalAssistance']['meet_date'] <> ''): //debug('Si'); exit;
				if($this->PersonMessage->TechnicalAssistance->save($this->request->data['TechnicalAssistance'])):
					$this->request->data['PersonMessage']['technical_assistance_id'] = $this->PersonMessage->TechnicalAssistance->getInsertID();
				endif;
			endif;
		endif;
		
		if($this->PersonMessage->save($this->request->data['PersonMessage'])){

			$serviceId = $this->request->data['PersonMessage']['ministry_id'];
			$insertedId = $this->PersonMessage->getLastInsertId();
			$attachIds = null;

			if($this->request->data['Attachment']['data'][0]['name'] <> ''):
				foreach($this->request->data['Attachment']['data'] as $attachemnts):
					if($attachemnts['name']):
						$attachemnts['attachment_type_id'] = '619b9627-3828-49b1-905d-070085ff8141'; //Tipo Informativo
						$attachId = $attachController->attach_file($attachemnts, $insertedId);
						$attachIds[$attachId] = $attachId;            
					endif; 
				endforeach;
			endif;	

			foreach($addressees as $addressee):
				$subject = $this->request->data['PersonMessage']['message_type_id'];
				$to = $addressee;
				$message = $this->request->data['PersonMessage']['message'];

				$statusQuery = $attachController->send_email($to, $subject, $message, $attachIds, $serviceId);
			endforeach;
		}else{
			$send = false;
		} //exit;
		
		if($send){
			$this->Session->setFlash(__('Mensaje enviado correctamente.'), 'flash/success');
		}else{
			$this->Session->setFlash(__('El mensaje no pudo ser enviado. Por favor, inténtelo nuevamente.'), 'flash/error');
		}     
		
		$this->redirect(array('action' => 'add_implementation', $serviceId));
	}
	
	$discardId = ''; 
	$tos = $messagesTos = null;
	$personId = $this->Session->read('Auth.User.person_id'); //debug($personId);
	$period = $this->Session->read('Auth.User.period');
	$periodId = $this->Period->field('id', array('name' => $period));
	$chargeId = $this->Session->read('Auth.User.Person.charge_id');
	$groupId = $this->Session->read('Auth.User.group_id');
	
	if($groupId === '1'): // Administrador

		$ministryListIds['62a9db2b-7e54-4402-94cc-4ac485ff8141'] = '62a9db2b-7e54-4402-94cc-4ac485ff8141';

		$ministryListName = ($ministryListIds) ? $this->PersonMessage->Person->Ministry->find('list', array('order' => array('name' => 'ASC'), 'conditions' => array('id IN' => $ministryListIds))) : $this->PersonMessage->Person->Ministry->find('list', array('conditions' => array('parent_id IS NOT NULL'), 'order' => array('name' => 'ASC')));

		if($serviceId):
			$tos = $this->PersonMessage->Person->find('all', array('conditions' => array('Person.ministry_id' => $serviceId))); //debug($tos);
			$messagesTos[$personId] = $personId; //debug($messagesTos);
			$messagesTos += Set::combine($tos, '{n}.Person.id', '{n}.Person.id'); //debug($messagesTos);
		endif;	

	elseif($groupId === '7'): // Subsecretaria
		
		$ministryListIds['62a9e48c-9054-449b-bcf9-4ac485ff8141'] = '62a9e48c-9054-449b-bcf9-4ac485ff8141';

		$ministryListName = ($ministryListIds) ? $this->PersonMessage->Person->Ministry->find('list', array('order' => array('name' => 'ASC'), 'conditions' => array('id IN' => $ministryListIds))) : $this->PersonMessage->Person->Ministry->find('list', array('conditions' => array('parent_id IS NOT NULL'), 'order' => array('name' => 'ASC')));

		if($serviceId):
			$tos = $this->PersonMessage->Person->find('all', array('conditions' => array('Person.ministry_id' => $serviceId))); //debug($tos);
			$messagesTos[$personId] = $personId; //debug($messagesTos);
			$messagesTos += Set::combine($tos, '{n}.Person.id', '{n}.Person.id'); //debug($messagesTos);
		endif;
	elseif($this->Session->read('Auth.User.group_id') == '3'):
		
		$ministryListName = $this->PersonMessage->Person->Ministry->find('list', array('order' => array('name' => 'ASC')));

		if($serviceId):
			$tos = $this->PersonMessage->Person->find('all', array('conditions' => array('Person.ministry_id' => $serviceId))); //debug($tos);
			$messagesTos[$personId] = $personId; //debug($messagesTos);
			$messagesTos += Set::combine($tos, '{n}.Person.id', '{n}.Person.id'); //debug($messagesTos);
		endif;	

	elseif($chargeId == '62b07526-b78c-430d-abad-4ac485ff8141'): // Sectorialista

		$ministriesList = $this->Person->find('all', array('conditions' => array('Person.id' => $personId)));
		$ministryList = Hash::combine($ministriesList[0]['ChildPerson'] , '{n}.id', '{n}.id'); //debug($ministriesList);
		$ministryListIds = Hash::combine($ministriesList[0]['ChildPerson'] , '{n}.ministry_id', '{n}.ministry_id'); //debug($ministryListIds);

		if($this->Session->read('Auth.User.group_id') == 1): // Administrador
			$ministryListIds['62a9db2b-7e54-4402-94cc-4ac485ff8141'] = '62a9db2b-7e54-4402-94cc-4ac485ff8141';
		endif;

		$ministryListName = ($ministryListIds) ? $this->PersonMessage->Person->Ministry->find('list', array('order' => array('name' => 'ASC'), 'conditions' => array('id IN' => $ministryListIds))) : $this->PersonMessage->Person->Ministry->find('list', array('conditions' => array('parent_id IS NOT NULL'), 'order' => array('name' => 'ASC')));

		if($serviceId):
			$tos = $this->PersonMessage->Person->find('all', array('conditions' => array('Person.ministry_id' => $serviceId))); //debug($tos);
			$messagesTos[$personId] = $personId; //debug($messagesTos);
			$messagesTos += Set::combine($tos, '{n}.Person.id', '{n}.Person.id'); //debug($messagesTos);
		endif;	

	else:
		$personParentId = $this->Session->read('Auth.User.Person.parent_id');
		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');

		$serviceId = (is_null($serviceId)) ? $ministryId : $serviceId;

		$ministryListName = $this->PersonMessage->Person->Ministry->find('list', array('conditions' => array('id' => $ministryId)));
		$tos = $this->PersonMessage->Person->find('all', array('conditions' => array('Person.id <>' => $personId, 'OR' => array('Person.id' => $personParentId, 'Person.ministry_id' => $serviceId)))); //debug($tos);
		$discardId = '62a9f96e-f970-48c8-8957-4ac485ff8141'; // Registro Asignación Técnica
		$messagesTos = Set::combine($tos, '{n}.Person.id', '{n}.Person.id'); //debug($messagesTos);
	endif; 
	
	$to = Set::combine($tos, '{n}.Person.email', array('{0} {1} - {2}', '{n}.Person.name', '{n}.Person.lastname', '{n}.Charge.name')); //debug($to);

	if($serviceId == '62a9e48c-9054-449b-bcf9-4ac485ff8141'): // Subsecretaria de la Mujer
		$personPlus = $this->PersonMessage->Person->User->find('all', array('conditions' => array('group_id' => 7), 'recursive' => 2)); //debug($personPlus);
		
		foreach($personPlus as $personOne):
			$to[$personOne['Person']['email']] = $personOne['Person']['name'].' '.$personOne['Person']['lastname'].' - '.$personOne['Person']['Charge']['name'];
		endforeach; //debug($to);
	endif;

	if($chargeId == '61829092-a0ac-4528-bd7e-391085ff8141'): // Encargado/a PMG
		$messageTypes = [
			'Ficha Asistencia Técnica' => [
				'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso',
				'64874235-80c8-429b-9219-69443438719f' => 'Aprobado - Sector'
			]
		];
	elseif($chargeId == '6182907e-2c90-4bc6-be2a-391085ff8141'): // Encargado/a Planificación
		$messageTypes = [
			'Ficha Asistencia Técnica' => [
				'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso'
			]
		];
	elseif($chargeId == '61f7d95b-19d0-42b3-b2e4-1cc485ff8141'): // Jefe/a de Servicio
		$messageTypes = [
			'Ficha Asistencia Técnica' => [
				'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso'
			]
		];
	elseif($chargeId == '62b07526-b78c-430d-abad-4ac485ff8141'): // Sectorialista
		$messageTypes = $this->PersonMessage->MessageType->find('list', array('conditions' => array('id' => array('61ae1bdd-f134-493c-9640-321085ff8141', '0833e8fa-4ee6-11ed-9a30-005056966c5d', '62a9f96e-f970-48c8-8957-4ac485ff8141'))));
		$messageTypes = [
			'Ficha Asistencia Técnica' => [
				'62a9f96e-f970-48c8-8957-4ac485ff8141' => 'Crear',
				'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso',
				'64242b12-5fd4-4197-affd-600c3438719f' => 'Aprobado - Sectoriaslista'
			],
			'Retroalimentación' => [
				'6512ebaa-99c4-4db4-8661-59c43438719f' => 'Enviar'
			]
		];
	elseif($groupId === '7'): // Subsecretaria
		$messageTypes = [
			'Ficha Asistencia Técnica' => [
				'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso'
			]
		];
	else:
		$messageTypes = [
			'Ficha Asistencia Técnica' => [
				'62a9f96e-f970-48c8-8957-4ac485ff8141' => 'Crear',
				'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso',
				'64242b12-5fd4-4197-affd-600c3438719f' => 'Aprobado - Sectoriaslista'
			]
		];
	endif;
	
	$technicalAssistance = $this->PersonMessage->find('first', array('conditions' => array('PersonMessage.ministry_id' => $serviceId, 'PersonMessage.technical_assistance_id <>' => NULL, 'phase' => 2), 'order' => array('PersonMessage.created' => 'DESC'))); //debug($technicalAssistance);
	$attachments = $this->PersonMessage->Attachment->find('list');
	$messages = ($messagesTos) ? $this->PersonMessage->find('all', array('conditions' => array('message_type_id <>' =>  array('6234c68c-ea00-470f-8ce8-4f5885ff8141', '62ab9962-0944-4cb6-9b26-4ac485ff8141'), 'PersonMessage.period_id' => $periodId, 'PersonMessage.ministry_id' => $serviceId, 'phase' => 2), 'order' => array('PersonMessage.created' => 'ASC'))) : null; //debug($messages);

	$this->set(compact('messageTypes', 'attachments', 'messages', 'to', 'periodId', 'ministryListName', 'serviceId', 'test', 'technicalAssistance', 'period'));
}

/**
 * add_evaluation method
 *
 * @return void
 */
public function add_evaluation($serviceId = null) {
        
	App::import('Controller', 'Attachments');
	$attachController = new AttachmentsController;
	
	$this->loadModel('Person');
	$this->loadModel('Period');
        
	if ($this->request->is('post')) { //debug($this->request->data); exit;
										
		$addressees = $this->request->data['PersonMessage']['to'];
		$send = true;  
		$this->request->data['PersonMessage']['to'] = implode(';', $addressees);

		if($this->request->data['PersonMessage']['message_type_id'] == '62a9f96e-f970-48c8-8957-4ac485ff8141'): //debug($this->request->data);
			if($this->request->data['TechnicalAssistance']['meet_date'] <> ''): //debug('Si'); exit;
				if($this->PersonMessage->TechnicalAssistance->save($this->request->data['TechnicalAssistance'])):
					$this->request->data['PersonMessage']['technical_assistance_id'] = $this->PersonMessage->TechnicalAssistance->getInsertID();
				endif;
			else:
				//debug('No'); exit;
			endif;
		endif;
		
		if($this->PersonMessage->save($this->request->data['PersonMessage'])){

			$serviceId = $this->request->data['PersonMessage']['ministry_id'];
			$insertedId = $this->PersonMessage->getLastInsertId();
			$attachIds = null;

			if($this->request->data['Attachment']['data'][0]['name'] <> ''):
				foreach($this->request->data['Attachment']['data'] as $attachemnts):
					if($attachemnts['name']):
						$attachemnts['attachment_type_id'] = '619b9627-3828-49b1-905d-070085ff8141'; //Tipo Informativo
						$attachId = $attachController->attach_file($attachemnts, $insertedId);
						$attachIds[$attachId] = $attachId;            
					endif; 
				endforeach;
			endif;	

			foreach($addressees as $addressee):
				$subject = $this->request->data['PersonMessage']['message_type_id'];
				$to = $addressee;
				$message = $this->request->data['PersonMessage']['message'];

				$statusQuery = $attachController->send_email($to, $subject, $message, $attachIds, $serviceId);
			endforeach;
		}else{
			$send = false;
		} //exit;
		
		if($send){
			$this->Session->setFlash(__('Mensaje enviado correctamente.'), 'flash/success');
		}else{
			$this->Session->setFlash(__('El mensaje no pudo ser enviado. Por favor, inténtelo nuevamente.'), 'flash/error');
		}     
		
		$this->redirect(array('action' => 'add_evaluation', $serviceId));
	}
	
	$discardId = ''; 
	$tos = $messagesTos = null;
	$personId = $this->Session->read('Auth.User.person_id'); //debug($personId);
	$period = $this->Session->read('Auth.User.period');
	$periodId = $this->Period->field('id', array('name' => $period));
	$chargeId = $this->Session->read('Auth.User.Person.charge_id');
	$groupId = $this->Session->read('Auth.User.group_id');
	
	if($groupId === '1'): // Administrador

		$ministryListIds['62a9db2b-7e54-4402-94cc-4ac485ff8141'] = '62a9db2b-7e54-4402-94cc-4ac485ff8141';

		$ministryListName = ($ministryListIds) ? $this->PersonMessage->Person->Ministry->find('list', array('order' => array('name' => 'ASC'), 'conditions' => array('id IN' => $ministryListIds))) : $this->PersonMessage->Person->Ministry->find('list', array('conditions' => array('parent_id IS NOT NULL'), 'order' => array('name' => 'ASC')));

		if($serviceId):
			$tos = $this->PersonMessage->Person->find('all', array('conditions' => array('Person.ministry_id' => $serviceId))); //debug($tos);
			$messagesTos[$personId] = $personId; //debug($messagesTos);
			$messagesTos += Set::combine($tos, '{n}.Person.id', '{n}.Person.id'); //debug($messagesTos);
		endif;	

	elseif($groupId === '7'): // Subsecretaria
		
		$ministryListIds['62a9e48c-9054-449b-bcf9-4ac485ff8141'] = '62a9e48c-9054-449b-bcf9-4ac485ff8141';

		$ministryListName = ($ministryListIds) ? $this->PersonMessage->Person->Ministry->find('list', array('order' => array('name' => 'ASC'), 'conditions' => array('id IN' => $ministryListIds))) : $this->PersonMessage->Person->Ministry->find('list', array('conditions' => array('parent_id IS NOT NULL'), 'order' => array('name' => 'ASC')));

		if($serviceId):
			$tos = $this->PersonMessage->Person->find('all', array('conditions' => array('Person.ministry_id' => $serviceId))); //debug($tos);
			$messagesTos[$personId] = $personId; //debug($messagesTos);
			$messagesTos += Set::combine($tos, '{n}.Person.id', '{n}.Person.id'); //debug($messagesTos);
		endif;

	elseif($chargeId == '62b07526-b78c-430d-abad-4ac485ff8141'): // Sectorialista

		$ministriesList = $this->Person->find('all', array('conditions' => array('Person.id' => $personId)));
		$ministryList = Hash::combine($ministriesList[0]['ChildPerson'] , '{n}.id', '{n}.id'); //debug($ministriesList);
		$ministryListIds = Hash::combine($ministriesList[0]['ChildPerson'] , '{n}.ministry_id', '{n}.ministry_id'); //debug($ministryListIds);

		if($this->Session->read('Auth.User.group_id') == 1): // Administrador
			$ministryListIds['62a9db2b-7e54-4402-94cc-4ac485ff8141'] = '62a9db2b-7e54-4402-94cc-4ac485ff8141';
		endif;

		$ministryListName = ($ministryListIds) ? $this->PersonMessage->Person->Ministry->find('list', array('order' => array('name' => 'ASC'), 'conditions' => array('id IN' => $ministryListIds))) : $this->PersonMessage->Person->Ministry->find('list', array('conditions' => array('parent_id IS NOT NULL'), 'order' => array('name' => 'ASC')));

		if($serviceId):
			$tos = $this->PersonMessage->Person->find('all', array('conditions' => array('Person.ministry_id' => $serviceId))); //debug($tos);
			$messagesTos[$personId] = $personId; //debug($messagesTos);
			$messagesTos += Set::combine($tos, '{n}.Person.id', '{n}.Person.id'); //debug($messagesTos);
		endif;	

	else:
		$personParentId = $this->Session->read('Auth.User.Person.parent_id');
		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');

		$serviceId = (is_null($serviceId)) ? $ministryId : $serviceId;

		$ministryListName = $this->PersonMessage->Person->Ministry->find('list', array('conditions' => array('id' => $ministryId)));
		$tos = $this->PersonMessage->Person->find('all', array('conditions' => array('Person.id <>' => $personId, 'OR' => array('Person.id' => $personParentId, 'Person.ministry_id' => $serviceId)))); //debug($tos);
		$discardId = '62a9f96e-f970-48c8-8957-4ac485ff8141'; // Registro Asignación Técnica
		$messagesTos = Set::combine($tos, '{n}.Person.id', '{n}.Person.id'); //debug($messagesTos);
	endif; 
	
	$to = Set::combine($tos, '{n}.Person.email', array('{0} {1} - {2}', '{n}.Person.name', '{n}.Person.lastname', '{n}.Charge.name')); //debug($to);

	if($serviceId == '62a9e48c-9054-449b-bcf9-4ac485ff8141'): // Subsecretaria de la Mujer
		$personPlus = $this->PersonMessage->Person->User->find('all', array('conditions' => array('group_id' => 7), 'recursive' => 2)); //debug($personPlus);
		
		foreach($personPlus as $personOne):
			$to[$personOne['Person']['email']] = $personOne['Person']['name'].' '.$personOne['Person']['lastname'].' - '.$personOne['Person']['Charge']['name'];
		endforeach; //debug($to);
	endif;

	if($chargeId == '61829092-a0ac-4528-bd7e-391085ff8141'): // Encargado/a PMG
		$messageTypes = [
			'Ficha Asistencia Técnica' => [
				'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso',
				'64874235-80c8-429b-9219-69443438719f' => 'Aprobado - Sector'
			]
		];
	elseif($chargeId == '6182907e-2c90-4bc6-be2a-391085ff8141'): // Encargado/a Planificación
		$messageTypes = [
			'Ficha Asistencia Técnica' => [
				'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso'
			]
		];
	elseif($chargeId == '61f7d95b-19d0-42b3-b2e4-1cc485ff8141'): // Jefe/a de Servicio
		$messageTypes = [
			'Ficha Asistencia Técnica' => [
				'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso'
			]
		];
	elseif($chargeId == '62b07526-b78c-430d-abad-4ac485ff8141'): // Sectorialista
		$messageTypes = $this->PersonMessage->MessageType->find('list', array('conditions' => array('id' => array('61ae1bdd-f134-493c-9640-321085ff8141', '0833e8fa-4ee6-11ed-9a30-005056966c5d', '62a9f96e-f970-48c8-8957-4ac485ff8141'))));
		$messageTypes = [
			'Ficha Asistencia Técnica' => [
				'62a9f96e-f970-48c8-8957-4ac485ff8141' => 'Crear',
				'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso',
				'64242b12-5fd4-4197-affd-600c3438719f' => 'Aprobado - Sectoriaslista'
			]
		];
	elseif($groupId === '7'): // Subsecretaria
		$messageTypes = [
			'Ficha Asistencia Técnica' => [
				'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso'
			]
		];
	else:
		$messageTypes = [
			'Ficha Asistencia Técnica' => [
				'62a9f96e-f970-48c8-8957-4ac485ff8141' => 'Crear',
				'64242b08-d6c0-4272-94e6-600c3438719f' => 'en Proceso',
				'64242b12-5fd4-4197-affd-600c3438719f' => 'Aprobado - Sectoriaslista'
			]
		];
	endif;
	
	$technicalAssistance = $this->PersonMessage->find('first', array('conditions' => array('PersonMessage.ministry_id' => $serviceId, 'PersonMessage.technical_assistance_id <>' => NULL, 'phase' => 3), 'order' => array('PersonMessage.created' => 'DESC'))); //debug($technicalAssistance);
	$attachments = $this->PersonMessage->Attachment->find('list');
	$messages = ($messagesTos) ? $this->PersonMessage->find('all', array('conditions' => array('message_type_id <>' =>  array('6234c68c-ea00-470f-8ce8-4f5885ff8141', '62ab9962-0944-4cb6-9b26-4ac485ff8141'), 'PersonMessage.period_id' => $periodId, 'PersonMessage.ministry_id' => $serviceId, 'phase' => 3), 'order' => array('PersonMessage.created' => 'ASC'))) : null; //debug($messages);

	$this->set(compact('messageTypes', 'attachments', 'messages', 'to', 'periodId', 'ministryListName', 'serviceId', 'test', 'technicalAssistance'));
}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($id = null) {
        $this->PersonMessage->id = $id;
		if (!$this->PersonMessage->exists($id)) {
			throw new NotFoundException(__('Invalid person message'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
			if ($this->PersonMessage->save($this->request->data)) {
				$this->Session->setFlash(__('The person message has been saved'), 'flash/success');
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('The person message could not be saved. Please, try again.'), 'flash/error');
			}
		} else {
			$options = array('conditions' => array('PersonMessage.' . $this->PersonMessage->primaryKey => $id));
			$this->request->data = $this->PersonMessage->find('first', $options);
		}
		$periods = $this->PersonMessage->Period->find('list');
		$people = $this->PersonMessage->Person->find('list');
		$messageTypes = $this->PersonMessage->MessageType->find('list');
		$attachments = $this->PersonMessage->Attachment->find('list');
		$this->set(compact('periods', 'people', 'messageTypes', 'attachments'));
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
		$this->PersonMessage->id = $id;
		if (!$this->PersonMessage->exists()) {
			throw new NotFoundException(__('Invalid person message'));
		}
		if ($this->PersonMessage->delete()) {
			$this->Session->setFlash(__('Person message deleted'), 'flash/success');
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__('Person message was not deleted'), 'flash/error');
		$this->redirect(array('action' => 'index'));
	}
    
/**
 * records method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function records($op = null) {

		$this->loadModel('AttachmentType');
		$this->loadModel('Period');

		$period = $this->Session->read('Auth.User.period');
		$periodId = $this->Period->field('id', array('name' => $period));

		if($op):
			$messagetypeId = '6234c68c-ea00-470f-8ce8-4f5885ff8141'; // Correo
			$messages = $this->PersonMessage->find('all', array('conditions' => array('PersonMessage.period_id' => $periodId, 'message_type_id' =>  $messagetypeId), 'order' => array('PersonMessage.created' => 'DESC')));
		else:
			$messagetypeId = '62ab9962-0944-4cb6-9b26-4ac485ff8141'; // Difusión
			$messages = $this->PersonMessage->find('all', array('conditions' => array('PersonMessage.period_id' => $periodId, 'message_type_id' =>  $messagetypeId), 'order' => array('PersonMessage.created' => 'DESC')));
		endif; //debug($messages);
                                               
		$this->set(compact('messages'));
		
	}

/**
 * pdf method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function pdf($id = null, $period = null) {

		$this->layout = false;

		$ministryId = $this->PersonMessage->field('ministry_id', array('id' => $id));
		$technicalAssistancesId = $this->PersonMessage->field('technical_assistance_id', array('id' => $id));
		$service = $this->PersonMessage->Person->Ministry->find('first', array('conditions' => array('Ministry.id' => $ministryId)));
		$person = $this->PersonMessage->Person->find('first', array('conditions' => array('Person.ministry_id' => $ministryId, 'Person.charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'))); // PMG
		
		$meetDate = $this->PersonMessage->find('first', array('conditions' => array('PersonMessage.id' => $id))); //debug($meetDate) ;
		$monthInt = (int) (date("m",strtotime($meetDate['TechnicalAssistance']['meet_date']))); //debug($monthInt);
		$monthText = date("m",strtotime($meetDate['TechnicalAssistance']['meet_date'])); //debug($monthText); exit;
		$created = $meetDate['TechnicalAssistance']['created']; //debug($meetDate['TechnicalAssistance']); exit;

		$different = $this->count_days($meetDate['TechnicalAssistance']['created']); //debug($different); exit;
		//print_r($different); exit;

		$messageApprovedSector = $this->PersonMessage->find('first', array('conditions' => array('PersonMessage.ministry_id' => $ministryId, 'message_type_id' => '64874235-80c8-429b-9219-69443438719f', 'PersonMessage.created LIKE' => '%-'.$monthText.'-%', 'PersonMessage.created LIKE' => '%'.$period.'-%'), 'order' => array('PersonMessage.created' => 'DESC'))); //debug($messageApprovedSector); exit;
		#if(($different >= 5) AND empty($messageApprovedSector)):
	    if($different >= 5):
			$messageApprovedSectoralist = true;
			$messageApprovedSector = $this->count_days($meetDate['TechnicalAssistance']['created'], true);
			//print_r($messageApprovedSectoralist); exit;
		else:
			$messageApprovedSectoralist = $this->PersonMessage->find('first', array('conditions' => array('PersonMessage.ministry_id' => $ministryId, 'message_type_id' => '64242b12-5fd4-4197-affd-600c3438719f', 'PersonMessage.created LIKE' => '%-'.$monthText.'-%', 'PersonMessage.created LIKE' => '%'.$period.'-%'), 'order' => array('PersonMessage.created' => 'DESC'))); //debug($messageApproved); exit;
			$messageApprovedSector = $this->PersonMessage->find('first', array('conditions' => array('PersonMessage.ministry_id' => $ministryId, 'message_type_id' => '64874235-80c8-429b-9219-69443438719f', 'PersonMessage.created >' => $created), 'order' => array('PersonMessage.created' => 'ASC'))); //debug($messageApprovedSector); exit;
		endif; 
		
		//debug($messageApprovedSectoralist); //exit;
		//debug($messageApprovedSector); exit;

		$message = $this->PersonMessage->find('first', array('conditions' => array('PersonMessage.message_type_id' => '62a9f96e-f970-48c8-8957-4ac485ff8141', 'TechnicalAssistance.meet_date LIKE' => '%-'.$monthText.'-%', 'PersonMessage.ministry_id' => $ministryId, 'PersonMessage.created LIKE' => '%'.$period.'-%', 'TechnicalAssistance.id' => $technicalAssistancesId), 'order' => array('meet_date' => 'DESC'))); //debug($message['TechnicalAssistance']['technical_assistance']); exit;
		//debug($message);exit;

		$this->set(compact('person', 'service', 'messageApprovedSectoralist', 'messageApprovedSector', 'message'));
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
		parent::beforeFilter();
			
			// For CakePHP 2.1 and up
			$this->Auth->allow('pdf');
	}

/**
 * count_days method
 *
 * @throws NotFoundException
 * @throws MethodNotAllowedException
 * @param string $id
 * @return void
 */
    
	public function count_days($meetDate = null, $op = null) {

		$start = strtotime($meetDate);
		$end = strtotime(date('Y-m-d'));

		$count = -1;

		while(date('Y-m-d', $start) < date('Y-m-d', $end)){ //debug(date('N', $start));

			$count += date('N', $start) < 6 ? 1 : 0;

			if(($op) AND ($count == 5)):
				$count = date($start);
				break;
			endif;

			$start = strtotime("+1 day", $start);
		}

		return $count;
	}

/**
 * periods_technical_assistance method
 *
 * @throws NotFoundException
 * @throws MethodNotAllowedException
 * @param string $id
 * @return void
 */
    
	public function periods_technical_assistance($perido = null, $serviceId = null) {

		if($perido == '1'):
			$message = $this->PersonMessage->find('first', array('conditions' => array('PersonMessage.ministry_id' => $serviceId, 'PersonMessage.message_type_id' => '62a9f96e-f970-48c8-8957-4ac485ff8141', 'AND' => array('OR' => array(array('TechnicalAssistance.meet_date LIKE' => '%-01-%'), array('TechnicalAssistance.meet_date LIKE' => '%-02-%'), array('TechnicalAssistance.meet_date LIKE' => '%-03-%')))), 'order' => array('meet_date' => 'DESC'))); //debug($message); exit;
		elseif($perido == '2'):
			$message = $this->PersonMessage->find('first', array('conditions' => array('PersonMessage.ministry_id' => $serviceId, 'PersonMessage.message_type_id' => '62a9f96e-f970-48c8-8957-4ac485ff8141', 'AND' => array('OR' => array(array('TechnicalAssistance.meet_date LIKE' => '%-04-%'), array('TechnicalAssistance.meet_date LIKE' => '%-05-%'), array('TechnicalAssistance.meet_date LIKE' => '%-06-%')))), 'order' => array('meet_date' => 'DESC'))); //debug($message); exit;
		elseif($perido == '3'):
			$message = $this->PersonMessage->find('first', array('conditions' => array('PersonMessage.ministry_id' => $serviceId, 'PersonMessage.message_type_id' => '62a9f96e-f970-48c8-8957-4ac485ff8141', 'AND' => array('OR' => array(array('TechnicalAssistance.meet_date LIKE' => '%-07-%'), array('TechnicalAssistance.meet_date LIKE' => '%-08-%'), array('TechnicalAssistance.meet_date LIKE' => '%-09-%')))), 'order' => array('meet_date' => 'DESC'))); //debug($message); exit;
		elseif($perido == '4'):
			$message = $this->PersonMessage->find('first', array('conditions' => array('PersonMessage.ministry_id' => $serviceId, 'PersonMessage.message_type_id' => '62a9f96e-f970-48c8-8957-4ac485ff8141', 'AND' => array('OR' => array(array('TechnicalAssistance.meet_date LIKE' => '%-10-%'), array('TechnicalAssistance.meet_date LIKE' => '%-11-%'), array('TechnicalAssistance.meet_date LIKE' => '%-12-%')))), 'order' => array('meet_date' => 'DESC'))); //debug($message); exit;
		endif;

		$approved = false;

		if(!empty($message['PersonMessage']['id'])):
			$meetDate = $this->PersonMessage->find('first', array('conditions' => array('PersonMessage.id' => $message['PersonMessage']['id']))); //debug($meetDate);
			$monthText = date("m",strtotime($meetDate['TechnicalAssistance']['meet_date'])); //debug($monthText); exit;
			$different = $this->count_days($meetDate['TechnicalAssistance']['meet_date']);

			if($different >= 5):
				$approved = true;
			endif;

			$messageApprovedSectoralist = $this->PersonMessage->find('first', array('conditions' => array('PersonMessage.ministry_id' => $serviceId, 'message_type_id' => '64242b12-5fd4-4197-affd-600c3438719f', 'PersonMessage.created LIKE' => '%-'.$monthText.'-%'), 'order' => array('PersonMessage.created' => 'DESC'))); //debug($messageApproved); exit;
			$messageApprovedSector = $this->PersonMessage->find('first', array('conditions' => array('PersonMessage.ministry_id' => $serviceId, 'message_type_id' => '64874235-80c8-429b-9219-69443438719f', 'PersonMessage.created LIKE' => '%-'.$monthText.'-%'), 'order' => array('PersonMessage.created' => 'DESC'))); //debug($messageApproved); exit;

			if(!empty($messageApprovedSectoralist) OR !empty($messageApprovedSector)):
				$approved = true;
			endif;

		endif;

		return array(@$message['PersonMessage']['id'], $approved);
	}

}
