<?php

declare(strict_types=1);

namespace Drupal\mcp_server_examples\Plugin\ArgumentCompletionProvider;

use Drupal\Core\Entity\ContentEntityTypeInterface;
use Drupal\Core\Entity\EntityFieldManagerInterface;
use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityReferenceSelection\SelectionInterface;
use Drupal\Core\Entity\EntityReferenceSelection\SelectionPluginManagerInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Entity\EntityTypeBundleInfoInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\mcp_server\Attribute\ArgumentCompletionProvider;
use Drupal\mcp_server\Plugin\ArgumentCompletionProviderBase;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides entity autocomplete based on entity queries.
 *
 * This completion provider queries Drupal entities and returns configurable
 * completion values for matching entities. The provider supports:
 * - Filtering by entity type (node, user, taxonomy_term, media, etc.)
 * - Optional bundle filtering (e.g., article vs page for nodes)
 * - Search by entity label (partial match) or entity ID (exact match)
 * - Access control based on current user permissions
 * - Absolute canonical URLs or labels decorated with entity IDs
 * - Results limited to 10 items for performance.
 */
#[ArgumentCompletionProvider(
  id: 'entity_query',
  label: new TranslatableMarkup('Entity query'),
  description: new TranslatableMarkup('Queries Drupal entities by label or ID and returns configurable completion values.'),
)]
final class EntityQueryCompletionProvider extends ArgumentCompletionProviderBase {

  /**
   * Returns each entity's absolute canonical URL.
   */
  public const RESULT_FORMAT_CANONICAL_URL = 'canonical_url';

  /**
   * Returns each entity as "Label (ID)".
   */
  public const RESULT_FORMAT_LABEL_AND_ID = 'label_and_id';

