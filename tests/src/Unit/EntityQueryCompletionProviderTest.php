<?php

declare(strict_types=1);

namespace Drupal\Tests\mcp_server_examples\Unit;

use Drupal\Core\Entity\EntityFieldManagerInterface;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityReferenceSelection\SelectionInterface;
use Drupal\Core\Entity\EntityReferenceSelection\SelectionPluginManagerInterface;
use Drupal\Core\Entity\EntityStorageInterface;
use Drupal\Core\Entity\EntityTypeBundleInfoInterface;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Field\FieldDefinitionInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\mcp_server\Definition\ArgumentCompletionProviderDefinition;
use Drupal\mcp_server_examples\Plugin\ArgumentCompletionProvider\EntityQueryCompletionProvider;
use Drupal\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests entity query completion behavior.
 *
 * @group mcp_server_examples
 */
#[Group('mcp_server_examples')]
final class EntityQueryCompletionProviderTest extends UnitTestCase {

  /**
   * Exact ID matching preserves non-numeric entity IDs.
   */
  public function testStringEntityIdCondition(): void {
    $entity_type = $this->createMock(EntityTypeInterface::class);
    $entity_type->method('getKey')->willReturnMap([
      ['label', 'name'],
      ['id', 'id'],
    ]);

    $entity_id = '550e8400-e29b-41d4-a716-446655440000';
    $entity = $this->createMock(EntityInterface::class);
    $entity->method('id')->willReturn($entity_id);
    $entity->method('label')->willReturn('Example entity');
    $entity->method('access')->willReturn(TRUE);
    $entity->method('bundle')->willReturn('example');

    $storage = $this->createMock(EntityStorageInterface::class);
    $storage->expects($this->once())
      ->method('loadMultiple')
      ->with([$entity_id])
      ->willReturn([$entity_id => $entity]);

    $entity_type_manager = $this->createMock(EntityTypeManagerInterface::class);
    $entity_type_manager->method('getDefinition')->willReturn($entity_type);
    $entity_type_manager->method('getStorage')->willReturn($storage);

    $selection = $this->createMock(SelectionInterface::class);
    $selection->expects($this->once())
      ->method('getReferenceableEntities')
      ->with($entity_id, 'CONTAINS', 10)
      ->willReturn([]);

    $selection_manager = $this->createMock(
      SelectionPluginManagerInterface::class,
    );
    $selection_manager->method('getPluginId')
      ->with('example', 'default')
      ->willReturn('default:example');
    $selection_manager->method('createInstance')
      ->with('default:example', [
        'target_type' => 'example',
        'target_bundles' => NULL,
      ])
      ->willReturn($selection);

    $id_field = $this->createMock(FieldDefinitionInterface::class);
    $id_field->method('getType')->willReturn('uuid');
    $entity_field_manager = $this->createMock(
      EntityFieldManagerInterface::class,
    );
    $entity_field_manager->method('getBaseFieldDefinitions')
      ->with('example')
      ->willReturn(['id' => $id_field]);

    $definition = new ArgumentCompletionProviderDefinition(
      'entity_query',
      new TranslatableMarkup('Entity query'),
      new TranslatableMarkup('Entity query completions'),
    );
    $provider = new EntityQueryCompletionProvider(
      [],
      'entity_query',
      $definition,
      $entity_type_manager,
      $this->createMock(EntityTypeBundleInfoInterface::class),
      $selection_manager,
      $entity_field_manager,
    );

    $this->assertSame([
      "Example entity ($entity_id)",
    ], $provider->getCompletions($entity_id, [
      'entity_type' => 'example',
      'result_format' => EntityQueryCompletionProvider::RESULT_FORMAT_LABEL_AND_ID,
    ]));
  }

}
