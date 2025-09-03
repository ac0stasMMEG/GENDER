<?php
App::uses('AppController', 'Controller');
App::uses('CakeEmail', 'Network/Email');
/**
 * Attachments Controller
 *
 * @property Attachment $Attachment
 * @property PaginatorComponent $Paginator
 */
class AttachmentsController extends AppController
{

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
    public function index()
    {
        $this->Attachment->recursive = 0;
        $this->set('attachments', $this->paginate());
    }

    /**
     * view method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function view($id = null)
    {
        if (!$this->Attachment->exists($id)) {
            throw new NotFoundException(__('Invalid attachment'));
        }
        $options = array('conditions' => array('Attachment.' . $this->Attachment->primaryKey => $id));
        $this->set('attachment', $this->Attachment->find('first', $options));
    }

    /**
     * add method
     *
     * @return void
     */
    public function add()
    {
        if ($this->request->is('post')) {
            $this->Attachment->create();
            if ($this->Attachment->save($this->request->data)) {
                $this->Session->setFlash(__('The attachment has been saved'), 'flash/success');
                $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__('The attachment could not be saved. Please, try again.'), 'flash/error');
            }
        }
        $attachmentTypes = $this->Attachment->AttachmentType->find('list');
        $this->set(compact('attachmentTypes'));
    }

    /**
     * communique method
     *
     * @return void
     */
    public function communique()
    {

        if ($this->request->is('post')) { //debug($this->request->data); exit;

            $addressees = $this->get_emails($this->request->data['Attachment']['recipients']);
            //debug($addressees);exit;
            $subjectId = $this->request->data['Attachment']['attachment_type_id'];
            $messageTypeId = '6234c68c-ea00-470f-8ce8-4f5885ff8141'; /* Correo */
            $message = $this->request->data['Attachment']['description'];

            $insertedId = $this->records($messageTypeId, $addressees, $message);
            $attachId = null;
            $attachIds = null;

            if ($this->request->data['Attachment']['data'][0]['name'] <> ''):
                foreach ($this->request->data['Attachment']['data'] as $attachments):
                    if ($attachments['name']):
                        $attachments['attachment_type_id'] = $subjectId;
                        $attachId = $this->attach_file($attachments, $insertedId);
                        $attachIds[$attachId] = $attachId;
                    endif;
                endforeach;
            endif;

            foreach ($addressees as $addressee):
                $to = $addressee;
                $message = $this->request->data['PersonMessage']['message'];

                $statusQuery = $this->send_email($to, $subjectId, $message, $attachIds);
            endforeach;

            if ($statusQuery) {
                $this->Session->setFlash(__('El comunicado ha sido enviado correctamente.'), 'flash/success');
                $this->redirect(array('action' => 'communique'));
            } else {
                $this->Session->setFlash(__('El comunicado no pudo ser enviado. Por favor, inténtelo nuevamente.'), 'flash/error');
            }
        }
        $attachmentTypes = $this->Attachment->AttachmentType->find('list', array('conditions' => array('id' => array('619b961c-fd34-461f-b515-070085ff8141', '619b9627-3828-49b1-905d-070085ff8141', '6261bd64-b64c-44a0-9c74-59cc85ff8141'))));
        $this->set(compact('attachmentTypes'));
    }

    /**
     * broadcasting method
     *
     * @return void
     */
    public function broadcasting()
    {

        if ($this->request->is('post')) { //debug($this->request->data); exit;

            $addressees = $this->get_emails($this->request->data['Attachment']['recipients']);
            $subjectId = $this->request->data['Attachment']['data']['attachment_type_id'];
            $messageTypeId = '62ab9962-0944-4cb6-9b26-4ac485ff8141'; /* Difusión */
            $message = $this->request->data['Attachment']['description'];

            $insertedId = $this->records($messageTypeId, $addressees, $message);
            $attachId = null;

            if ($this->request->data['Attachment']['data']['name']) {
                $attachId = $this->attach_file($this->request->data['Attachment']['data'], $insertedId);
                $attachs[$attachId] = $attachId;
            }//exit;  

            $statusQuery = $this->send_email($addressees, $subjectId, $message, $attachs);

            if ($statusQuery) {
                $this->Session->setFlash(__('La difusión ha sido enviado correctamente.'), 'flash/success');
                $this->redirect(array('action' => 'communique'));
            } else {
                $this->Session->setFlash(__('La difusión no pudo ser enviado. Por favor, inténtelo nuevamente.'), 'flash/error');
            }
        }
        $attachmentTypes = $this->Attachment->AttachmentType->find('list', array('conditions' => array('id' => array('62ab84e5-e97c-4ca7-8d1c-4ac485ff8141', '62ab84f9-aab0-4277-b2f7-4ac485ff8141', '62ab8500-fc68-4055-9f9f-4ac485ff8141', '62ab8508-032c-4be6-873d-4ac485ff8141'))));
        $this->set(compact('attachmentTypes'));
    }

    /**
     * edit method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function edit($id = null)
    {
        $this->Attachment->id = $id;
        if (!$this->Attachment->exists($id)) {
            throw new NotFoundException(__('Invalid attachment'));
        }
        if ($this->request->is('post') || $this->request->is('put')) {
            if ($this->Attachment->save($this->request->data)) {
                $this->Session->setFlash(__('The attachment has been saved'), 'flash/success');
                $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__('The attachment could not be saved. Please, try again.'), 'flash/error');
            }
        } else {
            $options = array('conditions' => array('Attachment.' . $this->Attachment->primaryKey => $id));
            $this->request->data = $this->Attachment->find('first', $options);
        }
        $attachmentTypes = $this->Attachment->AttachmentType->find('list');
        $this->set(compact('attachmentTypes'));
    }

    /**
     * delete method
     *
     * @throws NotFoundException
     * @throws MethodNotAllowedException
     * @param string $id
     * @return void
     */
    public function delete($id = null)
    { //debug($this->request->data); exit;

        $this->Attachment->id = $id;
        if ($this->Attachment->saveField('view', 0)):
            $this->Session->setFlash(__('El archivo ha sido eliminado correctamente.'), 'flash/success');
        else:
            $this->Session->setFlash(__('El archivo no puso ser eliminado. Por favor, inténtelo nuevamente.'), 'flash/error');
        endif;

        $this->redirect($this->referer());

    }


    /**
     * send_email method
     *
     * @return void
     */
    /*public function send_email($addressees = null, $subjectId = null, $message = null, $attach = null, $serviceId = null, $assistance = false)

    {
        //debug(compact('addressees','subjectId','message','attach'));exit;
        $this->loadModel('Ministry');
        $this->loadModel('PersonMessage');

        $statusEmail = null;
        $subject = $this->Attachment->AttachmentType->field('name', array('id' => $subjectId));
        $subject = (!$subject) ? $this->Attachment->PersonMessage->MessageType->field('name', array('id' => $subjectId)) : $subject;
        $serviceName = $this->Ministry->field('name', array('id' => $serviceId));

        $subject = ($serviceId) ? $serviceName . ': ' . $subject : $subject;

        if (!empty($attach)):
            $count = 1;
            foreach ($attach as $num => $attachId):
                $name = $this->Attachment->field('name', array('id' => $attachId));
                $url = Router::url('/', true) . 'files/' . $attachId . '/' . $name;
                $message .= "<br><br> Presione <a href='" . $url . "'>aqu�</a> para acceder al adjunto (" . $name . ").";
            endforeach;
        endif;

        if ($assistance):
            $technicalAssistance = $this->PersonMessage->find('first', array('conditions' => array('PersonMessage.ministry_id' => $serviceId, 'PersonMessage.technical_assistance_id <>' => NULL), 'order' => array('PersonMessage.created' => 'DESC'))); //debug($technicalAssistance);
            $urlAssistance = Router::url('/', true) . 'person_messages/pdf/' . $technicalAssistance['PersonMessage']['id'] . '.pdf';
            $message .= "<br> Ver <a href='" . $urlAssistance . "'>Ficha de Asistencia T�cnica.</a>";
        endif;

        $Email = new CakeEmail();

        if (is_array($addressees)):
            foreach ($addressees as $to) {
                $Email->addTo($to);
            }
        else:
            $Email->addTo($addressees);
        endif;

        $Email->config('smtp')
            ->emailFormat('html')
            ->template('default')
            //->to($addressees)
            ->subject($subject);
        if ($Email->send($message)) {
            $statusEmail = true;
        } else { //debug('no enviado');
            $statusEmail = false;
        }

        return $statusEmail;
    }*/
    public function send_email($addressees = null, $subjectId = null, $message = null, $attach = null, $serviceId = null, $assistance = false) {
        $this->loadModel('Ministry');
        $this->loadModel('PersonMessage');
    
        // Construcción del asunto
        $subject = $this->Attachment->AttachmentType->field('name', ['id' => $subjectId]);
        if (!$subject) {
            $subject = $this->Attachment->PersonMessage->MessageType->field('name', ['id' => $subjectId]);
        }
        if ($serviceId) {
            $serviceName = $this->Ministry->field('name', ['id' => $serviceId]);
            $subject = $serviceName . ': ' . $subject;
        }
    
        // Agregar links de adjuntos al cuerpo del mensaje
        if (!empty($attach)) {
            foreach ($attach as $attachId) {
                $name = $this->Attachment->field('name', ['id' => $attachId]);
                $url  = Router::url('/', true) . "files/{$attachId}/{$name}";
                $message .= "<br><br>Presione <a href='{$url}'>aquí</a> para acceder al adjunto ({$name}).";
            }
        }
    
        // Agregar link de asistencia técnica si corresponde
        if ($assistance) {
            $tech = $this->PersonMessage->find('first', [
                'conditions' => [
                    'PersonMessage.ministry_id'             => $serviceId,
                    'PersonMessage.technical_assistance_id !=' => null
                ],
                'order' => ['PersonMessage.created' => 'DESC']
            ]);
            if ($tech) {
                $urlAss = Router::url('/', true) . 'person_messages/pdf/' . $tech['PersonMessage']['id'] . '.pdf';
                $message .= "<br>Ver <a href='{$urlAss}'>Ficha de Asistencia Técnica</a>.";
            }
        }
    
        // Configura el email una sola vez
        $Email = new CakeEmail();
        $Email->config('smtp')
              ->emailFormat('html')
              ->template('default')
              ->subject($subject);
    
        // Si es array, enviamos en BCC; si no, en TO
        if (is_array($addressees)) {
            $Email->addBcc($addressees);
        } else {
            $Email->addTo($addressees);
        }
    
        // Intento de envío con logging
        try {
            $result = $Email->send($message);
            $this->log('Mail masivo enviado – Resultado: ' . print_r($result, true), 'debug');
            $statusEmail = true;
        } catch (\Exception $e) {
            $this->log('Error mail masivo: ' . $e->getMessage(), 'error');
            $statusEmail = false;
        }
    
        return $statusEmail;
    }
    

    /**
     * attach_file method
     *
     * @return void
     */
    public function attach_file($data = null, $personMessageId = null)
    {

        ($personMessageId) ? $data['person_message_id'] = $personMessageId : null;

        //debug($data); exit;
        $this->Attachment->create();

        if ($this->Attachment->save($data)) {
            mkdir('../webroot/files/' . $this->Attachment->getInsertID(), 0777, true);
            if (move_uploaded_file($data['tmp_name'], '../webroot/files/' . $this->Attachment->getInsertID() . '/' . $data['name'])) {
            } else {
                rmdir($this->Attachment->getInsertID());
            }
        }

        return $this->Attachment->getInsertID();
    }

    /**
     * records method
     *
     * @return void
     */
    public function records($messageTypeId = null, $to = null, $message = null)
    {

        $this->loadModel('PersonMessage');
        $this->loadModel('Period');

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->Period->field('id', array('name' => $period));
        $personId = $this->Session->read('Auth.User.Person.id');
        $to = implode(',', $to);

        $this->request->data['PersonMessage']['period_id'] = $periodId;
        $this->request->data['PersonMessage']['person_id'] = $personId;
        $this->request->data['PersonMessage']['message_type_id'] = $messageTypeId;
        $this->request->data['PersonMessage']['to'] = $to;
        $this->request->data['PersonMessage']['message'] = $message;

        $this->PersonMessage->create();
        $this->PersonMessage->save($this->request->data);
        $insertedId = $this->PersonMessage->getLastInsertId();

        return $insertedId;

    }

    /**
     * get_emails method
     *
     * @return void
     */
    public function get_emails($addressees = null)
    {

        $this->loadModel('Person');
        $this->loadModel('Ministry');
        $this->loadModel('GlobalVariable');

        $emails = null;
        $splitAddresses = explode(",", $addressees); //debug($splitAddresses); exit;
        $urlReferer = Router::parse($this->referer('/', true));

        foreach ($splitAddresses as $name) {
            if ($name == 'Todos') {

                $dateEmail = $this->GlobalVariable->field('created', array('name' => 'email', 'created' => date('Y-m-d')));

                if ($dateEmail == date('Y-m-d')):
                    $this->Session->setFlash(__('El envio a TODOS, esta restringido a un envio por día.'), 'flash/error');
                    $this->redirect(array($urlReferer));
                else:
                    $this->GlobalVariable->create();
                    $this->GlobalVariable->save(array('name' => 'email'));
                endif;

                $emails = $this->Person->find('list', array('fields' => array('id', 'email')));
            } else {
                $ministries = $this->Ministry->find('first', array('conditions' => array('Ministry.name' => $name)));
                $charges = $this->Person->Charge->find('all', array('conditions' => array('Charge.name' => $name)));

                if (!empty($ministries)) {
                    foreach ($ministries['Person'] as $ministry) {
                        $emails[$ministry['id']] = $ministry['email'];
                    }
                } elseif (!empty($charges)) {
                    foreach ($charges[0]['Person'] as $charge) {
                        $emails[$charge['id']] = $charge['email'];
                    }
                } else {
                    $idPerson = $this->Person->field('id', array('email' => $name));
                    $emails[$idPerson] = $name;
                }
            }

        }//debug($emails); exit;

        return $emails;
    }

    /**
     * program_evaluation method
     *
     * @return void
     */
    public function program_evaluation($ministryId = null)
    {

        $this->loadModel('Period');
        $this->loadModel('DetailVariable');
        
        


        $dataAttach = null;
        $periodName = $this->Session->read('Auth.User.period');
        $period = $this->Period->find('first', array('conditions' => array('name' => $periodName)));

        if ($this->request->is('post') || $this->request->is('put')) { //debug($this->request->data); exit;

            foreach ($this->request->data['Attachment']['data'] as $attachemnts):
                if ($attachemnts['name']):
                    $attachemnts['ministry_id'] = $ministryId;
                    $attachemnts['period_id'] = $period['Period']['id'];
                    $this->attach_file($attachemnts);
                endif;
            endforeach;

            $this->Session->setFlash(__('La información ha sido guardada.'), 'flash/success');
            $this->redirect($this->referer());
        } else {
            $dataAttach = $this->Attachment->find('all', array('conditions' => array('attachment_type_id IN' => array('63bc6b4a-cb14-43bd-9c73-419c3438719f', '63c6b4e0-fc3c-474c-ba16-430c3438719f'), 'view' => 1, 'Attachment.period_id' => $period['Period']['id'], 'Attachment.ministry_id' => $ministryId))); //debug($dataAttach);
        }

        $attachmentTypes = $this->Attachment->AttachmentType->find('list', array('conditions' => array('id IN' => array('63bc6b4a-cb14-43bd-9c73-419c3438719f', '63c6b4e0-fc3c-474c-ba16-430c3438719f'))));
        $attachmentTypeCheckers = $this->Attachment->AttachmentType->find('list', array('conditions' => array('id' => array('63c6b4e0-fc3c-474c-ba16-430c3438719f'))));
        $maxUpload = $this->DetailVariable->field('name', array('id' => '63c6da31-eb50-4d31-802e-430c3438719f'));

        $this->set(compact('period', 'dataAttach', 'attachmentTypes', 'attachmentTypeCheckers', 'maxUpload'));

    }

    /**
     * program_evaluation_view method
     *
     * @return void
     */
    public function program_evaluation_view($ministryId = null)
    {

        $this->loadModel('Period');

        $periodName = $this->Session->read('Auth.User.period');
        $period = $this->Period->find('first', array('conditions' => array('name' => $periodName)));

        $data = $this->Attachment->find('all', array('conditions' => array('attachment_type_id IN' => array('63bc6b4a-cb14-43bd-9c73-419c3438719f', '63c6b4e0-fc3c-474c-ba16-430c3438719f'), 'view' => 1, 'Attachment.period_id' => $period['Period']['id'], 'Attachment.ministry_id' => $ministryId))); //debug($dataAttach);

        $this->set(compact('data', 'period'));
    }

    /**
     * status_program_evaluation_view method
     *
     * @return void
     */
    public function status_program_evaluation_view($ministryId = null, $periodId = null)
    {

        $data = $this->Attachment->find('first', array('conditions' => array('attachment_type_id IN' => array('63bc6b4a-cb14-43bd-9c73-419c3438719f', '63c6b4e0-fc3c-474c-ba16-430c3438719f'), 'view' => 1, 'Attachment.period_id' => $periodId, 'Attachment.ministry_id' => $ministryId)));

        if (!empty($data)):
            return '<span class="label label-success">Completada</span>';
        else:
            return '<span class="label label-danger">No iniciada</span>';
        endif;

    }

    /**
     * repository method
     *
     * @return void
     */
    public function repository($ministryId = null)
    {

        $this->loadModel('Period');
        $this->loadModel('DetailVariable');

        $dataAttach = null;
        $periodName = $this->Session->read('Auth.User.period');
        $period = $this->Period->find('first', array('conditions' => array('name' => $periodName)));

        if ($this->request->is('post') || $this->request->is('put')) { //debug($this->request->data); exit;

            foreach ($this->request->data['Attachment']['data'] as $attachemnts):
                if ($attachemnts['name']):
                    $attachemnts['ministry_id'] = $ministryId;
                    $attachemnts['period_id'] = $period['Period']['id'];
                    $this->attach_file($attachemnts);
                endif;
            endforeach;

            $this->Session->setFlash(__('La información ha sido guardada.'), 'flash/success');
            $this->redirect($this->referer());
        } else {
            $dataAttach = $this->Attachment->find('all', array('conditions' => array('attachment_type_id' => array('63c6de77-3a40-4466-95ec-430c3438719f'), 'view' => 1, 'Attachment.period_id' => $period['Period']['id'], 'Attachment.ministry_id' => $ministryId))); //debug($dataAttach);
        }

        $maxUpload = $this->DetailVariable->field('name', array('id' => '63c6da31-eb50-4d31-802e-430c3438719f'));

        $this->set(compact('period', 'dataAttach', 'maxUpload'));

    }

    /**
     * repository_view method
     *
     * @return void
     */
    public function repository_view($ministryId = null)
    {

        $this->loadModel('Period');

        $periodName = $this->Session->read('Auth.User.period');
        $period = $this->Period->find('first', array('conditions' => array('name' => $periodName)));

        $data = $this->Attachment->find('all', array('conditions' => array('attachment_type_id' => array('63c6de77-3a40-4466-95ec-430c3438719f'), 'view' => 1, 'Attachment.period_id' => $period['Period']['id'], 'Attachment.ministry_id' => $ministryId))); //debug($dataAttach);

        $this->set(compact('data', 'period'));
    }

    /**
     * beforeFilter method
     *
     * @throws NotFoundException
     * @throws MethodNotAllowedException
     * @param string $id
     * @return void
     */

    public function beforeFilter()
    {

        parent::beforeFilter();

        // For CakePHP 2.1 and up
        $this->Auth->allow('delete');
    }

}
