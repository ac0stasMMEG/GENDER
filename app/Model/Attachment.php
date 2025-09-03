<?php
App::uses('AppModel', 'Model');
/**
 * Attachment Model
 *
 * @property PersonMessage $PersonMessage
 * @property AttachmentType $AttachmentType
 */
class Attachment extends AppModel {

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
		'person_message_id' => array(
			'uuid' => array(
				'rule' => array('uuid'),
				//'message' => 'Your custom message here',
				//'allowEmpty' => false,
				//'required' => false,
				//'last' => false, // Stop validation after this rule
				//'on' => 'create', // Limit validation to 'create' or 'update' operations
			),
		),
		'attachment_type_id' => array(
			'uuid' => array(
				'rule' => array('uuid'),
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
		'PersonMessage' => array(
			'className' => 'PersonMessage',
			'foreignKey' => 'person_message_id',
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
		),
		'AttachmentType' => array(
			'className' => 'AttachmentType',
			'foreignKey' => 'attachment_type_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);
}
