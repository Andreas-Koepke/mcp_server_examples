<?php

declare(strict_types=1);

namespace Drupal\Tests\mcp_server_examples\Functional;

use Drupal\Component\Utility\DeprecationHelper;
use Drupal\user\Entity\Role;
use Drupal\Component\Serialization\Json;
use Drupal\Tests\BrowserTestBase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Functional tests for MCP Server Examples submodule.
 *
 * @group mcp_server_examples
 */
#[Group('mcp_server_examples')]
#[RunTestsInSeparateProcesses]
final class McpServerExamplesFunctionalTest extends BrowserTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'mcp_server',
    'mcp_server_examples',
    'jsonapi',
    'serialization',
    'node',
    'user',
    'system',
    'field',
    'text',
    'filter',
  ];

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'stark';

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();

    $this->container = \Drupal::getContainer();

    DeprecationHelper::backwardsCompatibleCall(\Drupal::VERSION, '11.5.0', fn() => Role::loadOverrideFree('anonymous')?->grantPermissions([
      'access content',
      'access mcp server',
      'access mcp server resources',
      'access mcp server prompts',
      'access mcp server tools',
      'access user profiles',
    ])?->save(), fn() => user_role_grant_permissions('anonymous', [
      'access content',
      'access mcp server',
      'access mcp server resources',
      'access mcp server prompts',
      'access mcp server tools',
      'access user profiles',
    ]));
  }

  /**
   * Exercises end-to-end MCP workflows for example plugins.
   */
  public function testExamplesIntegration(): void {
    $this->assertPluginDiscovery();
    $this->assertPromptsAvailable();
    $this->assertToolsAvailable();
    $this->assertPromptArgumentCompletions();
    $this->assertContentEntityResourceRoundTrip();
  }

  /**
   * Prompts shipped via config/install are listed.
   */
  private function assertPromptsAvailable(): void {
    $session_id = $this->initializeMcpSession();
    $body = $this->callMcp('prompts/list', [], 300, $session_id);

    $this->assertArrayHasKey('result', $body);
    $this->assertArrayHasKey('prompts', $body['result']);
    $this->assertNotEmpty($body['result']['prompts']);
  }

  /**
   * Example tool plugins are listed.
   */
  private function assertToolsAvailable(): void {
    $session_id = $this->initializeMcpSession();
    $body = $this->callMcp('tools/list', [], 400, $session_id);

    $this->assertArrayHasKey('result', $body);
    $this->assertArrayHasKey('tools', $body['result']);

    $tool_names = array_column($body['result']['tools'], 'name');
    $this->assertContains('echo', $tool_names);
    $this->assertContains('content_lookup', $tool_names);
  }

  /**
   * Asserts example plugins are discovered.
   */
  private function assertPluginDiscovery(): void {
    // Verify resource template provider plugin manager discovers
    // content_entity.
    $rt_manager = \Drupal::service('plugin.manager.mcp_server.resource_template_provider');
    $rt_definitions = $rt_manager->getDefinitions();
    $this->assertArrayHasKey('content_entity', $rt_definitions);

    // Verify completion provider plugin manager discovers both providers.
    $cp_manager = \Drupal::service('plugin.manager.mcp_server.argument_completion_provider');
    $cp_definitions = $cp_manager->getDefinitions();
    $this->assertArrayHasKey('entity_query', $cp_definitions);
    $this->assertArrayHasKey('static_list', $cp_definitions);
  }

  /**
   * Prompt arguments with known option sets offer completions.
   */
  private function assertPromptArgumentCompletions(): void {
    $session_id = $this->initializeMcpSession();

    $cases = [
      [
        'prompt' => 'comprehensive_lesson',
        'argument' => 'lesson_focus',
        'values' => ['groundstrokes', 'net play', 'serving', 'returns'],
      ],
      [
        'prompt' => 'match_strategy',
        'argument' => 'opponent_type',
        'values' => [
          'baseline grinder',
          'serve-and-volley',
          'aggressive baseliner',
          'all-court player',
        ],
      ],
      [
        'prompt' => 'match_strategy',
        'argument' => 'court_surface',
        'values' => ['hard', 'clay', 'grass'],
      ],
      [
        'prompt' => 'multi_provider_prompt',
        'argument' => 'opponent_type',
        'values' => [
          'baseline grinder',
          'serve-and-volley',
          'aggressive baseliner',
          'all-court player',
        ],
      ],
      [
        'prompt' => 'tennis_resources',
        'argument' => 'topic',
        'values' => ['strategy', 'technique', 'fitness', 'mental game'],
      ],
      [
        'prompt' => 'tennis_tip_basic',
        'argument' => 'skill_level',
        'values' => ['beginner', 'intermediate', 'advanced'],
      ],
      [
        'prompt' => 'tennis_tip_basic',
        'argument' => 'focus_area',
        'values' => ['serve', 'forehand', 'backhand', 'volley', 'footwork'],
      ],
      [
        'prompt' => 'test_with_args',
        'argument' => 'skill_level',
        'values' => ['beginner', 'intermediate', 'advanced'],
      ],
      [
        'prompt' => 'test_with_args',
        'argument' => 'surface',
        'values' => ['clay', 'grass', 'hard'],
      ],
    ];

    foreach ($cases as $index => $case) {
      $body = $this->callMcp('completion/complete', [
        'ref' => [
          'type' => 'ref/prompt',
          'name' => $case['prompt'],
        ],
        'argument' => [
          'name' => $case['argument'],
          'value' => '',
        ],
        'context' => [
          'arguments' => [],
        ],
      ], 500 + $index, $session_id);

      $completion = $body['result']['completion'];
      $this->assertSame($case['values'], $completion['values']);
      $this->assertSame(count($case['values']), $completion['total']);
      $this->assertFalse($completion['hasMore']);
    }
  }

  /**
   * Asserts reading a content entity as a resource.
   */
  private function assertContentEntityResourceRoundTrip(): void {
    $this->drupalCreateContentType(['type' => 'article', 'name' => 'Article']);

    // JSON:API generates routes per resource type lazily during the install
    // hook; force a rebuild so the article-specific route exists when the
    // serializer requests it during the read.
    \Drupal::service('router.builder')->rebuild();

    $node = $this->drupalCreateNode([
      'type' => 'article',
      'title' => 'Test Node',
      'status' => 1,
    ]);

    $session_id = $this->initializeMcpSession();

    $template_uri = 'drupal://entity/node/{nid}';
    $completion_body = $this->callMcp('completion/complete', [
      'ref' => [
        'type' => 'ref/resource',
        'uri' => $template_uri,
      ],
      'argument' => [
        'name' => 'nid',
        'value' => 'Test',
      ],
      'context' => [
        'arguments' => [],
      ],
    ], 2, $session_id);

    $completion_value = sprintf('Test Node (%s)', $node->id());
    $completion = $completion_body['result']['completion'];
    $this->assertSame([$completion_value], $completion['values']);
    $this->assertSame(1, $completion['total']);
    $this->assertFalse($completion['hasMore']);

    $requested_node_uri = 'drupal://entity/node/' . rawurlencode(
      $completion['values'][0],
    );
    $body = $this->callMcp('resources/read', [
      'uri' => $requested_node_uri,
    ], 1, $session_id);

    $this->assertArrayHasKey('result', $body);
    $this->assertArrayHasKey('contents', $body['result']);
    $this->assertNotEmpty($body['result']['contents']);

    $content = $body['result']['contents'][0];
    $this->assertSame($requested_node_uri, $content['uri']);
    $this->assertEquals('application/vnd.api+json', $content['mimeType']);
    $this->assertArrayHasKey('text', $content);

    $json_api_data = Json::decode($content['text']);
    $this->assertArrayHasKey('data', $json_api_data);
    $this->assertEquals('node--article', $json_api_data['data']['type']);
    $this->assertEquals($node->uuid(), $json_api_data['data']['id']);

    $user = $this->drupalCreateUser([], 'Completion User');
    $user_completion_body = $this->callMcp('completion/complete', [
      'ref' => [
        'type' => 'ref/resource',
        'uri' => 'drupal://entity/user/{uid}',
      ],
      'argument' => [
        'name' => 'uid',
        'value' => 'Completion',
      ],
      'context' => [
        'arguments' => [],
      ],
    ], 3, $session_id);

    $user_completion_value = sprintf('Completion User (%s)', $user->id());
    $user_completion = $user_completion_body['result']['completion'];
    $this->assertSame(
      [$user_completion_value],
      $user_completion['values'],
    );
    $this->assertSame(1, $user_completion['total']);
    $this->assertFalse($user_completion['hasMore']);

    $requested_user_uri = 'drupal://entity/user/' . rawurlencode(
      $user_completion['values'][0],
    );
    $user_body = $this->callMcp('resources/read', [
      'uri' => $requested_user_uri,
    ], 4, $session_id);

    $this->assertArrayHasKey('result', $user_body);
    $user_content = $user_body['result']['contents'][0];
    $this->assertSame($requested_user_uri, $user_content['uri']);
    $user_data = Json::decode($user_content['text']);
    $this->assertSame('user--user', $user_data['data']['type']);
    $this->assertSame($user->uuid(), $user_data['data']['id']);
  }

  /**
   * Sends a JSON-RPC request to /mcp and decodes the response body.
   */
  private function callMcp(string $method, array $params, int $id, string $session_id): array {
    $request = [
      'jsonrpc' => '2.0',
      'method' => $method,
      'params' => $params,
      'id' => $id,
    ];

    $response = $this->drupalPost(
      '/mcp',
      Json::encode($request),
      [
        'Content-Type' => 'application/json',
        'Mcp-Session-Id' => $session_id,
      ],
    );

    $this->assertEquals(200, $response->getStatusCode());
    $raw = $response->getBody()->getContents();
    // Streaming responses arrive as SSE: parse the first data: line.
    if (str_starts_with($response->getHeaderLine('Content-Type'), 'text/event-stream')) {
      foreach (preg_split('/\r?\n/', $raw) as $line) {
        if (str_starts_with($line, 'data: ')) {
          return Json::decode(substr($line, 6));
        }
      }
    }
    return Json::decode($raw);
  }

  /**
   * Initializes an MCP session and returns the assigned session ID.
   */
  private function initializeMcpSession(): string {
    $init_request = [
      'jsonrpc' => '2.0',
      'method' => 'initialize',
      'params' => [
        'protocolVersion' => '2024-11-05',
        'capabilities' => [],
        'clientInfo' => ['name' => 'Test Client', 'version' => '1.0.0'],
      ],
      'id' => 0,
    ];

    $response = $this->drupalPost(
      '/mcp',
      Json::encode($init_request),
      ['Content-Type' => 'application/json'],
    );

    $this->assertEquals(200, $response->getStatusCode());
    $this->assertTrue($response->hasHeader('Mcp-Session-Id'));
    return $response->getHeaderLine('Mcp-Session-Id');
  }

  /**
   * Helper to make POST request to MCP endpoint.
   */
  private function drupalPost(string $path, string $body, array $headers = []) {
    $headers['User-Agent'] = drupal_generate_test_ua($this->databasePrefix);

    $response = $this->getHttpClient()->request('POST', $this->buildUrl($path), [
      'body' => $body,
      'headers' => $headers,
      'http_errors' => FALSE,
    ]);
    $stream = $response->getBody();
    if ($stream->isSeekable()) {
      $stream->rewind();
    }
    return $response;
  }

}