  /**
   * Constructs a new EntityQueryCompletionProvider.
   *
   * @param array $configuration
   *   The plugin configuration.
   * @param string $plugin_id
   *   The plugin ID.
   * @param mixed $plugin_definition
   *   The plugin definition.
   * @param \Drupal\Core\Entity\EntityTypeManagerInterface $entityTypeManager
   *   The entity type manager.
   * @param \Drupal\Core\Entity\EntityTypeBundleInfoInterface $bundleInfo
   *   The bundle info service.
   * @param \Drupal\Core\Entity\EntityReferenceSelection\SelectionPluginManagerInterface $selectionManager
   *   The entity reference selection plugin manager.
   * @param \Drupal\Core\Entity\EntityFieldManagerInterface $entityFieldManager
   *   The entity field manager.
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly EntityTypeBundleInfoInterface $bundleInfo,
    private readonly SelectionPluginManagerInterface $selectionManager,
    private readonly EntityFieldManagerInterface $entityFieldManager,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): static {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('entity_type.manager'),
      $container->get('entity_type.bundle.info'),
      $container->get('plugin.manager.entity_reference_selection'),
      $container->get('entity_field.manager'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
      'entity_type' => '',
      'bundle' => '',
      'result_format' => self::RESULT_FORMAT_CANONICAL_URL,
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function buildConfigurationForm(array $form, FormStateInterface $form_state) {
    // Entity type selector.
    $entity_type_options = ['' => $this->t('- Select one -')];
    $entity_types_with_bundles = [];

    foreach ($this->entityTypeManager->getDefinitions() as $entity_type_id => $entity_type) {
      if ($entity_type instanceof ContentEntityTypeInterface) {
        $entity_type_options[$entity_type_id] = $entity_type->getLabel();

        // Check if this entity type has bundles.
        $bundles = $this->bundleInfo->getBundleInfo($entity_type_id);
        if (count($bundles) > 1) {
          $entity_types_with_bundles[] = $entity_type_id;
        }
      }
    }

    $form['entity_type'] = [
      '#type' => 'select',
      '#title' => $this->t('Entity type'),
      '#description' => $this->t('Select the entity type to query.'),
      '#options' => $entity_type_options,
      '#default_value' => $this->configuration['entity_type'] ?? '',
      '#required' => TRUE,
    ];

    // Create a bundle selector for each entity type that has bundles.
    foreach ($entity_types_with_bundles as $entity_type_id) {
      $bundles = $this->bundleInfo->getBundleInfo($entity_type_id);
      $bundle_options = ['' => $this->t('- All bundles -')];

      foreach ($bundles as $bundle_id => $bundle_info) {
        $bundle_options[$bundle_id] = $bundle_info['label'];
      }

      $entity_type_def = $this->entityTypeManager->getDefinition($entity_type_id);

      $form['bundle_' . $entity_type_id] = [
        '#type' => 'select',
        '#title' => $this->t('@entity_type bundle', [
          '@entity_type' => $entity_type_def->getLabel(),
        ]),
        '#description' => $this->t('Filter by a specific bundle, or select "All bundles" to query all @entity_type bundles.', [
          '@entity_type' => $entity_type_def->getLabel(),
        ]),
        '#options' => $bundle_options,
        '#default_value' => ($this->configuration['entity_type'] ?? '') === $entity_type_id
          ? ($this->configuration['bundle'] ?? '')
          : '',
        '#states' => [
          'visible' => [
            // Use name$= to match the end of the name attribute.
            // This works in both standalone and embedded subform contexts.
            ':input[name$="[entity_type]"]' => ['value' => $entity_type_id],
          ],
        ],
      ];
    }

    $form['result_format'] = [
      '#type' => 'select',
      '#title' => $this->t('Result format'),
      '#description' => $this->t('Choose the value returned when a completion is selected.'),
      '#options' => [
        self::RESULT_FORMAT_CANONICAL_URL => $this->t('Canonical URL'),
        self::RESULT_FORMAT_LABEL_AND_ID => $this->t('Label (entity ID)'),
      ],
      '#default_value' => $this->configuration['result_format'] ?? self::RESULT_FORMAT_CANONICAL_URL,
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateConfigurationForm(array &$form, FormStateInterface $form_state) {
    $entity_type = $form_state->getValue('entity_type');

    if (empty($entity_type)) {
      $form_state->setErrorByName('entity_type', $this->t('Entity type is required.'));
      return;
    }

    // Validate that the entity type exists and is a content entity.
    $entity_type_definition = $this->entityTypeManager->getDefinition($entity_type, FALSE);
    if (!$entity_type_definition || !($entity_type_definition instanceof ContentEntityTypeInterface)) {
      $form_state->setErrorByName('entity_type', $this->t('Invalid entity type selected.'));
      return;
    }

    // Validate bundle if specified.
    $bundle_field_name = 'bundle_' . $entity_type;
    $bundle = $form_state->getValue($bundle_field_name);

    if (!empty($bundle)) {
      // Get available bundles for this entity type.
      $bundles = $this->bundleInfo->getBundleInfo($entity_type);

      if (!isset($bundles[$bundle])) {
        $form_state->setErrorByName(
          $bundle_field_name,
          $this->t('The selected bundle "@bundle" is not valid for entity type "@entity_type".', [
            '@bundle' => $bundle,
            '@entity_type' => $entity_type_definition->getLabel(),
          ])
        );
      }
    }

    $result_format = $form_state->getValue('result_format');
    $allowed_formats = [
      self::RESULT_FORMAT_CANONICAL_URL,
      self::RESULT_FORMAT_LABEL_AND_ID,
    ];
    if (!in_array($result_format, $allowed_formats, TRUE)) {
      $form_state->setErrorByName(
        'result_format',
        $this->t('Invalid result format selected.'),
      );
    }
  }

  /**
   * {@inheritdoc}
   */
  public function submitConfigurationForm(array &$form, FormStateInterface $form_state) {
    $entity_type = $form_state->getValue('entity_type');

    // Get the bundle value from the entity-type-specific field.
    $bundle_field_name = 'bundle_' . $entity_type;
    $bundle = $form_state->getValue($bundle_field_name) ?? '';

    // Reset configuration to only store the values we need.
    // This prevents dynamic bundle_* form fields from being saved.
    $this->configuration = [
      'entity_type' => $entity_type,
      'bundle' => $bundle,
      'result_format' => $form_state->getValue('result_format'),
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getCompletions(string $current_value, array $configuration): array {
    $entity_type = $configuration['entity_type'] ?? '';
    $bundle = $configuration['bundle'] ?? '';
    $result_format = $configuration['result_format'] ?? self::RESULT_FORMAT_CANONICAL_URL;

    if (empty($entity_type)) {
      return [];
    }

    $entity_type_definition = $this->entityTypeManager
      ->getDefinition($entity_type);
    $selection_handler = $this->selectionManager->createInstance(
      $this->selectionManager->getPluginId($entity_type, 'default'),
      [
        'target_type' => $entity_type,
        'target_bundles' => $bundle === '' ? NULL : [$bundle],
      ],
    );
    if (!$selection_handler instanceof SelectionInterface) {
      return [];
    }

    // Entity reference selection plugins own label matching. This lets entity
    // types without a label key, notably User, supply their native lookup.
    $referenceable = $selection_handler->getReferenceableEntities(
      $current_value === '' ? NULL : $current_value,
      'CONTAINS',
      10,
    );
    $entity_ids = array_reduce(
      $referenceable,
      static fn(array $carry, array $entities): array => array_merge(
        $carry,
        array_keys($entities),
      ),
      [],
    );

    // Label selection does not search IDs. Add an exact ID match when the
    // supplied value is valid for the entity type's ID field storage.
    $id_key = $entity_type_definition->getKey('id');
    if ($id_key !== NULL && $this->canMatchEntityId(
      $entity_type,
      $id_key,
      $current_value,
    )) {
      $entity_ids[] = $current_value;
    }

    $entity_ids = array_slice(array_unique($entity_ids), 0, 10);
    $entities = $this->entityTypeManager
      ->getStorage($entity_type)
      ->loadMultiple($entity_ids);

    $accessible_entities = array_filter(
      $entities,
      static fn(EntityInterface $entity) => (
        $bundle === '' || $entity->bundle() === $bundle
      ) && $entity->access('view') && (
        $result_format !== self::RESULT_FORMAT_CANONICAL_URL ||
        $entity->hasLinkTemplate('canonical')
      ),
    );

    if ($result_format === self::RESULT_FORMAT_LABEL_AND_ID) {
      return array_values(array_map(
        static fn(EntityInterface $entity) => sprintf(
          '%s (%s)',
          $entity->label() ?? $entity->id(),
          $entity->id(),
        ),
        $accessible_entities,
      ));
    }

    return array_values(array_map(
      static fn (EntityInterface $entity) => $entity->toUrl('canonical', ['absolute' => TRUE])->toString(),
      $accessible_entities,
    ));
  }

  /**
   * Determines whether a completion value can be an exact entity ID.
   *
   * @param string $entity_type
   *   The entity type ID.
   * @param string $id_key
   *   The entity ID field name.
   * @param string $current_value
   *   The completion value being matched.
   *
   * @return bool
   *   TRUE when the storage can safely receive the value as an entity ID.
   */
  private function canMatchEntityId(
    string $entity_type,
    string $id_key,
    string $current_value,
  ): bool {
    if ($current_value === '') {
      return FALSE;
    }

    $id_field = $this->entityFieldManager
      ->getBaseFieldDefinitions($entity_type)[$id_key] ?? NULL;
    if ($id_field?->getType() !== 'integer') {
      return TRUE;
    }

    return ctype_digit($current_value);
  }

}
