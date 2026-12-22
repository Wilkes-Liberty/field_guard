<?php

declare(strict_types=1);

namespace Drupal\Tests\field_guard\Kernel;

use Drupal\Core\Cache\CacheableDependencyInterface;
use Drupal\entity_test\Entity\EntityTest;
use Drupal\field\Entity\FieldConfig;
use Drupal\field\Entity\FieldStorageConfig;
use Drupal\field_guard\FieldAccess;
use Drupal\KernelTests\KernelTestBase;
use Drupal\Tests\user\Traits\UserCreationTrait;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Proves the deny holds for every principal it is supposed to hold against.
 *
 * @group field_guard
 *
 * @runTestsInSeparateProcesses
 */
#[Group('field_guard')]
#[RunTestsInSeparateProcesses]
#[CoversClass(FieldAccess::class)]
final class FieldAccessTest extends KernelTestBase {

  use UserCreationTrait;

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'field',
    'entity_test',
    'field_guard',
    'field_guard_test',
  ];

  /**
   * The entity under test.
   */
  private EntityTest $entity;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();

    $this->installEntitySchema('user');
    $this->installEntitySchema('entity_test');
    $this->installConfig(['field_guard']);

    FieldStorageConfig::create([
      'field_name' => 'field_evidence_date',
      'entity_type' => 'entity_test',
      'type' => 'string',
    ])->save();
    FieldConfig::create([
      'field_name' => 'field_evidence_date',
      'entity_type' => 'entity_test',
      'bundle' => 'entity_test',
      'label' => 'Evidence date',
    ])->save();

    FieldStorageConfig::create([
      'field_name' => 'field_open',
      'entity_type' => 'entity_test',
      'type' => 'string',
    ])->save();
    FieldConfig::create([
      'field_name' => 'field_open',
      'entity_type' => 'entity_test',
      'bundle' => 'entity_test',
      'label' => 'Not protected',
    ])->save();

    $this->config('field_guard.settings')
      ->set('protected', [
        'entity_test' => [
          'entity_test' => [
            'field_evidence_date' => [
              'view' => 'view guarded field',
              'edit' => 'edit guarded field',
            ],
          ],
        ],
      ])
      ->save();

    // User 1 is created first and reserved: SuperUserAccessPolicy keys on it,
    // so it must not be handed to a test account by accident.
    $this->createUser([], 'root', TRUE);

    $this->entity = EntityTest::create([
      'name' => 'Subject record',
      'field_evidence_date' => '2026-08-01',
      'field_open' => 'public value',
    ]);
    $this->entity->save();
  }

  /**
   * An account without the permission is forbidden, not merely unlisted.
   */
  public function testUnprivilegedIsForbidden(): void {
    $account = $this->createUser();

    $result = $this->entity->get('field_evidence_date')->access('view', $account, TRUE);
    $this->assertTrue($result->isForbidden(), 'A user without the permission is forbidden.');
  }

  /**
   * An account holding the permission is not blocked by this module.
   */
  public function testPrivilegedIsNotForbidden(): void {
    $account = $this->createUser(['view guarded field']);

    $result = $this->entity->get('field_evidence_date')->access('view', $account, TRUE);
    $this->assertFalse($result->isForbidden(), 'The permission holder is not forbidden.');
  }

  /**
   * View and edit are separate grants.
   */
  public function testViewPermissionDoesNotGrantEdit(): void {
    $account = $this->createUser(['view guarded field']);

    $this->assertFalse(
      $this->entity->get('field_evidence_date')->access('view', $account, TRUE)->isForbidden(),
      'The viewer may read.',
    );
    $this->assertTrue(
      $this->entity->get('field_evidence_date')->access('edit', $account, TRUE)->isForbidden(),
      'The viewer may not write: edit needs its own grant.',
    );
  }

  /**
   * An unprotected field on the same bundle is untouched.
   *
   * Guards against the module over-reaching: it must deny only what the map
   * names.
   */
  public function testUnprotectedFieldIsUnaffected(): void {
    $account = $this->createUser();

    $this->assertFalse(
      $this->entity->get('field_open')->access('view', $account, TRUE)->isForbidden(),
      'A field absent from the map is not denied.',
    );
  }

  /**
   * An is_admin role does not bypass the deny. Intended.
   */
  public function testAdminRoleIsForbidden(): void {
    $account = $this->createUser([], 'admin-ish', TRUE);

    $result = $this->entity->get('field_evidence_date')->access('view', $account, TRUE);
    $this->assertTrue($result->isForbidden(), 'An is_admin role does not bypass the deny.');
  }

  /**
   * User 1 does not bypass the deny. Intended.
   *
   * SuperUserAccessPolicy grants uid 1 every permission, so any hasPermission()
   * check would pass.
   */
  public function testUidOneIsForbidden(): void {
    $root = $this->container->get('entity_type.manager')
      ->getStorage('user')
      ->load(1);
    $this->assertNotNull($root, 'uid 1 exists.');

    $result = $this->entity->get('field_evidence_date')->access('view', $root, TRUE);
    $this->assertTrue($result->isForbidden(), 'uid 1 does not bypass the deny.');
  }

  /**
   * An explicit grant on a non-admin role does let an admin account through.
   *
   * This is the escape hatch, and it is deliberate: an operator can grant
   * 'edit guarded field' to their own account on a named, non-admin role,
   * and that grant is a visible line in a config diff. What they cannot do is
   * inherit the access simply by being an administrator.
   */
  public function testExplicitGrantOnNonAdminRoleAllowsAdminAccount(): void {
    $account = $this->createUser([], 'admin-with-grant', TRUE);
    $role_id = $this->createRole(['view guarded field'], 'evidence_viewer');
    $account->addRole($role_id);
    $account->save();

    $result = $this->entity->get('field_evidence_date')->access('view', $account, TRUE);
    $this->assertFalse($result->isForbidden(), 'An explicit non-admin grant is honoured.');
  }

  /**
   * Base definitions still enforce the concrete entity's configured policy.
   */
  public function testBaseFieldWithoutTargetBundle(): void {
    $this->config('field_guard.settings')
      ->set('protected.entity_test.entity_test.name', [
        'view' => 'view guarded field',
        'edit' => 'edit guarded field',
      ])->save();
    $definition = $this->container->get('entity_field.manager')->getBaseFieldDefinitions('entity_test')['name'];
    $this->assertNull($definition->getTargetBundle());
    $items = $this->entity->get('name');
    $access = $this->container->get('field_guard.access');
    $unprivileged = $this->createUser();
    foreach (['view', 'edit'] as $operation) {
      $this->assertTrue($access->entityFieldAccess($operation, $definition, $unprivileged, $items)->isForbidden());
      $this->assertTrue($access->entityFieldAccess($operation, $definition, $unprivileged)->isForbidden());
    }
    $reader = $this->createUser(['view guarded field']);
    $this->assertTrue($access->entityFieldAccess('view', $definition, $reader, $items)->isNeutral());
    $this->assertTrue($access->entityFieldAccess('edit', $definition, $reader, $items)->isForbidden());
    $this->assertTrue($access->entityFieldAccess('view', $definition, $reader)->isForbidden());
    $this->config('field_guard.settings')->set('protected.entity_test.entity_test.name', [])->save();
    $this->assertTrue($access->entityFieldAccess('view', $definition, $unprivileged, $items)->isNeutral());
    $this->assertTrue($access->entityFieldAccess('view', $definition, $unprivileged)->isNeutral());
  }

  /**
   * Resolving a base-field bundle preserves the view-only subject exemption.
   */
  public function testOwnSubjectBaseFieldPolicy(): void {
    $owner = $this->createUser();
    $other = $this->createUser();
    $this->config('field_guard.settings')->set('protected.user.user.name', [
      'view' => 'view guarded field',
      'edit' => 'edit guarded field',
      'view_exempt_own_subject' => TRUE,
    ])->save();
    $definition = $this->container->get('entity_field.manager')->getBaseFieldDefinitions('user')['name'];
    $this->assertNull($definition->getTargetBundle());
    $access = $this->container->get('field_guard.access');
    $items = $owner->get('name');
    $this->assertTrue($access->entityFieldAccess('view', $definition, $owner, $items)->isNeutral());
    $this->assertTrue($access->entityFieldAccess('view', $definition, $other, $items)->isForbidden());
    $this->assertTrue($access->entityFieldAccess('edit', $definition, $owner, $items)->isForbidden());
    $this->assertTrue($access->entityFieldAccess('view', $definition, $owner)->isForbidden());
  }

  /**
   * The verdict varies by permission, so it must not be cached across users.
   */
  public function testResultIsCachedPerPermissions(): void {
    $account = $this->createUser();

    $result = $this->entity->get('field_evidence_date')->access('view', $account, TRUE);

    // AccessResultInterface does not declare getCacheContexts(); that lives on
    // CacheableDependencyInterface. Narrowing here keeps the assertion honest
    // about what the return contract actually guarantees.
    $this->assertInstanceOf(CacheableDependencyInterface::class, $result);
    $this->assertContains('user.permissions', $result->getCacheContexts());
  }

}
