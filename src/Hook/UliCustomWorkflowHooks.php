<?php

namespace Drupal\uli_custom_workflow\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;

/**
 * Hook implementations for uli_custom_workflow.
 */
class UliCustomWorkflowHooks
{
    /**
     * Implements hook_form_alter().
     */
    #[Hook('form_alter')]
    public function formAlter(&$form, \Drupal\Core\Form\FormStateInterface $form_state, $form_id)
    {
        uli_custom_workflow()->hookFormAlter($form, $form_state, $form_id);
    }
}
