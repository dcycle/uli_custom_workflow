<?php

namespace Drupal\Tests\uli_custom_workflow\Unit;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\uli_custom_workflow\UliCustomWorkflow;

/**
 * Test UliCustomWorkflow.
 *
 * @group uli_custom_workflow
 */
#[Group('uli_custom_workflow')]
class UliCustomWorkflowTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(UliCustomWorkflow::class)
      // NULL = no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
