<?php
App::uses('AppModel', 'Model');
/**
 * FormProgress Model
 *
 * @property Progress $Progress
 * @property AnswerWorkProgram $AnswerWorkProgram
 */
class FormProgress extends AppModel {

/**
 * Use table
 *
 * @var mixed False or table name
 */
	public $useTable = 'form_progress';

/**
 * Display field
 *
 * @var string
 */
	public $displayField = 'name';

/**
 * Validation rules
 *
 * @var array
 */
	public $validate = array(
		'progress_id' => array(
			'uuid' => array(
				'rule' => array('uuid'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'answer_work_program_id' => array(
			'uuid' => array(
				'rule' => array('uuid'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'name' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
	);

	// The Associations below have been created with all possible keys, those that are not needed can be removed

/**
 * belongsTo associations
 *
 * @var array
 */
	public $belongsTo = array(
		'Progress' => array(
			'className' => 'Progress',
			'foreignKey' => 'progress_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		),
		'AnswerWorkProgram' => array(
			'className' => 'AnswerWorkProgram',
			'foreignKey' => 'answer_work_program_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);
}
