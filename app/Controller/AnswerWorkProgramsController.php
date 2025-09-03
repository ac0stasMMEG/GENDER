<?php
App::uses('AppController', 'Controller');
App::import('Vendor', 'php-excel-reader/excel_reader2');


/**
 * AnswerWorkPrograms Controller
 *
 * @property AnswerWorkProgram $AnswerWorkProgram
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class AnswerWorkProgramsController extends AppController
{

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
    public function index()
    {

        $groupId = $this->Session->read('Auth.User.group_id');
        $personId = $this->Session->read('Auth.User.person_id');
        $ministryId = $this->Session->read('Auth.User.Person.ministry_id');
        $period = $this->Session->read('Auth.User.period');

        if ($groupId == 5) : // Sectorialista
            $ministriesList = $this->AnswerWorkProgram->Person->find('all', array('conditions' => array('Person.parent_id' => $personId), 'group' => array('Person.ministry_id')));
            $ministryList = Hash::combine($ministriesList, '{n}.Ministry.id', '{n}.Ministry.id');
            $ministries = ($ministryList) ? $this->AnswerWorkProgram->Person->Ministry->find('all', array('recursive' => 2, 'conditions' => array('Ministry.id IN' => $ministryList), 'order' => array('Ministry.name' => 'ASC'))) : NULL;
        elseif ($groupId == 8) : // Representante Ministerial                     
            $ministries = $this->AnswerWorkProgram->Person->Ministry->find('all', array('recursive' => 2, 'conditions' => array('Ministry.parent_id' => $ministryId), 'order' => array('Ministry.name' => 'ASC')));
        else :
            $ministries = $this->AnswerWorkProgram->Person->Ministry->find('all', array('recursive' => 2, 'conditions' => array('Ministry.parent_id IS NOT NULL'), 'order' => array('Ministry.name' => 'ASC')));
        endif;
        //debug($ministries); exit;
        $year = $period;

        $this->set(compact('ministries', 'year', 'groupId'));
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
        if (!$this->AnswerWorkProgram->exists($id)) {
            throw new NotFoundException(__('Invalid answer work program'));
        }
        $options = array('conditions' => array('AnswerWorkProgram.' . $this->AnswerWorkProgram->primaryKey => $id));
        $this->set('answerWorkProgram', $this->AnswerWorkProgram->find('first', $options));
    }

    /**
     * add method
     *
     * @return void
     */
    public function add()
    {
        if ($this->request->is('post')) {
            $this->AnswerWorkProgram->create();
            if ($this->AnswerWorkProgram->save($this->request->data)) {
                $this->Session->setFlash(__('The answer work program has been saved'), 'flash/success');
                $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__('The answer work program could not be saved. Please, try again.'), 'flash/error');
            }
        }
        $periods = $this->AnswerWorkProgram->Period->find('list');
        $people = $this->AnswerWorkProgram->Person->find('list');
        $workPrograms = $this->AnswerWorkProgram->WorkProgram->find('list');
        $this->set(compact('periods', 'people', 'workPrograms'));
    }

    /**
     * add method
     *
     * @return void
     */
    public function section_one()
    {

        if ($this->request->is('post')) {
            $this->AnswerWorkProgram->create(); //debug($this->request->data); exit;
            if ($this->AnswerWorkProgram->saveAll($this->request->data['AnswerWorkProgram'])) {
                $this->Session->setFlash(__('La información ha sido guardad de forma correcta.'), 'flash/success');
                $this->redirect(array('action' => 'section_two'));
            } else {
                $this->Session->setFlash(__('La información no pudo ser guardada. Por favor, inténtelo nuevamente.'), 'flash/error');
            }
        }

        $period = $this->Session->read('Auth.User.period');
        $personId = $this->Session->read('Auth.User.Person.id');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));

        $ministryId = $this->Session->read('Auth.User.Person.ministry_id');
        $workPrograms = $this->AnswerWorkProgram->WorkProgram->find('all', array('conditions' => array('WorkProgram.section_id' => '6183cbec-f9a8-406c-996f-391085ff8141')));
        $dataPerson = $this->AnswerWorkProgram->Person->find('first', array('conditions' => array('Person.id' => $personId)));
        $dataPersonBoss = $this->AnswerWorkProgram->Person->find('first', array('conditions' => array('Ministry.id' => $ministryId, 'Charge.id' => '61f7d95b-19d0-42b3-b2e4-1cc485ff8141')));
        $dataPersonAttendant = $this->AnswerWorkProgram->Person->find('first', array('conditions' => array('Ministry.id' => $ministryId, 'Charge.id' => '61829092-a0ac-4528-bd7e-391085ff8141')));
        $dataMinistry = $this->AnswerWorkProgram->Person->Ministry->find('first', array('conditions' => array('Ministry.id' => $ministryId), 'recursive' => 0));
        $this->set(compact('periods', 'people', 'workPrograms', 'dataMinistry', 'dataPersonBoss', 'dataPersonAttendant', 'personId', 'periodId'));
    }

    /**
     * add method
     *
     * @return void
     */
    public function section_one_edit()
    {

        if ($this->request->is('post')) {
            $this->AnswerWorkProgram->create(); //debug($this->request->data); exit;
            if ($this->AnswerWorkProgram->saveAll($this->request->data['AnswerWorkProgram'])) {
                //$this->Session->setFlash(__('The answer work program has been saved'), 'flash/success');
                $this->redirect(array('action' => 'section_two_edit'));
            } else {
                $this->Session->setFlash(__('Error'), 'flash/error');
            }
        }

        $personId = $this->Session->read('Auth.User.Person.id');
        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));

        $periods = $this->AnswerWorkProgram->Period->find('list');
        $people = $this->AnswerWorkProgram->Person->find('list');
        $workPrograms = $this->AnswerWorkProgram->find('all', array(
            'conditions' => array('WorkProgram.section_id' => '6183cbec-f9a8-406c-996f-391085ff8141', 'person_id' => $personId, 'period_id' => $periodId),
            'joins' => array(
                array(
                    'alias' => 'Section',
                    'table' => 'sections',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'Section.id = WorkProgram.section_id'
                    ),
                )
            ),
            'fields' => array('*'),
            'order' => array('WorkProgram.order' => 'ASC')
        )); //debug($workPrograms);

        $dataPerson = $this->AnswerWorkProgram->Person->find('first', array('conditions' => array('Person.id' => $personId)));
        $dataMinistry = $this->AnswerWorkProgram->Person->Ministry->find('first', array('conditions' => array('Ministry.id' => $dataPerson['Person']['ministry_id']), 'recursive' => 0));
        $this->set(compact('periods', 'people', 'workPrograms', 'dataMinistry'));
    }

    /**
     * add method
     *
     * @return void
     */
    public function section_two()
    {
        if ($this->request->is('post')) { //debug($this->request->data); exit;
            $this->AnswerWorkProgram->create();
            if ($this->AnswerWorkProgram->saveAll($this->request->data['AnswerWorkProgram'])) {
                $this->Session->setFlash(__('Las medidas han sido agregadas correctamentes.'), 'flash/success');
                $this->redirect(array('action' => 'section_three'));
            } else {
                $this->Session->setFlash(__('Las medidas no se han guardado. Por favor, inténtelo nuevamente.'), 'flash/error');
            }
        }

        $personId = $this->Session->read('Auth.User.Person.id');
        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));

        $periods = $this->AnswerWorkProgram->Period->find('list');
        $people = $this->AnswerWorkProgram->Person->find('list');
        $workPrograms = $this->AnswerWorkProgram->WorkProgram->find('all', array('conditions' => array('section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141'))); //debug($workPrograms);
        $openings = $this->active;
        $max = $this->AnswerWorkProgram->Period->field('committed', array('name' => $period));

        $this->set(compact('periods', 'people', 'workPrograms', 'openings', 'max', 'personId', 'periodId'));
    }

    /**
     * add method
     *
     * @return void
     */
    public function section_two_edit($ministryId = null)
    {

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));

        /*if ($this->Session->read('Auth.User.group_id') == 3) :
            $personId = $this->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
        else :
            $personId = $this->Session->read('Auth.User.Person.id');
        endif;*/

        $peopleSector = $this->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $ministryId)));
        
        $count = 0;
        foreach($peopleSector as $personIdSector):
            
            $countAswers = $this->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' =>  $periodId)));

            if($countAswers > $count):
                $count = $countAswers;
                $personId = $personIdSector;
            endif;

        endforeach;
     
        if ($this->request->is('post')) { //debug($this->request->data); exit;

            $workProgramId = key($this->request->data);  //debug($workProgramId); exit;
            $home = $this->Session->read('Auth.User.Person.home');
            $section = $this->AnswerWorkProgram->field('section', array('work_program_id' => $workProgramId, 'person_id' => $personId, 'period_id' => $periodId));

            if ($this->AnswerWorkProgram->saveAll($this->request->data['AnswerWorkProgram'])) {
                $this->Session->setFlash(__('Las medidas han sido actualizadas.'), 'flash/success');

                ($workProgramId === 'exit') ? $this->redirect(array('controller' => 'people', 'action' => $home)) : $this->redirect(array('action' => 'list_items', $section, $ministryId));
            } else {
                $this->Session->setFlash(__('Las medidas no se han actualizado. Por favor, inténtelo nuevamente'), 'flash/error');
            }
        }

        $periods = $this->AnswerWorkProgram->Period->find('list');
        $people = $this->AnswerWorkProgram->Person->find('list');
        $workPrograms = $this->AnswerWorkProgram->find('all', array(
            'conditions' => array('WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141', 'person_id' => $personId, 'period_id' => $periodId),
            'joins' => array(
                array(
                    'alias' => 'Section',
                    'table' => 'sections',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'Section.id = WorkProgram.section_id'
                    ),
                )
            ),
            'fields' => array('*'),
            'order' => array('WorkProgram.order' => 'ASC'),
        )); //debug($workPrograms); exit;

        $openings = $this->active;
        $max = $this->AnswerWorkProgram->Period->field('committed', array('name' => $period));
        $this->set(compact('periods', 'people', 'workPrograms', 'openings', 'max', 'ministryId'));
    }

    /**
     * add method
     *
     * @return void
     */
    public function section_three()
    {

        if ($this->request->is('post')) { //debug($this->request->data); exit;
            $this->AnswerWorkProgram->create();
            if ($this->AnswerWorkProgram->saveAll($this->request->data['AnswerWorkProgram'])) {
                $this->Session->setFlash(__('La medida ha sido guardada.'), 'flash/success');
                $this->redirect(array('action' => 'section_four'));
            } else {
                $this->Session->setFlash(__('La medida no se ha guardado correctamente. Por favor, inténtelo nuevemente.'), 'flash/error');
            }
        }

        $period = $this->Session->read('Auth.User.period');
        $personId = $this->Session->read('Auth.User.Person.id');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));

        $periods = $this->AnswerWorkProgram->Period->find('list');
        $people = $this->AnswerWorkProgram->Person->find('list');
        $workPrograms = $this->AnswerWorkProgram->WorkProgram->find('all', array('conditions' => array('section_id' => '6183cc6d-2ec0-4972-b4f9-391085ff8141'), 'order' => array('WorkProgram.created' => 'ASC')));
        $measuresAll = $this->AnswerWorkProgram->find('all', array('conditions' => array('person_id' => $personId, 'period_id' => $periodId, 'WorkProgram.type_question_id' => '62559685-e228-4f9e-abb3-48580a220051', 'answer' => 1, 'section <>' => 'NULL'))); //debug($measuresAll);
        $measures = Hash::combine($measuresAll, '{n}.WorkProgram.question', '{n}.WorkProgram.question');
        $measuresSection = Hash::combine($measuresAll, '{n}.AnswerWorkProgram.section', '{n}.WorkProgram.question');
        $options = array('action' => 'Acción', 'indicator' => 'Indicador');

        $this->set(compact('periods', 'people', 'workPrograms', 'measures', 'options', 'measuresSection', 'personId', 'periodId'));
    }

    /**
     * add method
     *
     * @return void
     */
    public function section_three_edit($section = null, $ministryId = null)
    {

        if ($this->request->is('post')) { //debug($this->request->data); exit;
            if ($this->AnswerWorkProgram->saveAll($this->request->data['AnswerWorkProgram'])) {
                $this->Session->setFlash(__('La medida ha sido guardada.'), 'flash/success');
                $this->redirect(array('action' => 'section_four_edit', $section, $ministryId));
            } else {
                $this->Session->setFlash(__('La medida no se ha guardado correctamente. Por favor, inténtelo nuevemente.'), 'flash/error');
            }
        }

        if ($this->Session->read('Auth.User.group_id') == 3) :
            $personId = $this->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
        else :
            $personId = $this->Session->read('Auth.User.Person.id');
        endif;

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));

        $measuresAll = $this->AnswerWorkProgram->find('all', array('conditions' => array('person_id' => $personId, 'period_id' => $periodId, 'WorkProgram.type_question_id' => '62559685-e228-4f9e-abb3-48580a220051', 'section' => intval($section), 'answer' => 1)));
        $measures = Hash::combine($measuresAll, '{n}.WorkProgram.question', '{n}.WorkProgram.question'); //debug($measures);
        $measuresSection = Hash::combine($measuresAll, '{n}.AnswerWorkProgram.section', '{n}.WorkProgram.question'); //debug($measuresSection);
        $measuresSelect = $this->AnswerWorkProgram->field('answer', array('person_id' => $personId, 'period_id' => $periodId, 'section LIKE' => intval($section) . '.%', 'work_program_id' => '6189350c-e8e4-4f0f-a2e2-25fc85ff8141'));

        $periods = $this->AnswerWorkProgram->Period->find('list');
        $people = $this->AnswerWorkProgram->Person->find('list');
        $workPrograms = $this->AnswerWorkProgram->WorkProgram->find('all', array(
            'conditions' => array('WorkProgram.section_id' => '6183cc6d-2ec0-4972-b4f9-391085ff8141'),
            'joins' => array(
                array(
                    'alias' => 'AnswerWorkProgram',
                    'table' => 'answer_work_programs',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'AnswerWorkProgram.work_program_id = WorkProgram.id',
                        'AnswerWorkProgram.section' => $section,
                        'AnswerWorkProgram.person_id' => $personId,
                        'AnswerWorkProgram.period_id' => $periodId
                    ),
                )
            ),
            'fields' => array('*'),
            'order' => array('WorkProgram.order' => 'ASC'),
            'group' => ('WorkProgram.id')
        )); //debug($workPrograms);

        $options = array('action' => 'Acción', 'indicator' => 'Indicador');
        $measureTypeSelect = $this->AnswerWorkProgram->field('answer', array('work_program_id' => '61f82722-3a68-4874-9307-1cc485ff8141', 'section' => $section, 'person_id' => $personId, 'period_id' => $periodId));
        $strategicActions = $this->AnswerWorkProgram->field('answer', array('work_program_id' => '6183dca5-3f6c-4c5e-a571-391085ff8141', 'section' => $section, 'person_id' => $personId, 'period_id' => $periodId));
        $indicatorPMG = $this->AnswerWorkProgram->field('answer', array('person_id' => $personId, 'period_id' => $periodId, 'work_program_id' => '633afbd1-f600-4f6f-8119-3fe83438719f', 'section' => $section)); //debug($indicatorPMG);

        $this->set(compact('periods', 'people', 'workPrograms', 'measuresSelect', 'options', 'measureTypeSelect', 'measuresSection', 'measures', 'strategicActions', 'section', 'personId', 'periodId', 'indicatorPMG'));
    }

    /**
     * add method
     *
     * @return void
     */
    public function section_four()
    {
        if ($this->request->is('post')) { //debug($this->request->data); exit;
            $this->AnswerWorkProgram->create();
            if ($this->AnswerWorkProgram->saveAll($this->request->data['AnswerWorkProgram'])) {
                $this->Session->setFlash(__('La acción/medida ha sido guardada correctamente.'), 'flash/success');
                if (@$this->request->data['more']) :
                    $this->redirect(array('action' => 'section_two_edit'));
                else :
                    $home = $this->Session->read('Auth.User.Person.home');
                    $this->redirect(array('controller' => 'people', 'action' => $home));
                endif;
            } else {
                $this->Session->setFlash(__('La acción/medida no pudo ser guardada. Por favor, inténtelo nuevamente.'), 'flash/error');
            }
        }

        $period = $this->Session->read('Auth.User.period');
        $personId = $this->Session->read('Auth.User.Person.id');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));
        $basePeriod = $this->basePeriod;

        $periods = $this->AnswerWorkProgram->Period->find('list');
        $people = $this->AnswerWorkProgram->Person->find('list');

        $workProgramsOne = $this->AnswerWorkProgram->WorkProgram->find('all', array('conditions' => array('section_id' => '6183de04-94c4-4f29-8f5d-391085ff8141', 'period IN' => array($basePeriod, ($period) ? $period : $basePeriod)), 'order' => array('WorkProgram.order' => 'ASC'))); //debug($workProgramsOne); exit;
        $workProgramsTwo = $this->AnswerWorkProgram->WorkProgram->find('all', array('conditions' => array('section_id' => '6183df7f-5ef8-4e4c-a45d-391085ff8141', 'period IN' => array($basePeriod, ($period) ? $period : $basePeriod)), 'order' => array('WorkProgram.order' => 'ASC')));

        $measures = $this->AnswerWorkProgram->WorkProgram->find('list', array('fields' => array('question', 'question'), 'conditions' => array('section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141', 'type_question_id' => '62559685-e228-4f9e-abb3-48580a220051')));
        $period = $this->AnswerWorkProgram->Period->field('name', array('opening' => true));
        $section = $this->AnswerWorkProgram->find('first', array('conditions' => array('person_id' => $personId, 'period_id' => $periodId, 'work_program_id' => '6189350c-e8e4-4f0f-a2e2-25fc85ff8141'), 'order' => array('AnswerWorkProgram.created' => 'DESC')));
        $typeMeasure = $this->AnswerWorkProgram->find('first', array('conditions' => array('person_id' => $personId, 'period_id' => $periodId, 'work_program_id' => '61f82722-3a68-4874-9307-1cc485ff8141'), 'order' => array('AnswerWorkProgram.created' => 'DESC'))); //debug($typeMeasure);

        $this->set(compact('periods', 'people', 'workProgramsOne', 'workProgramsTwo', 'measures', 'period', 'section', 'typeMeasure', 'personId', 'periodId'));
    }

    /**
     * add method
     *
     * @return void
     */
    public function section_four_edit($section = NULL, $ministryId = null)
    {

        if ($this->request->is('post')) { //debug($this->request->data); exit;
            if ($this->AnswerWorkProgram->saveAll($this->request->data['AnswerWorkProgram'])) {
                $this->Session->setFlash(__('La acción/medida ha sido guardada correctamente.'), 'flash/success');
                if (@$this->request->data['more']) :
                    $this->redirect(array('action' => 'section_two_edit', $ministryId));
                else :
                    $this->redirect(array('controller' => 'people', 'action' => $this->Session->read('Auth.User.Person.home')));
                endif;
            } else {
                $this->Session->setFlash(__('La acción/medida no pudo ser guardada. Por favor, inténtelo nuevamente.'), 'flash/error');
            }
        }

        if ($this->Session->read('Auth.User.group_id') == 3) :
            $personId = $this->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
        else :
            $personId = $this->Session->read('Auth.User.Person.id');
        endif;

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));

        $periods = $this->AnswerWorkProgram->Period->find('list');
        $people = $this->AnswerWorkProgram->Person->find('list');
        $basePeriod = $this->basePeriod; //debug($basePeriod);

        $workProgramsOne = $this->AnswerWorkProgram->WorkProgram->find('all', array(
            'conditions' => array('WorkProgram.section_id' => '6183de04-94c4-4f29-8f5d-391085ff8141', 'WorkProgram.period IN' => array($basePeriod, ($period) ? $period : $basePeriod)),
            'joins' => array(
                array(
                    'alias' => 'AnswerWorkProgram',
                    'table' => 'answer_work_programs',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'WorkProgram.id = AnswerWorkProgram.work_program_id',
                        'AnswerWorkProgram.section' => $section,
                        'AnswerWorkProgram.person_id' => $personId,
                        'AnswerWorkProgram.period_id' => $periodId
                    ),
                )
            ),
            'fields' => array('*'),
            'order' => array('WorkProgram.order' => 'ASC'),
            'group' => ('WorkProgram.id')
        )); //debug($workProgramsOne);

        $workProgramsTwo = $this->AnswerWorkProgram->WorkProgram->find('all', array(
            'conditions' => array('WorkProgram.section_id' => '6183df7f-5ef8-4e4c-a45d-391085ff8141', 'WorkProgram.period IN' => array($basePeriod, ($period) ? $period : $basePeriod)),
            'joins' => array(
                array(
                    'alias' => 'AnswerWorkProgram',
                    'table' => 'answer_work_programs',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'WorkProgram.id = AnswerWorkProgram.work_program_id',
                        'AnswerWorkProgram.section' => $section,
                        'AnswerWorkProgram.person_id' => $personId,
                        'AnswerWorkProgram.period_id' => $periodId
                    ),
                )
            ),
            'fields' => array('*'),
            'order' => array('WorkProgram.order' => 'ASC'),
            'group' => ('WorkProgram.id')
        )); //debug($workProgramsTwo);

        $period = $this->AnswerWorkProgram->Period->field('name', array('opening' => true));
        $sectionForm = intval($this->AnswerWorkProgram->field('MAX(section)', array('person_id' => $personId, 'period_id' => $periodId)));
        $typeMeasure = $this->AnswerWorkProgram->find('first', array('conditions' => array('person_id' => $personId, 'period_id' => $periodId, 'work_program_id' => '61f82722-3a68-4874-9307-1cc485ff8141', 'section' => $section), 'order' => array('AnswerWorkProgram.created' => 'DESC'))); //debug($typeMeasure);

        // Accion //
        //$disabled['6183dea1-6344-4ff1-9d4a-391085ff8141'] = true;
        $disabled['624b4b18-63bc-4314-9399-0cb40a220051'] = true;
        $disabled['624b4bd6-4e08-42d9-9f8c-0cb40a220051'] = true;
        $disabled['624b4bf9-4578-4293-abe3-0cb40a220051'] = true;

        // Indicador //
        //$disabled['6183dfd1-b60c-4920-a216-391085ff8141'] = true;
        $disabled['624b4d86-b354-4288-ae68-0cb40a220051'] = true;
        $disabled['624b4ddf-0694-4f52-aaee-0cb40a220051'] = true;
        $disabled['624b4deb-ba1c-4f1e-b69b-0cb40a220051'] = true;

        $this->set(compact('periods', 'people', 'workProgramsOne', 'workProgramsTwo', 'period', 'section', 'sectionForm', 'section', 'typeMeasure', 'personId', 'periodId', 'disabled'));
    }

    /**
     * edit method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function list_items($section = null, $ministryId = null)
    {

        /*if ($this->Session->read('Auth.User.group_id') == 3) :
            $personId = $this->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
        else :
            $personId = $this->Session->read('Auth.User.Person.id');
        endif;*/

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));
        $peopleSector = $this->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $ministryId)));
        
        $count = 0;
        foreach($peopleSector as $personIdSector):
            
            $countAswers = $this->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' =>  $periodId)));

            if($countAswers > $count):
                $count = $countAswers;
                $personId = $personIdSector;
            endif;

        endforeach;

        

        $measure = $this->AnswerWorkProgram->find('first', array('conditions' => array('person_id' => $personId, 'period_id' => $periodId, 'section' => $section, 'answer' => 1))); //debug($measure);
        
        $workPrograms = $this->AnswerWorkProgram->find(
            'all',
            array(
                'conditions' => array(
                    'AnswerWorkProgram.work_program_id = WorkProgram.id',
                    'AnswerWorkProgram.period_id' => $periodId,
                    'AnswerWorkProgram.person_id' => $personId,
                    'AnswerWorkProgram.section LIKE' => intval($section) . '.%',
                    'AnswerWorkProgram.work_program_id' => '61f82722-3a68-4874-9307-1cc485ff8141'
                ),
                'order' => array('AnswerWorkProgram.modified' => 'DESC'),
                'group' => ('AnswerWorkProgram.section')
            )
        ); //debug($workPrograms);  


        $this->set(compact('workPrograms', 'measure', 'section', 'ministryId'));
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
        $this->AnswerWorkProgram->id = $id;
        if (!$this->AnswerWorkProgram->exists($id)) {
            throw new NotFoundException(__('Invalid answer work program'));
        }
        if ($this->request->is('post') || $this->request->is('put')) {
            if ($this->AnswerWorkProgram->save($this->request->data)) {
                $this->Session->setFlash(__('The answer work program has been saved'), 'flash/success');
                $this->redirect(array('action' => 'index'));
            } else {
                $this->Session->setFlash(__('The answer work program could not be saved. Please, try again.'), 'flash/error');
            }
        } else {
            $options = array('conditions' => array('AnswerWorkProgram.' . $this->AnswerWorkProgram->primaryKey => $id));
            $this->request->data = $this->AnswerWorkProgram->find('first', $options);
        }
        $periods = $this->AnswerWorkProgram->Period->find('list');
        $people = $this->AnswerWorkProgram->Person->find('list');
        $workPrograms = $this->AnswerWorkProgram->WorkProgram->find('list');
        $this->set(compact('periods', 'people', 'workPrograms'));
    }

    /**
     * delete method
     *
     * @throws NotFoundException
     * @throws MethodNotAllowedException
     * @param string $id
     * @return void
     */
    public function delete($section = null, $ministryId = null)
    {

        if ($this->Session->read('Auth.User.group_id') == 3) :
            $personId = $this->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
        else :
            $personId = $this->Session->read('Auth.User.Person.id');
        endif;

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));

        $sectionTwo = $this->AnswerWorkProgram->find('all', array('order' => array('WorkProgram.section_id' => 'ASC'), 'recursive' => 0, 'conditions' => array('person_id' => $personId, 'period_id' => $periodId, 'section' => $section, 'WorkProgram.section_id' => '6183cc6d-2ec0-4972-b4f9-391085ff8141'))); //debug($sectionTwo);

        $sectionThree = $this->AnswerWorkProgram->find('all', array('order' => array('WorkProgram.section_id' => 'ASC'), 'recursive' => 0, 'conditions' => array('person_id' => $personId, 'period_id' => $periodId, 'section' => $section, 'WorkProgram.section_id' => '6183de04-94c4-4f29-8f5d-391085ff8141'))); //debug($sectionThree);

        $sectionFour = $this->AnswerWorkProgram->find('all', array('order' => array('WorkProgram.order' => 'ASC'), 'recursive' => 0, 'conditions' => array('person_id' => $personId, 'period_id' => $periodId, 'section' => $section, 'WorkProgram.section_id' => '6183df7f-5ef8-4e4c-a45d-391085ff8141'))); //debug($sectionFour);

        $sectionTwoDelete = Set::combine($sectionTwo, '{n}.AnswerWorkProgram.id', '{n}.AnswerWorkProgram.id'); //debug($sectionTwoDelete);
        $sectionThreeDelete = Set::combine($sectionThree, '{n}.AnswerWorkProgram.id', '{n}.AnswerWorkProgram.id'); //debug($sectionThreeDelete);
        $sectionFourDelete = Set::combine($sectionFour, '{n}.AnswerWorkProgram.id', '{n}.AnswerWorkProgram.id'); //debug($sectionFourDelete);

        $deleteIds = array_merge($sectionTwoDelete, $sectionThreeDelete, $sectionFourDelete); //debug($deleteIds);

        $statusQuery = false;

        foreach ($deleteIds as $id) :
            $this->AnswerWorkProgram->id = $id;
            if ($this->AnswerWorkProgram->delete()) {
                $statusQuery = true;
            }
        endforeach;

        if ($statusQuery) {
            $this->Session->setFlash(__('La acción o indicador fue eliminado de forma correcta.'), 'flash/success');
            $this->redirect(array('action' => 'list_items', intval($section) . '.00', $ministryId));
        }

        $this->Session->setFlash(__('La acción o indicador no pudo ser eliminado. Por favor, inténtelo nuevamente.'), 'flash/error');
        $this->redirect(array('action' => 'list_items', intval($section) . '.00', $ministryId));
    }

    /**
     * pdf method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function pdf($ministryId = null)
    {

        $this->layout = false;

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));
        $personId = $this->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));

        $personPMG = $this->AnswerWorkProgram->Person->find('first', array('conditions' => array('Person.ministry_id' => $ministryId, 'Person.charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'))); //debug($personPMG);
        $approvalPersonPMG = $this->AnswerWorkProgram->Person->PersonMessage->find('all', array('conditions' => array('person_id' => $personPMG['Person']['id'], 'message_type_id' => '61ae1bd0-cc20-4aa4-99f3-321085ff8141'), 'order' => array('PersonMessage.created' => 'DESC'))); // Programa Enviado a Formalización

        $personLeadership = $this->AnswerWorkProgram->Person->find('first', array('conditions' => array('Person.ministry_id' => $ministryId, 'Person.charge_id' => '61f7d95b-19d0-42b3-b2e4-1cc485ff8141'))); // 6182907e-2c90-4bc6-be2a-391085ff8141 - Planificacion // 61f7d95b-19d0-42b3-b2e4-1cc485ff8141 - Jefe
        $approvalPersonLeadership  = $this->AnswerWorkProgram->Person->PersonMessage->find('all', array('conditions' => array('person_id' => $personLeadership['Person']['id'], 'message_type_id' => '61ae1bd6-9854-402a-a1b0-321085ff8141'), 'order' => array('PersonMessage.created' => 'DESC'))); // Programa Trabajo Aprobado

        $approvalPersonSectorialist = $this->AnswerWorkProgram->Person->PersonMessage->find('all', array('conditions' => array('person_id' => $personPMG['ParentPerson']['id'], 'message_type_id' => '0833e8fa-4ee6-11ed-9a30-005056966c5d'), 'order' => array('PersonMessage.created' => 'DESC'))); // Programa Aprobado MMEG

        $workPrograms = $this->AnswerWorkProgram->WorkProgram->find('all', array(
            'conditions' => array(
                'WorkProgram.section_id' => '6183cbec-f9a8-406c-996f-391085ff8141', 'AnswerWorkProgram.period_id' => $periodId,
                'AnswerWorkProgram.person_id' => $personId
            ),
            'joins' => array(
                array(
                    'alias' => 'AnswerWorkProgram',
                    'table' => 'answer_work_programs',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'WorkProgram.id = AnswerWorkProgram.work_program_id'
                    ),
                )
            ),
            'fields' => array('*'),
            'order' => array('WorkProgram.order' => 'ASC'),
            'limit' => 2
        )); //debug($workPrograms);

        $workPrograms2 = $this->AnswerWorkProgram->find('all', array(
            'conditions' => array(
                'WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141',
                'AnswerWorkProgram.period_id' => $periodId,
                'AnswerWorkProgram.person_id' => $personId
            ),
            'joins' => array(
                array(
                    'alias' => 'Section',
                    'table' => 'sections',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'Section.id = WorkProgram.section_id'
                    ),
                )
            ),
            'fields' => array('*'),
            'order' => array('WorkProgram.order' => 'ASC')
        )); //debug($workPrograms2);

        $workPrograms3 = $this->AnswerWorkProgram->WorkProgram->find('all', array(
            'conditions' => array(
                'WorkProgram.section_id' => '6183cc6d-2ec0-4972-b4f9-391085ff8141',
                'AnswerWorkProgram.period_id' => $periodId,
                'AnswerWorkProgram.person_id' => $personId,
                'WorkProgram.id <>' => '633afbd1-f600-4f6f-8119-3fe83438719f' // INdicador PMG
            ),
            'joins' => array(
                array(
                    'alias' => 'AnswerWorkProgram',
                    'table' => 'answer_work_programs',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'WorkProgram.id = AnswerWorkProgram.work_program_id'
                    ),
                )
            ),
            'fields' => array('*'),
            'order' => array('FIELD(WorkProgram.id, "6189350c-e8e4-4f0f-a2e2-25fc85ff8141", "61f82722-3a68-4874-9307-1cc485ff8141", "6183dca5-3f6c-4c5e-a571-391085ff8141") ASC')
        )); //debug($workPrograms3);

        $workPrograms4 = $this->AnswerWorkProgram->WorkProgram->find('all', array(
            'conditions' => array(
                'AnswerWorkProgram.period_id' => $periodId,
                'AnswerWorkProgram.person_id' => $personId,
                'WorkProgram.id' => '61f82722-3a68-4874-9307-1cc485ff8141'
            ),
            'joins' => array(
                array(
                    'alias' => 'AnswerWorkProgram',
                    'table' => 'answer_work_programs',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'WorkProgram.id = AnswerWorkProgram.work_program_id'
                    ),
                )
            ),
            'fields' => array('*'),
            'order' => array('AnswerWorkProgram.section' => 'ASC')
        )); //debug($workPrograms4); exit;

        $measures = $this->AnswerWorkProgram->find('list', array('fields' => array('section', 'answer'), 'conditions' => array('work_program_id' => '6189350c-e8e4-4f0f-a2e2-25fc85ff8141', 'person_id' => $personId, 'period_id' => $periodId))); //debug($measures); exit;
        $section = intval($this->AnswerWorkProgram->field('MAX(section)', array('person_id' => $personId, 'period_id' => $periodId)));
        $options = array('action' => 'Acción', 'indicator' => 'Indicador');

        $this->set(compact('periods', 'people', 'workPrograms', 'workPrograms2', 'workPrograms3', 'workPrograms4', 'dataMinistry', 'measures', 'section', 'options', 'personLeadership', 'personPMG', 'approvalPersonPMG', 'approvalPersonLeadership', 'period', 'approvalPersonSectorialist'));
    }

    /**
     * new_pdf method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function new_pdf($ministryId = null)
    {

        $this->layout = false;

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));

        $peopleSector = $this->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $ministryId)));
        
        $count = 0;
        foreach($peopleSector as $personIdSector):
            
            $countAswers = $this->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' =>  $periodId)));

            if($countAswers > $count):
                $count = $countAswers;
                $personId = $personIdSector;
            endif;

        endforeach;   //exit; 

        //$personId = $this->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
        //$personId = '632b76eb-2614-4204-9895-5e740a500003';

        $ministry = $this->AnswerWorkProgram->Person->Ministry->find('first', array('conditions' => array('Ministry.id' => $ministryId)));
        $personPMG = $this->AnswerWorkProgram->Person->find('first', array('conditions' => array('Person.id' => $personId)));
        //$personPMG = $this->AnswerWorkProgram->Person->find('first', array('conditions' => array('Person.ministry_id' => $ministryId, 'Person.charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'))); //debug($personPMG);
        $approvalPersonPMG = $this->AnswerWorkProgram->Person->PersonMessage->find('all', array('conditions' => array('person_id' => $personPMG['Person']['id'], 'message_type_id' => '61ae1bd0-cc20-4aa4-99f3-321085ff8141'), 'order' => array('PersonMessage.created' => 'DESC'))); // Programa Enviado a Formalización

        $personLeadership = $this->AnswerWorkProgram->Person->find('first', array('conditions' => array('Person.ministry_id' => $ministryId, 'Person.charge_id' => '61f7d95b-19d0-42b3-b2e4-1cc485ff8141'))); // 6182907e-2c90-4bc6-be2a-391085ff8141 - Planificacion // 61f7d95b-19d0-42b3-b2e4-1cc485ff8141 - Jefe

        $approvalPersonLeadership  = $this->AnswerWorkProgram->Person->PersonMessage->find('all', array('conditions' => array('message_type_id' => '61ae1bd6-9854-402a-a1b0-321085ff8141', 'PersonMessage.period_id' => $periodId, 'PersonMessage.ministry_id' => $ministryId), 'order' => array('PersonMessage.created' => 'DESC'))); // Programa Trabajo Aprobado

        $approvalPersonSectorialist = $this->AnswerWorkProgram->Person->PersonMessage->find('all', array('conditions' => array('message_type_id' => '0833e8fa-4ee6-11ed-9a30-005056966c5d', 'PersonMessage.period_id' => $periodId, 'PersonMessage.ministry_id' => $ministryId), 'order' => array('PersonMessage.created' => 'DESC'))); // Programa Aprobado MMEG

        $workPrograms1 = $this->AnswerWorkProgram->WorkProgram->find('all', array(
            'conditions' => array(
                'WorkProgram.section_id' => '6183cbec-f9a8-406c-996f-391085ff8141', 'AnswerWorkProgram.period_id' => $periodId,
                'AnswerWorkProgram.person_id' => $personId
            ),
            'joins' => array(
                array(
                    'alias' => 'AnswerWorkProgram',
                    'table' => 'answer_work_programs',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'WorkProgram.id = AnswerWorkProgram.work_program_id'
                    ),
                )
            ),
            'fields' => array('*'),
            'order' => array('WorkProgram.order' => 'ASC'),
            'limit' => 2
        )); //debug($workPrograms);

        $workPrograms2 = $this->AnswerWorkProgram->find('all', array(
            'conditions' => array(
                'WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141',
                'AnswerWorkProgram.period_id' => $periodId,
                'AnswerWorkProgram.person_id' => $personId
            ),
            'joins' => array(
                array(
                    'alias' => 'Section',
                    'table' => 'sections',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'Section.id = WorkProgram.section_id'
                    ),
                )
            ),
            'fields' => array('*'),
            'order' => array('WorkProgram.order' => 'ASC')
        )); //debug($workPrograms2); exit;

        $workPrograms3_1 = $this->AnswerWorkProgram->WorkProgram->find('all', array(
            'conditions' => array('WorkProgram.section_id' => '6183de04-94c4-4f29-8f5d-391085ff8141'),
            'joins' => array(
                array(
                    'alias' => 'AnswerWorkProgram',
                    'table' => 'answer_work_programs',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'WorkProgram.id = AnswerWorkProgram.work_program_id',
                        'AnswerWorkProgram.person_id' => $personId,
                        'AnswerWorkProgram.period_id' => $periodId
                    ),
                )
            ),
            'fields' => array('*'),
            'order' => array('AnswerWorkProgram.section' => 'ASC', 'WorkProgram.order' => 'ASC'),
        )); //debug($workPrograms3_1); exit;

        $workPrograms3_2 = $this->AnswerWorkProgram->WorkProgram->find('all', array(
            'conditions' => array('WorkProgram.section_id' => '6183df7f-5ef8-4e4c-a45d-391085ff8141'),
            'joins' => array(
                array(
                    'alias' => 'AnswerWorkProgram',
                    'table' => 'answer_work_programs',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'WorkProgram.id = AnswerWorkProgram.work_program_id',
                        'AnswerWorkProgram.person_id' => $personId,
                        'AnswerWorkProgram.period_id' => $periodId
                    ),
                )
            ),
            'fields' => array('*'),
            'order' => array('AnswerWorkProgram.section' => 'ASC', 'WorkProgram.order' => 'ASC'),
        )); //debug($workPrograms3_2); exit;

        $workPrograms4 = $this->AnswerWorkProgram->find('all', array(
            'conditions' => array('WorkProgram.section_id' => '64068030-5290-45ce-a391-18b83438719f', 'person_id' => $personId, 'period_id' => $periodId),
            'order' => array('WorkProgram.order' => 'ASC')
        )); //debug($workPrograms4); exit;

        $workPrograms5 = $this->AnswerWorkProgram->find(
            'all',
            array(
                'conditions' => array(
                    'AnswerWorkProgram.period_id' => $periodId,
                    'AnswerWorkProgram.person_id' => $personId,
                    'AnswerWorkProgram.work_program_id' => '61f82722-3a68-4874-9307-1cc485ff8141'
                ),
                'order' => array('AnswerWorkProgram.modified' => 'DESC'),
                'group' => ('AnswerWorkProgram.section')
            )
        ); //debug($workPrograms5);

        $workPrograms6 = $this->AnswerWorkProgram->WorkProgram->find('all', array(
            'conditions' => array('WorkProgram.id' => '61f82722-3a68-4874-9307-1cc485ff8141'),
            'joins' => array(
                array(
                    'alias' => 'AnswerWorkProgram',
                    'table' => 'answer_work_programs',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'AnswerWorkProgram.work_program_id = WorkProgram.id',
                        'AnswerWorkProgram.person_id' => $personId,
                        'AnswerWorkProgram.period_id' => $periodId
                    ),
                )
            ),
            'fields' => array('*'),
            'order' => array('WorkProgram.order' => 'ASC'),
        )); //debug($workPrograms6); exit;

        $results = Set::combine($workPrograms5, '{n}.AnswerWorkProgram.id', '{n}', '{n}.AnswerWorkProgram.section'); //debug($results);
        $indicators = Set::combine($workPrograms6, '{n}.AnswerWorkProgram.section', '{n}.AnswerWorkProgram.answer'); //debug($indicators);

        $measures = $this->AnswerWorkProgram->find('list', array('fields' => array('section', 'answer'), 'conditions' => array('work_program_id' => '6189350c-e8e4-4f0f-a2e2-25fc85ff8141', 'person_id' => $personId, 'period_id' => $periodId))); //debug($measures); exit;
        $section = intval($this->AnswerWorkProgram->field('MAX(section)', array('person_id' => $personId, 'period_id' => $periodId)));
        $options = array('action' => 'Acción', 'indicator' => 'Indicador');

        $this->set(compact('periods', 'people', 'workPrograms1', 'workPrograms2', 'workPrograms3_1', 'workPrograms3_2', 'dataMinistry', 'measures', 'section', 'options', 'personLeadership', 'personPMG', 'approvalPersonPMG', 'approvalPersonLeadership', 'period', 'approvalPersonSectorialist', 'workPrograms4', 'results', 'periodId', 'personId', 'ministry', 'indicators'));
    }

    public function descargar_pdf($ministryId = null)
{
    $this->layout = false;

    $period = $this->Session->read('Auth.User.period');
    $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));

    $peopleSector = $this->AnswerWorkProgram->Person->find('list', array('fields' => array('Person.id', 'Person.id'), 'conditions' => array('Person.ministry_id' => $ministryId)));
    
    $count = 0;
    foreach($peopleSector as $personIdSector):
        $countAswers = $this->AnswerWorkProgram->find('count', array('conditions' => array('person_id' => $personIdSector, 'period_id' =>  $periodId)));
        if($countAswers > $count):
            $count = $countAswers;
            $personId = $personIdSector;
        endif;
    endforeach;

    $ministry = $this->AnswerWorkProgram->Person->Ministry->find('first', array('conditions' => array('Ministry.id' => $ministryId)));
    $personPMG = $this->AnswerWorkProgram->Person->find('first', array('conditions' => array('Person.id' => $personId)));
    $approvalPersonPMG = $this->AnswerWorkProgram->Person->PersonMessage->find('all', array('conditions' => array('person_id' => $personPMG['Person']['id'], 'message_type_id' => '61ae1bd0-cc20-4aa4-99f3-321085ff8141'), 'order' => array('PersonMessage.created' => 'DESC')));

    $personLeadership = $this->AnswerWorkProgram->Person->find('first', array('conditions' => array('Person.ministry_id' => $ministryId, 'Person.charge_id' => '61f7d95b-19d0-42b3-b2e4-1cc485ff8141')));
    $approvalPersonLeadership  = $this->AnswerWorkProgram->Person->PersonMessage->find('all', array('conditions' => array('message_type_id' => '61ae1bd6-9854-402a-a1b0-321085ff8141', 'PersonMessage.period_id' => $periodId, 'PersonMessage.ministry_id' => $ministryId), 'order' => array('PersonMessage.created' => 'DESC')));
    $approvalPersonSectorialist = $this->AnswerWorkProgram->Person->PersonMessage->find('all', array('conditions' => array('message_type_id' => '0833e8fa-4ee6-11ed-9a30-005056966c5d', 'PersonMessage.period_id' => $periodId, 'PersonMessage.ministry_id' => $ministryId), 'order' => array('PersonMessage.created' => 'DESC')));

    $workPrograms1 = $this->AnswerWorkProgram->WorkProgram->find('all', array(
        'conditions' => array('WorkProgram.section_id' => '6183cbec-f9a8-406c-996f-391085ff8141', 'AnswerWorkProgram.period_id' => $periodId, 'AnswerWorkProgram.person_id' => $personId),
        'joins' => array(array('alias' => 'AnswerWorkProgram','table' => 'answer_work_programs','type' => 'LEFT','conditions' => array('WorkProgram.id = AnswerWorkProgram.work_program_id'))),
        'fields' => array('*'),'order' => array('WorkProgram.order' => 'ASC'),'limit' => 2
    ));

    $workPrograms2 = $this->AnswerWorkProgram->find('all', array(
        'conditions' => array('WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141','AnswerWorkProgram.period_id' => $periodId,'AnswerWorkProgram.person_id' => $personId),
        'joins' => array(array('alias' => 'Section','table' => 'sections','type' => 'LEFT','conditions' => array('Section.id = WorkProgram.section_id'))),
        'fields' => array('*'),'order' => array('WorkProgram.order' => 'ASC')
    ));

    $workPrograms3_1 = $this->AnswerWorkProgram->WorkProgram->find('all', array(
        'conditions' => array('WorkProgram.section_id' => '6183de04-94c4-4f29-8f5d-391085ff8141'),
        'joins' => array(array('alias' => 'AnswerWorkProgram','table' => 'answer_work_programs','type' => 'LEFT','conditions' => array('WorkProgram.id = AnswerWorkProgram.work_program_id','AnswerWorkProgram.person_id' => $personId,'AnswerWorkProgram.period_id' => $periodId))),
        'fields' => array('*'),'order' => array('AnswerWorkProgram.section' => 'ASC', 'WorkProgram.order' => 'ASC')
    ));

    $workPrograms3_2 = $this->AnswerWorkProgram->WorkProgram->find('all', array(
        'conditions' => array('WorkProgram.section_id' => '6183df7f-5ef8-4e4c-a45d-391085ff8141'),
        'joins' => array(array('alias' => 'AnswerWorkProgram','table' => 'answer_work_programs','type' => 'LEFT','conditions' => array('WorkProgram.id = AnswerWorkProgram.work_program_id','AnswerWorkProgram.person_id' => $personId,'AnswerWorkProgram.period_id' => $periodId))),
        'fields' => array('*'),'order' => array('AnswerWorkProgram.section' => 'ASC', 'WorkProgram.order' => 'ASC')
    ));

    $workPrograms4 = $this->AnswerWorkProgram->find('all', array('conditions' => array('WorkProgram.section_id' => '64068030-5290-45ce-a391-18b83438719f', 'person_id' => $personId, 'period_id' => $periodId),'order' => array('WorkProgram.order' => 'ASC')));

    $workPrograms5 = $this->AnswerWorkProgram->find('all', array('conditions' => array('AnswerWorkProgram.period_id' => $periodId,'AnswerWorkProgram.person_id' => $personId,'AnswerWorkProgram.work_program_id' => '61f82722-3a68-4874-9307-1cc485ff8141'),'order' => array('AnswerWorkProgram.modified' => 'DESC'),'group' => ('AnswerWorkProgram.section')));
    $workPrograms6 = $this->AnswerWorkProgram->WorkProgram->find('all', array('conditions' => array('WorkProgram.id' => '61f82722-3a68-4874-9307-1cc485ff8141'),'joins' => array(array('alias' => 'AnswerWorkProgram','table' => 'answer_work_programs','type' => 'LEFT','conditions' => array('AnswerWorkProgram.work_program_id = WorkProgram.id','AnswerWorkProgram.person_id' => $personId,'AnswerWorkProgram.period_id' => $periodId))),'fields' => array('*'),'order' => array('WorkProgram.order' => 'ASC')));

    $results = Set::combine($workPrograms5, '{n}.AnswerWorkProgram.id', '{n}', '{n}.AnswerWorkProgram.section');
    $indicators = Set::combine($workPrograms6, '{n}.AnswerWorkProgram.section', '{n}.AnswerWorkProgram.answer');
    $measures = $this->AnswerWorkProgram->find('list', array('fields' => array('section', 'answer'), 'conditions' => array('work_program_id' => '6189350c-e8e4-4f0f-a2e2-25fc85ff8141', 'person_id' => $personId, 'period_id' => $periodId)));
    $section = intval($this->AnswerWorkProgram->field('MAX(section)', array('person_id' => $personId, 'period_id' => $periodId)));
    $options = array('action' => 'Acción', 'indicator' => 'Indicador');

    $this->set(compact(
        'periods', 'people', 'workPrograms1', 'workPrograms2', 'workPrograms3_1', 'workPrograms3_2',
        'dataMinistry', 'measures', 'section', 'options', 'personLeadership', 'personPMG',
        'approvalPersonPMG', 'approvalPersonLeadership', 'period', 'approvalPersonSectorialist',
        'workPrograms4', 'results', 'periodId', 'personId', 'ministry', 'indicators'
    ));

    // 🔽 FORZAR LA DESCARGA DEL HTML COMO .PDF (aunque no sea PDF real)
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="programa_trabajo_genero.pdf"');
    echo $this->render('/AnswerWorkPrograms/new_pdf'); // Usa tu vista original
    exit;
}


    /**
     * pmg_indicator method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function pmg_indicator($section = null, $val = null, $ministryId = null)
    {

        $this->autoRender = false;

        if ($this->Session->read('Auth.User.group_id') == 3) :
            $personId = $this->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
        else :
            $personId = $this->Session->read('Auth.User.Person.id');
        endif;

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));
        $id = $this->AnswerWorkProgram->field('id', array('person_id' => $personId, 'period_id' => $periodId, 'work_program_id' => '633afbd1-f600-4f6f-8119-3fe83438719f', 'section' => $section)); //debug($id);

        $data['id'] = $id;
        $data['person_id'] = $personId;
        $data['period_id'] = $periodId;
        $data['work_program_id'] = '633afbd1-f600-4f6f-8119-3fe83438719f'; // Indicador PMG
        $data['answer'] = $val;
        $data['section'] = $section; //debug($data);

        $this->AnswerWorkProgram->save($data); //debug($this->AnswerWorkProgram->validationErrors);

    }

    /**
     * valued_checkbox method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function valued_checkbox($section = null, $id = null)
    {

        $personId = $this->AnswerWorkProgram->field('person_id', array('id' => $id));
        $periodId = $this->AnswerWorkProgram->field('period_id', array('id' => $id));

        $query = $this->AnswerWorkProgram->field('answer', array('person_id' => $personId, 'period_id' => $periodId, 'work_program_id' => '633afbd1-f600-4f6f-8119-3fe83438719f', 'section' => $section));

        $valued = (is_null($query)) ? false : (($query == 'true') ? true : false);

        return $valued;
    }

    /**
     * description_measure method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function description_measure($type = null, $personId = null, $periodId = null, $section = null)
    {

        $sectionId = ($type == 'action') ? '6183de04-94c4-4f29-8f5d-391085ff8141' : '6183df7f-5ef8-4e4c-a45d-391085ff8141';

        $data = $this->AnswerWorkProgram->find(
            'all',
            array(
                'conditions' => array(
                    'person_id' => $personId,
                    'period_id' => $periodId,
                    'WorkProgram.section_id' => $sectionId,
                    'section' => $section
                ),
                'order' => array('WorkProgram.order' => 'ASC')
            )
        );

        return $data;
    }

    /**
     * report_one method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function report_one()
    {

        $this->loadModel('Ministry');

        $period = $this->Session->read('Auth.User.period');
        $periodName = $period;
        $totalMinistries = $this->Ministry->find('count', array('conditions' => array('Ministry.parent_id' => NULL))); //debug($totalMinistries);
        $totalServices = $this->Ministry->find('count', array('conditions' => array('Ministry.parent_id IS NOT NULL')));
        $totalCentral = $this->Ministry->find('count', array('conditions' => array('Ministry.parent_id IS NOT NULL', 'Ministry.regional' => 0)));
        $totalRegional = $this->Ministry->find('count', array('conditions' => array('Ministry.parent_id IS NOT NULL', 'Ministry.regional' => 1)));
        $ministryId = $ministryId = $this->Session->read('Auth.User.Person.ministry_id');

        $ministries = $this->Ministry->find('all');

        $this->set(compact('periodName', 'totalMinistries', 'totalServices', 'totalCentral', 'totalRegional', 'ministries', 'ministryId'));
    }

    /**
     * report_one_excel method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function report_one_excel()
    {

        $this->layout = false;

        $this->loadModel('Ministry');

        $period = $this->Session->read('Auth.User.period');
        $periodName = $period;
        $totalMinistries = $this->Ministry->find('count', array('conditions' => array('Ministry.parent_id' => NULL))); //debug($totalMinistries);
        $totalServices = $this->Ministry->find('count', array('conditions' => array('Ministry.parent_id IS NOT NULL')));
        $totalCentral = $this->Ministry->find('count', array('conditions' => array('Ministry.parent_id IS NOT NULL', 'Ministry.regional' => 0)));
        $totalRegional = $this->Ministry->find('count', array('conditions' => array('Ministry.parent_id IS NOT NULL', 'Ministry.regional' => 1)));

        $ministries = $this->Ministry->find('all');

        $this->set(compact('periodName', 'totalMinistries', 'totalServices', 'totalCentral', 'totalRegional', 'ministries'));
    }

    /**
     * report_one method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function report_two()
    {

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));
        $periodName = $period;
        $ministryId = $this->Session->read('Auth.User.Person.ministry_id');

        if ($this->request->is('post')) { //debug($this->request->data); exit;

            $option = $this->request->data['Type']['options'];

            if ($option === 'pmg') {
                $workPrograms = $this->AnswerWorkProgram->find('all', array(
                    'conditions' => array(
                        'WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141',
                        'type_question_id' => '6183cba6-12b4-4547-a846-391085ff8141',
                        'period_id' => $periodId,
                        'answer' => 1,
                    ),
                    'fields' => array('*', 'COUNT(answer) as count'),
                    'order' => array('WorkProgram.order' => 'ASC'),
                    'group' => array('work_program_id')
                )); //debug($workPrograms);   
            } elseif ($option === 'other') {
                $workPrograms = $this->AnswerWorkProgram->find('all', array(
                    'conditions' => array(
                        'WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141',
                        'type_question_id' => '62559685-e228-4f9e-abb3-48580a220051',
                        'period_id' => $periodId,
                        'answer' => 1,
                        'section IS NOT NULL'
                    ),
                    'fields' => array('*', 'COUNT(answer) as count'),
                    'order' => array('WorkProgram.order' => 'ASC'),
                    'group' => array('section')
                )); //debug($workPrograms);
            } else {
                $workPrograms = $this->AnswerWorkProgram->find('all', array(
                    'conditions' => array(
                        'WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141',
                        'period_id' => $periodId,
                        'answer' => 1,
                    ),
                    'fields' => array('*', 'COUNT(answer) as count'),
                    'order' => array('WorkProgram.order' => 'ASC'),
                    'group' => array('WorkProgram.question')
                )); //debug($workPrograms);
            }
        } else {
            $workPrograms = null;
        }

        $options = array('pmg' => 'PMG', 'other' => 'Otras', 'total' => 'Total Programa');

        $this->set(compact('workPrograms', 'periodName', 'ministryId', 'options'));
    }

    /**
     * report_one_excel method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function report_two_excel($pmg = null)
    {

        $this->layout = false;

        $this->loadModel('Ministry');

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));
        $periodName = $period;

        $workPrograms = $this->AnswerWorkProgram->find('all', array(
            'conditions' => array(
                'WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141',
                'period_id' => $periodId,
                'answer' => 1,
                'section IS NOT NULL'
            ),
            'joins' => array(
                array(
                    'alias' => 'Section',
                    'table' => 'sections',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'Section.id = WorkProgram.section_id'
                    ),
                )
            ),
            'fields' => array('*', 'COUNT(answer) as count'),
            'order' => array('WorkProgram.order' => 'ASC'),
            'group' => array('section')
        )); //debug($workPrograms); exit;

        $ministries = $this->Ministry->find('list', array('conditions' => array('Ministry.parent_id IS NOT NULL')));
        $measures = Hash::combine($workPrograms, '{n}.AnswerWorkProgram.section', '{n}.WorkProgram.question');  //debug($measures); exit;

        $this->set(compact('periodName', 'workPrograms', 'measures', 'ministries', 'pmg'));
    }

    /**
     * report_one_excel method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function report_three_excel($title = null)
    {

        $this->layout = false;

        $this->loadModel('Ministry');

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));
        $periodName = $period;

        $workPrograms = $this->AnswerWorkProgram->find('all', array(
            'conditions' => array(
                'WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141',
                'period_id' => $periodId,
                'answer' => 1,
                'section IS NOT NULL'
            ),
            'joins' => array(
                array(
                    'alias' => 'Section',
                    'table' => 'sections',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'Section.id = WorkProgram.section_id'
                    ),
                )
            ),
            'fields' => array('*', 'COUNT(answer) as count'),
            'order' => array('WorkProgram.order' => 'ASC'),
            'group' => array('section')
        )); //debug($workPrograms); exit;

        $ministries = $this->Ministry->find('all', array('conditions' => array('Ministry.parent_id IS NULL'))); //debug($ministries);
        $measures = Hash::combine($workPrograms, '{n}.AnswerWorkProgram.section', '{n}.WorkProgram.question');  //debug($measures);

        $this->set(compact('periodName', 'workPrograms', 'measures', 'ministries', 'title'));
    }

    /**
     * report_four method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function report_four()
    {

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));
        $periodName = $period;
        $ministryId = $ministryId = $this->Session->read('Auth.User.Person.ministry_id');

        $measures = $this->AnswerWorkProgram->find('all', array('conditions' => array('period_id' => $periodId, 'answer' => 1, 'type_question_id' => '62559685-e228-4f9e-abb3-48580a220051'), 'order' => array('Person.ministry_id' => 'ASC'))); //debug($measures); exit;

        foreach ($measures as $measure) :
            $measuresByServices[$measure['Person']['ministry_id']][] = $measure['AnswerWorkProgram']['id'];
        endforeach; //debug($measuresByServices); exit;

        $ministries = $this->AnswerWorkProgram->Person->Ministry->find('all', array('conditions' => array('Ministry.parent_id IS NOT NULL'))); //debug($ministries);

        $this->set(compact('measuresByServices', 'periodName', 'ministryId', 'ministries'));
    }

    /**
     * report_four_excel method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function report_four_excel()
    {

        $this->layout = false;

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));
        $periodName = $period;

        $measures = $this->AnswerWorkProgram->find('all', array('conditions' => array('period_id' => $periodId, 'answer' => 1, 'type_question_id' => '62559685-e228-4f9e-abb3-48580a220051'), 'order' => array('Person.ministry_id' => 'ASC'))); //debug($measures); exit;

        foreach ($measures as $measure) :
            $measuresByServices[$measure['Person']['ministry_id']][] = $measure['AnswerWorkProgram']['id'];
        endforeach; //debug($measuresByServices); exit;

        $ministries = $this->AnswerWorkProgram->Person->Ministry->find('all', array('conditions' => array('Ministry.parent_id IS NOT NULL'))); //debug($ministries);

        $this->set(compact('measuresByServices', 'periodName', 'ministries'));
    }

    /**
     * info method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function info($op = null, $section = null, $personId = null, $periodId = null)
    {

        if($op == '1'):
            $data = $this->AnswerWorkProgram->find(
                'all',
                array(
                    'contain' => array(),
                    'conditions' => array(
                        'AnswerWorkProgram.period_id' => $periodId,
                        'AnswerWorkProgram.person_id' => $personId,
                        'AND' => array(
                            'OR' => array(
                                    array('AnswerWorkProgram.section LIKE' => $section.'.%')
                                )
                            ),
                        'AnswerWorkProgram.work_program_id' => '61f82722-3a68-4874-9307-1cc485ff8141'
                    ),
                    'order' => array('AnswerWorkProgram.section' => 'ASC'),
                )
            ); //debug($data); exit;
        elseif($op == '2'):
            $data = $this->AnswerWorkProgram->WorkProgram->find('list', array('fields' => array('order', 'question'), 'conditions' => array('section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141', 'type_question_id' => '62559685-e228-4f9e-abb3-48580a220051'))); //debug($data); exit;
        elseif($op == '3'):

            $num1 = ($section * 2) - 1;
            $num2 = ($section * 2);

            $data = $this->AnswerWorkProgram->find('all', array(
                'conditions' => array(
                    'WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141', 
                    'person_id' => $personId, 
                    'period_id' => $periodId,
                    'AND' => array(
                        'OR' => array(
                            array('WorkProgram.order' => $num1),
                            array('WorkProgram.order' => $num2)
                        )
                    )
                ),
                'joins' => array(
                    array(
                        'alias' => 'Section',
                        'table' => 'sections',
                        'type' => 'LEFT',
                        'conditions' => array(
                            'Section.id = WorkProgram.section_id'
                        ),
                    )
                ),
                'fields' => array('*'),
                'order' => array('WorkProgram.order' => 'ASC')
            )); //debug($data); exit;
        endif; 

        return $data;
    }

    /**
     * report_five method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */

    public function report_five()
    {
        $this->loadModel('Ministry');

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));

        $ministries = $this->Ministry->find('all', array('contain' => array('Parent', 'Person' => array('conditions' => array('charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'))), 'conditions' => array('Ministry.parent_id IS NOT NULL'))); //debug($ministries); exit;

        $this->set(compact('ministries', 'periodId', 'period'));
        
    }

    /**
     * report_five_excel method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */

     public function report_five_excel()
     {
        $this->layout = false;
        $this->loadModel('Ministry');
 
        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));
 
        $ministries = $this->Ministry->find('all', array('contain' => array('Person' => array('conditions' => array('charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'))), 'conditions' => array('Ministry.parent_id IS NOT NULL'))); //debug($ministries); exit;
 
        $this->set(compact('ministries', 'periodId', 'period'));
         
     }


    /**
     * report_one_excel method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function measure($section = null, $ministryId = null, $pmg = null)
    {

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));
        $personId = $this->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));

        $measureValue = $this->AnswerWorkProgram->find('first', array(
            'conditions' => array(
                'WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141',
                'period_id' => $periodId,
                'person_id' => $personId,
                'section' => $section,
                'section IS NOT NULL'
            ),
            'joins' => array(
                array(
                    'alias' => 'Section',
                    'table' => 'sections',
                    'type' => 'LEFT',
                    'conditions' => array(
                        'Section.id = WorkProgram.section_id'
                    ),
                )
            ),
            'fields' => array('*')
        )); //debug($measureValue); //exit;

        $measureNextId = $this->AnswerWorkProgram->WorkProgram->field('id', array('section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141', 'order' => @$measureValue['WorkProgram']['order'] + 1)); //debug($measureNextId);
        $valuePMG = $this->AnswerWorkProgram->find('first', array('conditions' => array('WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141', 'period_id' => $periodId, 'person_id' => $personId, 'section' => NULL, 'work_program_id' => $measureNextId))); //debug($valuePMG); exit;

        $value = ($pmg) ? @$valuePMG['AnswerWorkProgram']['answer'] : @$measureValue['AnswerWorkProgram']['answer'];

        return $value;
    }

    /**
     * find_field methodm
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function find_field($section = null, $personId = null, $periodId = null, $field = null)
    {

        if ($field === 'number') :
            $field = $this->AnswerWorkProgram->field('answer', array('person_id' => $personId, 'period_id' => $periodId, 'section' => $section, 'work_program_id' => '6183decb-995c-40fb-9485-391085ff8141'));
            $field = (!empty($field)) ? $field : $this->AnswerWorkProgram->field('answer', array('person_id' => $personId, 'period_id' => $periodId, 'section' => $section, 'work_program_id' => '6183dfe0-5d70-49f8-9c24-391085ff8141'));
        elseif ($field === 'name') :
            $field = $this->AnswerWorkProgram->field('answer', array('person_id' => $personId, 'period_id' => $periodId, 'section' => $section, 'work_program_id' => '6183ded3-15ac-413d-82b7-391085ff8141'));
            $field = (!empty($field)) ? $field : $this->AnswerWorkProgram->field('answer', array('person_id' => $personId, 'period_id' => $periodId, 'section' => $section, 'work_program_id' => '6183dfed-ccfc-48b4-a0fd-391085ff8141'));
            $field = (!empty($field)) ? $field : $this->AnswerWorkProgram->field('answer', array('person_id' => $personId, 'period_id' => $periodId, 'section' => $section, 'work_program_id' => '6183dca5-3f6c-4c5e-a571-391085ff8141'));
        elseif ($field === 'clone_name') :
            $field = $this->AnswerWorkProgram->field('answer', array('person_id' => $personId, 'period_id' => $periodId, 'section' => $section, 'work_program_id' => '6183dca5-3f6c-4c5e-a571-391085ff8141'));
        else :
            $field = 'sin información';
        endif;

        return $field;
    }

    /**
     * upload_excel method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function upload_excel()
    {

        $name = null;
        $excel = null;
        $personId = null;
        $periodId = null;

        if ($this->request->is('post') || $this->request->is('put')) {

            if (!empty($this->request->data['Attachment'])) : //debug($this->request->data); exit;
                $ministryId = $this->request->data['Attachment']['ministry'];
                $period = $this->request->data['Attachment']['year']['year'];
                $name = $ministryId . '_' . $period . '.xls';
                $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));
                $data = $this->request->data['Attachment']['data'];
                $personId = $this->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));

                $workPrograms = $this->AnswerWorkProgram->find('first', array(
                    'conditions' => array('WorkProgram.section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141', 'person_id' => $personId, 'period_id' => $periodId)
                )); //debug($workPrograms); exit;

                if ($workPrograms) :
                    $this->Session->setFlash(__('Este servicio, ya tiene registros asociados para el periodo seleccionado.'), 'flash/error');
                endif;

                if (($name) and empty($workPrograms)) :
                    move_uploaded_file($data['tmp_name'], '../webroot/excel/' . $name);

                    $dataExcel = new Spreadsheet_Excel_Reader('excel/' . $name, true);
                    $excel = @$dataExcel->dump(true, true);

                endif;
            else : //debug($this->request->data); exit;
                $this->AnswerWorkProgram->create();
                if ($this->AnswerWorkProgram->saveAll($this->request->data['AnswerWorkProgram'])) {
                    $this->Session->setFlash(__('Las medidas han sido agregadas correctamentes.'), 'flash/success');
                } else {
                    $this->Session->setFlash(__('Las medidas no se han guardado. Por favor, inténtelo nuevamente.'), 'flash/error');
                }
            endif;
        }

        $maxPeriod = $this->AnswerWorkProgram->Period->field('name', array('opening' => 1));
        $ministries = $this->AnswerWorkProgram->Person->Ministry->find('list', array('conditions' => array('Ministry.parent_id <>' => NULL), 'order' => array('name' => 'ASC'))); //debug($totalMinistries);

        $workPrograms = $this->AnswerWorkProgram->WorkProgram->find('all', array('conditions' => array('section_id' => '6183cc0e-7548-4a8c-87df-391085ff8141')));
        $workPrograms2 = $this->AnswerWorkProgram->WorkProgram->find('all', array('conditions' => array('section_id' => '6183cc6d-2ec0-4972-b4f9-391085ff8141'), 'order' => array('WorkProgram.created' => 'ASC')));

        $measuresAll = $this->AnswerWorkProgram->find('all', array('conditions' => array('WorkProgram.type_question_id' => '62559685-e228-4f9e-abb3-48580a220051', 'section <>' => 'NULL'))); //debug($measuresAll);
        $measures = Hash::combine($measuresAll, '{n}.WorkProgram.question', '{n}.WorkProgram.question');
        $measuresSection = Hash::combine($measuresAll, '{n}.AnswerWorkProgram.section', '{n}.WorkProgram.question');

        $options = array('action' => 'Acción', 'indicator' => 'Indicador');
        $openings = $this->active;

        $this->set(compact('maxPeriod', 'ministries', 'excel', 'workPrograms', 'personId', 'periodId', 'openings', 'workPrograms2', 'measures', 'measuresSection', 'options'));
    }

    /**
     * summary method
     *
     * @throws NotFoundException
     * @param string $id
     * @return void
     */
    public function summary($ministryId = null)
    {

        $period = $this->Session->read('Auth.User.period');
        $periodId = $this->AnswerWorkProgram->Period->field('id', array('name' => $period));

        if ($this->Session->read('Auth.User.group_id') == 3) :
            $personId = $this->AnswerWorkProgram->Person->field('id', array('ministry_id' => $ministryId, 'charge_id' => '61829092-a0ac-4528-bd7e-391085ff8141'));
        else :
            $personId = $this->Session->read('Auth.User.Person.id');
        endif;

        if ($this->request->is('post')) { //debug($this->request->data); exit;
            if ($this->AnswerWorkProgram->saveAll($this->request->data['AnswerWorkProgram'])) {

                $this->Session->setFlash(__('Las medidas han sido actualizadas.'), 'flash/success');
                $this->redirect(array('action' => 'section_two_edit', $ministryId));
            } else {
                $this->Session->setFlash(__('Las medidas no se han actualizado. Por favor, inténtelo nuevamente'), 'flash/error');
            }
        } else {
            $workPrograms = $this->AnswerWorkProgram->find('all', array(
                'conditions' => array('WorkProgram.section_id' => '64068030-5290-45ce-a391-18b83438719f', 'person_id' => $personId, 'period_id' => $periodId),
                //'fields' => array('*'),
                'order' => array('WorkProgram.order' => 'ASC')
            )); //debug($workPrograms); exit;

            $workPrograms = (!empty($workPrograms)) ?  $workPrograms : $this->AnswerWorkProgram->WorkProgram->find('all', array(
                'conditions' => array('WorkProgram.section_id' => '64068030-5290-45ce-a391-18b83438719f'),
                'order' => array('WorkProgram.order' => 'ASC')
            )); //debug($workPrograms); exit;
        }

        $this->set(compact('periodId', 'personId', 'people', 'workPrograms', 'ministryId'));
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
        $this->Auth->allow('report_five', 'report_five_excel', 'info', 'find_field', 'valued_checkbox','section_two_edit','descargar_pdf');
    }
}
