<?php
App::uses('AppModel', 'Model');
/**
 * TypeQuestion Model
 *
 * @property WorkProgram $WorkProgram
 */
class TypeQuestion extends AppModel {

/**
 * Display field
 *
 * @var string
 */
	public $displayField = 'name';


	// The Associations below have been created with all possible keys, those that are not needed can be removed

/**
 * hasMany associations
 *
 * @var array
 */
	public $hasMany = array(
		'WorkProgram' => array(
			'className' => 'WorkProgram',
			'foreignKey' => 'type_question_id',
			'dependent' => false,
			'conditions' => '',
			'fields' => '',
			'order' => '',
			'limit' => '',
			'offset' => '',
			'exclusive' => '',
			'finderQuery' => '',
			'counterQuery' => ''
		)
	);

}
