<?php
App::uses('AppController', 'Controller');
/**
 * People Controller
 *
 * @property Person $Person
 * @property PaginatorComponent $Paginator
 */
class PeopleController extends AppController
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
                $people = $this->Person->find('all');
                $this->set(compact('people'));
        }

        /**
         * index method
         *
         * @return void
         */
        public function home()
        {
                App::import('Controller', 'Users');
                $homesUsers = new UsersController;

                $this->loadModel('PeriodPhase');
                $this->loadModel('Approval');
                $this->loadModel('Progress');
                $this->loadModel('Feedback');
                $this->loadModel('Evaluation');
                $this->loadModel('Phase');
                $this->loadModel('DetailVariable');
                $this->loadModel('Attachment');

                if ($this->request->is('post')) {
                        $period = $this->request->data['Period']['year']['year'];
                } else {
                        $period = (!empty($this->Session->read('Auth.User.period'))) ? $this->Session->read('Auth.User.period') : $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1)); //debug($period);
                }

                $this->Session->write('Auth.User.period', $period);

                $maxPeriod = $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1));
                $groups = $this->Person->User->Group->find('list');
                $periodId = $this->PeriodPhase->Period->field('id', array('name' => $period));
                $personId = $this->Session->read('Auth.User.Person.id');
                $ministryId = $this->Session->read('Auth.User.Person.ministry_id');

                $workPrograms = $this->Person->AnswerWorkProgram->find('count', array('AnswerWorkProgram.period_id' => $periodId, 'AnswerWorkProgram.person_id' => $personId));
                $personMessages = $this->Person->PersonMessage->field('id', array('PersonMessage.period_id' => $periodId, 'message_type_id' =>  "6234c68c-ea00-470f-8ce8-4f5885ff8141"));
                $formulationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a7982-e180-4574-a1a8-4c2485ff8141")));
                $implementationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a79c5-e838-4cdf-9d51-4c2485ff8141")));
                $evaluationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a7a15-0e40-4d16-9773-4c2485ff8141"))); //debug($evaluationPhase);

                $favorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 1, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $notFavorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 0, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $pending = $this->Person->Ministry->find('count', array('conditions' => array('Ministry.parent_id IS NOT NULL', 'Ministry.actived' => 1)));

                $countMinistries = $this->Person->Ministry->find('count');
                $countUsers = $this->Person->User->find('count');
                $countPeriods = $this->Person->PersonMessage->Period->find('count');
                $countAuthorities = $this->Person->PersonMessage->Period->Authority->find('count');
                $countNews = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countBroadcasting = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id' => '62ab9962-0944-4cb6-9b26-4ac485ff8141')));
                $countApprovals = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id != ' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countWorkPrograms = $this->Person->AnswerWorkProgram->WorkProgram->find('count');
                $countProgresses = $this->Progress->find('count');
                $countFeedBacks = $this->Feedback->find('count');
                $countEvaluations = $this->Evaluation->find('count');
                $countLevels = $this->Approval->Level->find('count');
                $countGroups = $this->Person->User->Group->find('count');
                $countPhases = $this->Phase->find('count');
                $countDetailVariables = $this->DetailVariable->find('count');
                $countRepository = $this->Attachment->find('count', array('conditions' => array('Attachment.attachment_type_id' => '63c6de77-3a40-4466-95ec-430c3438719f', 'Attachment.ministry_id' => $ministryId, 'Attachment.period_id' => $periodId)));

                $repository = $this->DetailVariable->find('first', array('conditions' => array('DetailVariable.id' => '63c6da09-bba0-48db-9f34-430c3438719f'))); //debug($repository);

                $this->set(compact('workPrograms', 'personMessages', 'evaluationPhase', 'implementationPhase', 'formulationPhase', 'favorable', 'notFavorable', 'pending', 'countMinistries', 'period', 'countUsers', 'countPeriods', 'countAuthorities', 'countNews', 'countApprovals', 'countWorkPrograms', 'countProgresses', 'countFeedBacks', 'countEvaluations', 'countLevels', 'countGroups', 'countPhases', 'countBroadcasting', 'groups', 'countDetailVariables', 'repository', 'countRepository', 'maxPeriod'));
        }

        /**
         * index method
         *
         * @return void
         */
        public function home_sectorist()
        {

                $this->loadModel('PeriodPhase');
                $this->loadModel('Approval');
                $this->loadModel('Progress');
                $this->loadModel('Feedback');
                $this->loadModel('Evaluation');
                $this->loadModel('Phase');
                $this->loadModel('DetailVariable');

                if ($this->request->is('post')) {
                        $period = $this->request->data['Period']['year']['year'];
                } else {
                        $period = (!empty($this->Session->read('Auth.User.period'))) ? $this->Session->read('Auth.User.period') : $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1)); //debug($period);
                }

                $this->Session->write('Auth.User.period', $period);

                $maxPeriod = $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1));
                $periodId = $this->PeriodPhase->Period->field('id', array('name' => $period));

                $workPrograms = $this->Person->AnswerWorkProgram->field('id', array('AnswerWorkProgram.period_id' => $periodId, 'AnswerWorkProgram.person_id' => "61829342-0f24-4b1f-a0da-391085ff8141"));
                $personMessages = $this->Person->PersonMessage->field('id', array('PersonMessage.period_id' => $periodId, 'message_type_id' =>  "6234c68c-ea00-470f-8ce8-4f5885ff8141"));
                $formulationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "640a6aa3-65c4-449f-97ae-3a0c3438719f")));
                $implementationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a79c5-e838-4cdf-9d51-4c2485ff8141")));
                $evaluationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "63a06996-2ed8-4d71-9393-50ed0a500003")));

                $favorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 1, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $notFavorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 0, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $pending = $this->Person->Ministry->find('count', array('conditions' => array('Ministry.parent_id IS NOT NULL', 'Ministry.actived' => 1)));

                $countMinistries = $this->Person->Ministry->find('count');
                $countUsers = $this->Person->User->find('count');
                $countPeriods = $this->Person->PersonMessage->Period->find('count');
                $countAuthorities = $this->Person->PersonMessage->Period->Authority->find('count');
                $countNews = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countApprovals = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id != ' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countWorkPrograms = $this->Person->AnswerWorkProgram->WorkProgram->find('count');
                $countProgresses = $this->Progress->find('count');
                $countFeedBacks = $this->Feedback->find('count');
                $countEvaluations = $this->Evaluation->find('count');
                $countLevels = $this->Approval->Level->find('count');
                $countGroups = $this->Person->User->Group->find('count');
                $countPhases = $this->Phase->find('count');
                $countRepository = $this->Person->AnswerWorkProgram->Attachment->find('count', array('conditions' => array('Attachment.attachment_type_id' => '63c6de77-3a40-4466-95ec-430c3438719f', 'Attachment.period_id' => $periodId)));

                $repository = $this->DetailVariable->find('first', array('conditions' => array('DetailVariable.id' => '63c6da09-bba0-48db-9f34-430c3438719f'))); //debug($repository);

                $this->set(compact('workPrograms', 'personMessages', 'evaluationPhase', 'implementationPhase', 'formulationPhase', 'favorable', 'notFavorable', 'pending', 'countMinistries', 'period', 'countUsers', 'countPeriods', 'countAuthorities', 'countNews', 'countApprovals', 'countWorkPrograms', 'countProgresses', 'countFeedBacks', 'countEvaluations', 'countLevels', 'countGroups', 'countPhases', 'countRepository', 'repository', 'maxPeriod'));
        }

        /**
         * index method
         *
         * @return void
         */
        public function home_sectorist_admin()
        {

                $this->loadModel('PeriodPhase');
                $this->loadModel('Approval');
                $this->loadModel('Progress');
                $this->loadModel('Feedback');
                $this->loadModel('Evaluation');
                $this->loadModel('Phase');
                $this->loadModel('DetailVariable');

                if ($this->request->is('post')) {
                        $period = $this->request->data['Period']['year']['year'];
                } else {
                        $period = (!empty($this->Session->read('Auth.User.period'))) ? $this->Session->read('Auth.User.period') : $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1)); //debug($period);
                }

                $this->Session->write('Auth.User.period', $period);

                $maxPeriod = $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1));
                $periodId = $this->PeriodPhase->Period->field('id', array('name' => $period));

                $workPrograms = $this->Person->AnswerWorkProgram->field('id', array('AnswerWorkProgram.period_id' => $periodId, 'AnswerWorkProgram.person_id' => "61829342-0f24-4b1f-a0da-391085ff8141"));
                $personMessages = $this->Person->PersonMessage->field('id', array('PersonMessage.period_id' => $periodId, 'message_type_id' =>  "6234c68c-ea00-470f-8ce8-4f5885ff8141"));
                $formulationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "640a6aa3-65c4-449f-97ae-3a0c3438719f")));
                $implementationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a79c5-e838-4cdf-9d51-4c2485ff8141")));
                $evaluationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "63a06996-2ed8-4d71-9393-50ed0a500003"))); //debug($evaluationPhase);

                $favorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 1, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $notFavorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 0, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $pending = $this->Person->Ministry->find('count', array('conditions' => array('Ministry.parent_id IS NOT NULL', 'Ministry.actived' => 1)));

                $countMinistries = $this->Person->Ministry->find('count');
                $countUsers = $this->Person->User->find('count');
                $countPeriods = $this->Person->PersonMessage->Period->find('count');
                $countAuthorities = $this->Person->PersonMessage->Period->Authority->find('count');
                $countNews = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countBroadcasting = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id' => '62ab9962-0944-4cb6-9b26-4ac485ff8141')));
                $countApprovals = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id != ' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countWorkPrograms = $this->Person->AnswerWorkProgram->WorkProgram->find('count');
                $countProgresses = $this->Progress->find('count');
                $countFeedBacks = $this->Feedback->find('count');
                $countEvaluations = $this->Evaluation->find('count');
                $countLevels = $this->Approval->Level->find('count');
                $countGroups = $this->Person->User->Group->find('count');
                $countPhases = $this->Phase->find('count');
                $countRepository = $this->Person->AnswerWorkProgram->Attachment->find('count', array('conditions' => array('Attachment.attachment_type_id' => '63c6de77-3a40-4466-95ec-430c3438719f', 'Attachment.period_id' => $periodId)));
                $countDetailVariables = $this->DetailVariable->find('count');

                $repository = $this->DetailVariable->find('first', array('conditions' => array('DetailVariable.id' => '63c6da09-bba0-48db-9f34-430c3438719f'))); //debug($repository);

                $this->set(compact('workPrograms', 'personMessages', 'evaluationPhase', 'implementationPhase', 'formulationPhase', 'favorable', 'notFavorable', 'pending', 'countMinistries', 'period', 'countUsers', 'countPeriods', 'countAuthorities', 'countNews', 'countApprovals', 'countWorkPrograms', 'countProgresses', 'countFeedBacks', 'countEvaluations', 'countLevels', 'countGroups', 'countPhases', 'countBroadcasting', 'countRepository', 'repository', 'countDetailVariables', 'maxPeriod'));
        }

        /**
         * index method
         *
         * @return void
         */
        public function home_leadership()
        {

                $this->loadModel('PeriodPhase');
                $this->loadModel('Approval');
                $this->loadModel('Progress');
                $this->loadModel('Feedback');
                $this->loadModel('Evaluation');
                $this->loadModel('Phase');
                $this->loadModel('DetailVariable');

                if ($this->request->is('post')) {
                        $period = $this->request->data['Period']['year']['year'];
                } else {
                        $period = (!empty($this->Session->read('Auth.User.period'))) ? $this->Session->read('Auth.User.period') : $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1)); //debug($period);
                }

                $this->Session->write('Auth.User.period', $period);

                $maxPeriod = $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1));
                $periodId = $this->PeriodPhase->Period->field('id', array('name' => $period));

                $workPrograms = $this->Person->AnswerWorkProgram->field('id', array('AnswerWorkProgram.period_id' => $periodId, 'AnswerWorkProgram.person_id' => "61829342-0f24-4b1f-a0da-391085ff8141"));
                $personMessages = $this->Person->PersonMessage->field('id', array('PersonMessage.period_id' => $periodId, 'message_type_id' =>  "6234c68c-ea00-470f-8ce8-4f5885ff8141"));
                $formulationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "640a6aa3-65c4-449f-97ae-3a0c3438719f")));
                $implementationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a79c5-e838-4cdf-9d51-4c2485ff8141")));
                $evaluationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "63a06996-2ed8-4d71-9393-50ed0a500003"))); //debug($evaluationPhase);

                $favorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 1, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $notFavorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 0, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $pending = $this->Person->Ministry->find('count', array('conditions' => array('Ministry.parent_id IS NOT NULL', 'Ministry.actived' => 1)));

                $countMinistries = $this->Person->Ministry->find('count');
                $countUsers = $this->Person->User->find('count');
                $countPeriods = $this->Person->PersonMessage->Period->find('count');
                $countAuthorities = $this->Person->PersonMessage->Period->Authority->find('count');
                $countNews = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countApprovals = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id != ' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countWorkPrograms = $this->Person->AnswerWorkProgram->WorkProgram->find('count');
                $countProgresses = $this->Progress->find('count');
                $countFeedBacks = $this->Feedback->find('count');
                $countEvaluations = $this->Evaluation->find('count');
                $countLevels = $this->Approval->Level->find('count');
                $countGroups = $this->Person->User->Group->find('count');
                $countPhases = $this->Phase->find('count');
                $countRepository = $this->Person->AnswerWorkProgram->Attachment->find('count', array('conditions' => array('Attachment.attachment_type_id' => '63c6de77-3a40-4466-95ec-430c3438719f', 'Attachment.period_id' => $periodId)));

                $repository = $this->DetailVariable->find('first', array('conditions' => array('DetailVariable.id' => '63c6da09-bba0-48db-9f34-430c3438719f'))); //debug($repository);

                $this->set(compact('workPrograms', 'personMessages', 'evaluationPhase', 'implementationPhase', 'formulationPhase', 'favorable', 'notFavorable', 'pending', 'countMinistries', 'period', 'countUsers', 'countPeriods', 'countAuthorities', 'countNews', 'countApprovals', 'countWorkPrograms', 'countProgresses', 'countFeedBacks', 'countEvaluations', 'countLevels', 'countGroups', 'countPhases', 'countRepository', 'repository', 'maxPeriod'));
        }

        /**
         * index method
         *
         * @return void
         */
        public function home_undersecretary()
        {

                $this->loadModel('PeriodPhase');
                $this->loadModel('Approval');
                $this->loadModel('Progress');
                $this->loadModel('Feedback');
                $this->loadModel('Evaluation');
                $this->loadModel('Phase');
                $this->loadModel('DetailVariable');

                if ($this->request->is('post')) {
                        $period = $this->request->data['Period']['year']['year'];
                } else {
                        $period = (!empty($this->Session->read('Auth.User.period'))) ? $this->Session->read('Auth.User.period') : $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1)); //debug($period);
                }

                $this->Session->write('Auth.User.period', $period);

                $maxPeriod = $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1));
                $periodId = $this->PeriodPhase->Period->field('id', array('name' => $period));

                $workPrograms = $this->Person->AnswerWorkProgram->field('id', array('AnswerWorkProgram.period_id' => $periodId, 'AnswerWorkProgram.person_id' => "61829342-0f24-4b1f-a0da-391085ff8141"));
                $personMessages = $this->Person->PersonMessage->field('id', array('PersonMessage.period_id' => $periodId, 'message_type_id' =>  "6234c68c-ea00-470f-8ce8-4f5885ff8141"));
                $formulationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "640a6aa3-65c4-449f-97ae-3a0c3438719f")));
                $implementationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a79c5-e838-4cdf-9d51-4c2485ff8141")));
                $evaluationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "63a06996-2ed8-4d71-9393-50ed0a500003"))); //debug($evaluationPhase);

                $favorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 1, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $notFavorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 0, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $pending = $this->Person->Ministry->find('count', array('conditions' => array('Ministry.parent_id IS NOT NULL', 'Ministry.actived' => 1)));

                $countMinistries = $this->Person->Ministry->find('count');
                $countUsers = $this->Person->User->find('count');
                $countPeriods = $this->Person->PersonMessage->Period->find('count');
                $countAuthorities = $this->Person->PersonMessage->Period->Authority->find('count');
                $countNews = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countApprovals = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id != ' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countWorkPrograms = $this->Person->AnswerWorkProgram->WorkProgram->find('count');
                $countProgresses = $this->Progress->find('count');
                $countFeedBacks = $this->Feedback->find('count');
                $countEvaluations = $this->Evaluation->find('count');
                $countLevels = $this->Approval->Level->find('count');
                $countGroups = $this->Person->User->Group->find('count');
                $countPhases = $this->Phase->find('count');
                $countRepository = $this->Person->AnswerWorkProgram->Attachment->find('count', array('conditions' => array('Attachment.attachment_type_id' => '63c6de77-3a40-4466-95ec-430c3438719f', 'Attachment.period_id' => $periodId)));

                $repository = $this->DetailVariable->find('first', array('conditions' => array('DetailVariable.id' => '63c6da09-bba0-48db-9f34-430c3438719f'))); //debug($repository);

                $this->set(compact('workPrograms', 'personMessages', 'evaluationPhase', 'implementationPhase', 'formulationPhase', 'favorable', 'notFavorable', 'pending', 'countMinistries', 'period', 'countUsers', 'countPeriods', 'countAuthorities', 'countNews', 'countApprovals', 'countWorkPrograms', 'countProgresses', 'countFeedBacks', 'countEvaluations', 'countLevels', 'countGroups', 'countPhases', 'countRepository', 'repository', 'maxPeriod'));
        }

        /**
         * home_sector method
         *
         * @return void
         */
        public function home_sector()
        {

                $this->loadModel('PeriodPhase');
                $this->loadModel('Approval');
                $this->loadModel('Progress');
                $this->loadModel('Feedback');
                $this->loadModel('Evaluation');
                $this->loadModel('Phase');
                $this->loadModel('DetailVariable');

                if ($this->request->is('post')) {
                        $period = $this->request->data['Period']['year']['year'];
                } else {
                        $period = (!empty($this->Session->read('Auth.User.period'))) ? $this->Session->read('Auth.User.period') : $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1)); //debug($period);
                }

                $this->Session->write('Auth.User.period', $period);

                $maxPeriod = $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1));
                $personId = $this->Session->read('Auth.User.Person.id');
                $ministryId = $this->Session->read('Auth.User.Person.ministry_id'); //print_r($ministryId); exit;
                $periodId = $this->Person->AnswerWorkProgram->Period->field('id', array('name' => $period));
                $workProgramActive = $this->Person->Ministry->field('work_program', array('id' => $ministryId));

                $workPrograms = $this->Person->AnswerWorkProgram->find('all', array('conditions' => array('AnswerWorkProgram.period_id' => $periodId, 'AnswerWorkProgram.person_id' => $personId))); //print_r($periodId); print_r('/'); print_r($personId);
                $personMessages = $this->Person->PersonMessage->field('id', array('PersonMessage.period_id' => $periodId, 'message_type_id' =>  "6234c68c-ea00-470f-8ce8-4f5885ff8141"));
                $formulationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a7982-e180-4574-a1a8-4c2485ff8141")));
                $implementationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a79df-4cbc-4fa3-82f2-4c2485ff8141")));
                $evaluationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a7a15-0e40-4d16-9773-4c2485ff8141"))); //debug($evaluationPhase);

                $favorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 1, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $notFavorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 0, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $pending = $this->Person->Ministry->find('count', array('conditions' => array('Ministry.parent_id IS NOT NULL', 'Ministry.actived' => 1)));

                $countApprovals = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id != ' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countRepository = $this->Person->AnswerWorkProgram->Attachment->find('count', array('conditions' => array('Attachment.attachment_type_id' => '63c6de77-3a40-4466-95ec-430c3438719f', 'Attachment.ministry_id' => $ministryId, 'Attachment.period_id' => $periodId)));

                $repository = $this->DetailVariable->find('first', array('conditions' => array('DetailVariable.id' => '63c6da09-bba0-48db-9f34-430c3438719f'))); //debug($repository);

                $this->set(compact('workPrograms', 'personMessages', 'implementationPhase', 'formulationPhase', 'favorable', 'notFavorable', 'pending', 'countMinistries', 'period', 'countApprovals', 'personId', 'ministryId', 'evaluationPhase', 'countRepository', 'repository', 'maxPeriod', 'workProgramActive'));
        }

        /**
         * home_sector_validator method
         *
         * @return void
         */
        public function home_sector_validator()
        {

                $this->loadModel('PeriodPhase');
                $this->loadModel('Approval');
                $this->loadModel('Progress');
                $this->loadModel('Feedback');
                $this->loadModel('Evaluation');
                $this->loadModel('Phase');
                $this->loadModel('DetailVariable');

                if ($this->request->is('post')) {
                        $period = $this->request->data['Period']['year']['year'];
                } else {
                        $period = (!empty($this->Session->read('Auth.User.period'))) ? $this->Session->read('Auth.User.period') : $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1)); //debug($period);
                }

                $this->Session->write('Auth.User.period', $period);

                $maxPeriod = $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1));
                $period = $this->Person->AnswerWorkProgram->Period->field('name', array('name' => $period));
                $personId = $this->Session->read('Auth.User.Person.id');
                $ministryId = $this->Session->read('Auth.User.Person.ministry_id');
                $periodId = $this->Person->AnswerWorkProgram->Period->field('id', array('opening' => 1));

                $workPrograms = $this->Person->AnswerWorkProgram->find('all', array('conditions' => array('AnswerWorkProgram.period_id' => $periodId, 'AnswerWorkProgram.person_id' => $personId)));
                $personMessages = $this->Person->PersonMessage->field('id', array('PersonMessage.period_id' => $periodId, 'message_type_id' =>  "6234c68c-ea00-470f-8ce8-4f5885ff8141"));
                $formulationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a7982-e180-4574-a1a8-4c2485ff8141")));
                $implementationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a79c5-e838-4cdf-9d51-4c2485ff8141")));
                $evaluationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a7a15-0e40-4d16-9773-4c2485ff8141"))); //debug($evaluationPhase);

                $favorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 1, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $notFavorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 0, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $pending = $this->Person->Ministry->find('count', array('conditions' => array('Ministry.parent_id IS NOT NULL', 'Ministry.actived' => 1)));

                $countApprovals = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id != ' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countRepository = $this->Person->AnswerWorkProgram->Attachment->find('count', array('conditions' => array('Attachment.attachment_type_id' => '63c6de77-3a40-4466-95ec-430c3438719f', 'Attachment.ministry_id' => $ministryId, 'Attachment.period_id' => $periodId)));

                $repository = $this->DetailVariable->find('first', array('conditions' => array('DetailVariable.id' => '63c6da09-bba0-48db-9f34-430c3438719f'))); //debug($repository);

                $this->set(compact('workPrograms', 'personMessages', 'implementationPhase', 'formulationPhase', 'favorable', 'notFavorable', 'pending', 'countMinistries', 'period', 'countApprovals', 'personId', 'ministryId', 'evaluationPhase', 'countRepository', 'repository', 'maxPeriod'));
        }

        /**
         * index method
         *
         * @return void
         */
        public function home_ministerial_representative()
        {

                $this->loadModel('PeriodPhase');
                $this->loadModel('Approval');
                $this->loadModel('Progress');
                $this->loadModel('Feedback');
                $this->loadModel('Evaluation');
                $this->loadModel('Phase');
                $this->loadModel('DetailVariable');

                if ($this->request->is('post')) {
                        $period = $this->request->data['Period']['year']['year'];
                } else {
                        $period = (!empty($this->Session->read('Auth.User.period'))) ? $this->Session->read('Auth.User.period') : $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1)); //debug($period);
                }

                $this->Session->write('Auth.User.period', $period);

                $maxPeriod = $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1));
                $periodId = $this->PeriodPhase->Period->field('id', array('name' => $period));

                $workPrograms = $this->Person->AnswerWorkProgram->field('id', array('AnswerWorkProgram.period_id' => $periodId, 'AnswerWorkProgram.person_id' => "61829342-0f24-4b1f-a0da-391085ff8141"));
                $personMessages = $this->Person->PersonMessage->field('id', array('PersonMessage.period_id' => $periodId, 'message_type_id' =>  "6234c68c-ea00-470f-8ce8-4f5885ff8141"));
                $formulationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "640a6aa3-65c4-449f-97ae-3a0c3438719f")));
                $implementationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a79c5-e838-4cdf-9d51-4c2485ff8141")));
                $evaluationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a7a15-0e40-4d16-9773-4c2485ff8141"))); //debug($evaluationPhase);

                $favorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 1, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $notFavorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 0, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $pending = $this->Person->Ministry->find('count', array('conditions' => array('Ministry.parent_id IS NOT NULL', 'Ministry.actived' => 1)));

                $countMinistries = $this->Person->Ministry->find('count');
                $countUsers = $this->Person->User->find('count');
                $countPeriods = $this->Person->PersonMessage->Period->find('count');
                $countAuthorities = $this->Person->PersonMessage->Period->Authority->find('count');
                $countNews = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countApprovals = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id != ' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countWorkPrograms = $this->Person->AnswerWorkProgram->WorkProgram->find('count');
                $countProgresses = $this->Progress->find('count');
                $countFeedBacks = $this->Feedback->find('count');
                $countEvaluations = $this->Evaluation->find('count');
                $countLevels = $this->Approval->Level->find('count');
                $countGroups = $this->Person->User->Group->find('count');
                $countPhases = $this->Phase->find('count');
                $countRepository = $this->Person->AnswerWorkProgram->Attachment->find('count', array('conditions' => array('Attachment.attachment_type_id' => '63c6de77-3a40-4466-95ec-430c3438719f', 'Attachment.period_id' => $periodId)));

                $repository = $this->DetailVariable->find('first', array('conditions' => array('DetailVariable.id' => '63c6da09-bba0-48db-9f34-430c3438719f'))); //debug($repository);

                $this->set(compact('workPrograms', 'personMessages', 'evaluationPhase', 'implementationPhase', 'formulationPhase', 'favorable', 'notFavorable', 'pending', 'countMinistries', 'period', 'countUsers', 'countPeriods', 'countAuthorities', 'countNews', 'countApprovals', 'countWorkPrograms', 'countProgresses', 'countFeedBacks', 'countEvaluations', 'countLevels', 'countGroups', 'countPhases', 'countRepository', 'repository', 'maxPeriod'));
        }

        /**
         * home_ministry method
         *
         * @return void
         */
        public function home_ministry()
        {

                $this->loadModel('PeriodPhase');
                $this->loadModel('Approval');
                $this->loadModel('Progress');
                $this->loadModel('Feedback');
                $this->loadModel('Evaluation');
                $this->loadModel('Phase');
                $this->loadModel('DetailVariable');

                if ($this->request->is('post')) {
                        $period = $this->request->data['Period']['year']['year'];
                } else {
                        $period = (!empty($this->Session->read('Auth.User.period'))) ? $this->Session->read('Auth.User.period') : $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1)); //debug($period);
                }

                $this->Session->write('Auth.User.period', $period);

                $maxPeriod = $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1));
                $periodId = $this->PeriodPhase->Period->field('id', array('name' => $period));

                $workPrograms = $this->Person->AnswerWorkProgram->field('id', array('AnswerWorkProgram.period_id' => $periodId, 'AnswerWorkProgram.person_id' => "61829342-0f24-4b1f-a0da-391085ff8141"));
                $personMessages = $this->Person->PersonMessage->field('id', array('PersonMessage.period_id' => $periodId, 'message_type_id' =>  "6234c68c-ea00-470f-8ce8-4f5885ff8141"));
                $formulationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "640a6aa3-65c4-449f-97ae-3a0c3438719f")));
                $implementationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a79c5-e838-4cdf-9d51-4c2485ff8141")));
                $evaluationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "63a06996-2ed8-4d71-9393-50ed0a500003"))); //debug($evaluationPhase);

                $favorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 1, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $notFavorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 0, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $pending = $this->Person->Ministry->find('count', array('conditions' => array('Ministry.parent_id IS NOT NULL', 'Ministry.actived' => 1)));

                $countMinistries = $this->Person->Ministry->find('count');
                $countUsers = $this->Person->User->find('count');
                $countPeriods = $this->Person->PersonMessage->Period->find('count');
                $countAuthorities = $this->Person->PersonMessage->Period->Authority->find('count');
                $countNews = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countApprovals = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id != ' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countWorkPrograms = $this->Person->AnswerWorkProgram->WorkProgram->find('count');
                $countProgresses = $this->Progress->find('count');
                $countFeedBacks = $this->Feedback->find('count');
                $countEvaluations = $this->Evaluation->find('count');
                $countLevels = $this->Approval->Level->find('count');
                $countGroups = $this->Person->User->Group->find('count');
                $countPhases = $this->Phase->find('count');
                $countRepository = $this->Person->AnswerWorkProgram->Attachment->find('count', array('conditions' => array('Attachment.attachment_type_id' => '63c6de77-3a40-4466-95ec-430c3438719f', 'Attachment.period_id' => $periodId)));

                $repository = $this->DetailVariable->find('first', array('conditions' => array('DetailVariable.id' => '63c6da09-bba0-48db-9f34-430c3438719f'))); //debug($repository);

                $this->set(compact('workPrograms', 'personMessages', 'evaluationPhase', 'implementationPhase', 'formulationPhase', 'favorable', 'notFavorable', 'pending', 'countMinistries', 'period', 'countUsers', 'countPeriods', 'countAuthorities', 'countNews', 'countApprovals', 'countWorkPrograms', 'countProgresses', 'countFeedBacks', 'countEvaluations', 'countLevels', 'countGroups', 'countPhases', 'countRepository', 'repository', 'maxPeriod'));
        }

        /**
         * home_observer method
         *
         * @return void
         */
        public function home_observer()
        {

                $this->loadModel('PeriodPhase');
                $this->loadModel('Approval');
                $this->loadModel('Progress');
                $this->loadModel('Feedback');
                $this->loadModel('Evaluation');
                $this->loadModel('Phase');
                $this->loadModel('DetailVariable');

                if ($this->request->is('post')) { 
                        $period = $this->request->data['Period']['year']['year'];
                }else{
                        $period = (!empty($this->Session->read('Auth.User.period'))) ? $this->Session->read('Auth.User.period') :$this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1)); //debug($period);
                }
        
                $this->Session->write('Auth.User.period',$period);
        
                $maxPeriod = $this->Person->AnswerWorkProgram->Period->field('name', array('opening' => 1));
                $periodId = $this->PeriodPhase->Period->field('id', array('name' => $period));

                $workPrograms = $this->Person->AnswerWorkProgram->field('id', array('AnswerWorkProgram.period_id' => $periodId, 'AnswerWorkProgram.person_id' => "61829342-0f24-4b1f-a0da-391085ff8141"));
                $personMessages = $this->Person->PersonMessage->field('id', array('PersonMessage.period_id' => $periodId, 'message_type_id' =>  "6234c68c-ea00-470f-8ce8-4f5885ff8141"));
                $formulationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a7982-e180-4574-a1a8-4c2485ff8141")));
                $implementationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "627a79c5-e838-4cdf-9d51-4c2485ff8141")));
                $evaluationPhase = $this->PeriodPhase->find('first', array('conditions' => array('phase_id' => "63a06996-2ed8-4d71-9393-50ed0a500003"))); //debug($evaluationPhase);

                $favorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 1, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $notFavorable = $this->Approval->find('count', array('conditions' => array('period' => $period, 'approved' => 0, 'view' => 0, 'level_id' => '62866368-4068-419d-9b80-1d4085ff8141')));
                $pending = $this->Person->Ministry->find('count', array('conditions' => array('Ministry.parent_id IS NOT NULL', 'Ministry.actived' => 1)));

                $countMinistries = $this->Person->Ministry->find('count');
                $countUsers = $this->Person->User->find('count');
                $countPeriods = $this->Person->PersonMessage->Period->find('count');
                $countAuthorities = $this->Person->PersonMessage->Period->Authority->find('count');
                $countNews = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countApprovals = $this->Person->PersonMessage->find('count', array('conditions' => array('message_type_id != ' => '6234c68c-ea00-470f-8ce8-4f5885ff8141')));
                $countWorkPrograms = $this->Person->AnswerWorkProgram->WorkProgram->find('count');
                $countProgresses = $this->Progress->find('count');
                $countFeedBacks = $this->Feedback->find('count');
                $countEvaluations = $this->Evaluation->find('count');
                $countLevels = $this->Approval->Level->find('count');
                $countGroups = $this->Person->User->Group->find('count');
                $countPhases = $this->Phase->find('count');
                $countRepository = $this->Person->AnswerWorkProgram->Attachment->find('count', array('conditions' => array('Attachment.attachment_type_id' => '63c6de77-3a40-4466-95ec-430c3438719f', 'Attachment.period_id' => $periodId)));

                $repository = $this->DetailVariable->find('first', array('conditions' => array('DetailVariable.id' => '63c6da09-bba0-48db-9f34-430c3438719f'))); //debug($repository);

                $this->set(compact('workPrograms', 'personMessages', 'evaluationPhase', 'implementationPhase', 'formulationPhase', 'favorable', 'notFavorable', 'pending', 'countMinistries', 'period', 'countUsers', 'countPeriods', 'countAuthorities', 'countNews', 'countApprovals', 'countWorkPrograms', 'countProgresses', 'countFeedBacks', 'countEvaluations', 'countLevels', 'countGroups', 'countPhases', 'countRepository', 'repository', 'maxPeriod'));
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
                if (!$this->Person->exists($id)) {
                        throw new NotFoundException(__('Invalid person'));
                }
                $options = array('conditions' => array('Person.' . $this->Person->primaryKey => $id), 'recursive' => 2);
                $this->set('person', $this->Person->find('first', $options));
        }

        /**
         * add method
         *
         * @return void
         */
        public function add()
        {

                if ($this->request->is('post')) {
                        $this->request->data['Person']['charge_id'] = ($this->request->data['Person']['charge_id'] == '')  ? NULL : $this->request->data['Person']['charge_id'];
                        $this->request->data['Person']['ministry_id'] = ($this->request->data['Person']['ministry_id'] == '')  ? NULL : $this->request->data['Person']['ministry_id'];
                        $this->request->data['Person']['parent_id'] = ($this->request->data['Person']['parent_id'] == '')  ? NULL : $this->request->data['Person']['parent_id'];
                        $this->Person->create();
                        if ($this->Person->save($this->request->data)) {

                                $personId = $this->Person->getInsertID();
                                $this->request->data['User']['person_id'] = $personId;

                                $this->Person->User->create();
                                if ($this->Person->User->save($this->request->data)) {
                                        $this->Session->setFlash(__('El usuario ha sido creado correctamente.'), 'flash/success');
                                        $this->redirect(array('action' => 'index'));
                                } else {
                                        $this->Session->setFlash(__('El usuario no pudo ser creado. Por favor, inténtelo nuevamente.'), 'flash/error');
                                }
                        } else {
                                $this->Session->setFlash(__('El usuario no pudo ser creado. Por favor, inténtelo nuevamente.'), 'flash/error');
                        }
                }
                $charges = $this->Person->Charge->find('list');
                $ministries = $this->Person->Ministry->find('list', array('order' => array('Ministry.name' => 'ASC')));
                $userListParents = $this->Person->find('all', array('recursive' => 0, 'fields' => array('Person.id', 'Person.name', 'Person.lastname'), 'conditions' => array('Person.charge_id' => '62b07526-b78c-430d-abad-4ac485ff8141'), 'order' => array('Person.name' => 'ASC')));
                $parents = Set::combine($userListParents, '{n}.Person.id', array('{0} {1}', '{n}.Person.name', '{n}.Person.lastname'));
                $groups = $this->Person->User->Group->find('list');
                $this->set(compact('charges', 'ministries', 'parents', 'groups'));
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
                $this->Person->id = $id;
                if (!$this->Person->exists($id)) {
                        throw new NotFoundException(__('Invalid person'));
                }
                if ($this->request->is('post') || $this->request->is('put')) { //debug($this->request->data); exit;
                        $this->request->data['Person']['charge_id'] = ($this->request->data['Person']['charge_id'] == '')  ? NULL : $this->request->data['Person']['charge_id'];
                        $this->request->data['Person']['ministry_id'] = ($this->request->data['Person']['ministry_id'] == '')  ? NULL : $this->request->data['Person']['ministry_id'];
                        $this->request->data['Person']['parent_id'] = ($this->request->data['Person']['parent_id'] == '')  ? NULL : $this->request->data['Person']['parent_id'];
                        if ($this->Person->User->saveAll($this->request->data)) {
                                $this->Session->setFlash(__('El usuario ha sido editado correctamente.'), 'flash/success');
                                $this->redirect(array('action' => 'index'));
                        } else {
                                $this->Session->setFlash(__('El usuario no pudo ser editado. Por favor, inténtelo nuevamente.'), 'flash/error');
                        }
                } else {
                        $options = array('conditions' => array('Person.' . $this->Person->primaryKey => $id));
                        $this->request->data = $this->Person->find('first', $options);
                }
                $charges = $this->Person->Charge->find('list');
                $ministries = $this->Person->Ministry->find('list', array('order' => array('name' => 'ASC')));
                $userListParents = $this->Person->find('all', array('recursive' => 0, 'fields' => array('Person.id', 'Person.name', 'Person.lastname'), 'conditions' => array('Person.charge_id' => '62b07526-b78c-430d-abad-4ac485ff8141'), 'order' => array('Person.name' => 'ASC')));
                $parents = Set::combine($userListParents, '{n}.Person.id', array('{0} {1}', '{n}.Person.name', '{n}.Person.lastname'));
                $groups = $this->Person->User->Group->find('list');
                $this->set(compact('charges', 'ministries', 'parents', 'groups'));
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
        {
                if (!$this->request->is('post')) {
                        throw new MethodNotAllowedException();
                }
                $this->Person->id = $id;
                if (!$this->Person->exists()) {
                        throw new NotFoundException(__('Invalid person'));
                }
                if ($this->Person->delete()) {
                        $this->Session->setFlash(__('Person deleted'), 'flash/success');
                        $this->redirect(array('action' => 'index'));
                }
                $this->Session->setFlash(__('Person was not deleted'), 'flash/error');
                $this->redirect(array('action' => 'index'));
        }

        /**
         * run method
         *
         * @throws NotFoundException
         * @throws MethodNotAllowedException
         * @param string $id
         * @return void
         */
        public function run()
        {

                $this->Person->id = $this->Session->read('Auth.User.Person.id');
                if ($this->Person->save($this->request->data)) {
                        $this->Session->destroy();
                        $this->Session->setFlash(__('El ingreso con Clave Única, se encuentra activado.'), 'flash/success');
                } else {
                        $this->Session->destroy();
                        $this->Session->setFlash(__('No se pudo activar la Clave Única. Por favor, inténtelo nuevamente.'), 'flash/error');
                }


                $this->redirect($this->Auth->logout());
        }
}
