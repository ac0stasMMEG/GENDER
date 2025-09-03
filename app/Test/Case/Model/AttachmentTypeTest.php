<?php
App::uses('AttachmentType', 'Model');

/**
 * AttachmentType Test Case
 */
class AttachmentTypeTest extends CakeTestCase {

/**
 * Fixtures
 *
 * @var array
 */
	public $fixtures = array(
		'app.attachment_type',
		'app.attachment'
	);

/**
 * setUp method
 *
 * @return void
 */
	public function setUp() {
		parent::setUp();
		$this->AttachmentType = ClassRegistry::init('AttachmentType');
	}

/**
 * tearDown method
 *
 * @return void
 */
	public function tearDown() {
		unset($this->AttachmentType);

		parent::tearDown();
	}

}
