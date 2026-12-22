<?php

declare(strict_types=1);

namespace Drupal\field_guard\Hook;

use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Field\FieldDefinitionInterface;
use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Session\AccountInterface;
use Drupal\field_guard\FieldAccess;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Hook implementations for Field Guard.
 */
final class FieldGuardHooks {

  public function __construct(
    #[Autowire(service: 'field_guard.access')]
    private readonly FieldAccess $access,
  ) {}

  /**
   * Implements hook_entity_field_access().
   */
  #[Hook('entity_field_access')]
  public function entityFieldAccess(
    string $operation,
    FieldDefinitionInterface $field_definition,
    AccountInterface $account,
    ?FieldItemListInterface $items = NULL,
  ): AccessResultInterface {
    return $this->access->entityFieldAccess(
      $operation,
      $field_definition,
      $account,
      $items,
    );
  }

}
