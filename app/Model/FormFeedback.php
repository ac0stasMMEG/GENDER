<?php
App::uses('AppModel', 'Model');
/**
 * FormFeedback Model
 *
 * @property Feedback $Feedback
 * @property AnswerWorkProgram $AnswerWorkProgram
 */
class FormFeedback extends AppModel {

    public $actsAs = array('Containable');
    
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
		'feedback_id' => array(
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
		)
	);

	// The Associations below have been created with all possible keys, those that are not needed can be removed

/**
 * belongsTo associations
 *
 * @var array
 */
	public $belongsTo = array(
		'Feedback' => array(
			'className' => 'Feedback',
			'foreignKey' => 'feedback_id',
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
