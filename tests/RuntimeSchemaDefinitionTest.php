<?hh // strict

namespace Slack\Hack\JsonSchema\Tests;

use function Facebook\FBExpect\expect;

function _runtime_schema_definition_sanitize(string $input): string {
  return $input;
}

final class RuntimeSchemaDefinitionTest extends BaseCodegenTestCase {

  const string VALIDATOR_CLASS = 'Slack\\Hack\\JsonSchema\\Tests\\Generated\\RuntimeSchemaDefinitionValidator';

  <<__Override>>
  public static async function beforeFirstTestAsync(): Awaitable<void> {
    $ret = self::getBuilder(
      'runtime-schema-definition.json',
      'RuntimeSchemaDefinitionValidator',
      shape(
        'sanitize_string' => shape(
          'uniline' => _runtime_schema_definition_sanitize<>,
          'multiline' => _runtime_schema_definition_sanitize<>,
        ),
      ),
    );
    $ret['codegen']->build();
    require_once($ret['path']);
  }

  public function testGeneratesNormalizedRuntimeSchema(): void {
    $method = new \ReflectionMethod(self::VALIDATOR_CLASS, 'getRuntimeSchemaDefinition');

    expect($method->invoke(null))->toBeSame(dict[
      'description' => 'Root schema',
      'type' => 'object',
      'properties' => dict[
        'section' => dict[
          'type' => 'object',
          'description' => 'Overridden section description',
          'additionalProperties' => false,
          'properties' => dict[
            'filter' => dict[
              'type' => 'object',
              'additionalProperties' => false,
              'properties' => dict[
                'enabled' => dict[
                  'type' => 'boolean',
                ],
              ],
            ],
          ],
        ],
        'ignored' => dict[],
        'active' => dict[
          'description' => 'Activity window',
          'type' => 'number',
          'minimum' => 0,
          'exclusiveMinimum' => 0,
        ],
        'bounded' => dict[
          'type' => 'number',
          'maximum' => 10,
          'exclusiveMaximum' => 10,
        ],
        'label' => dict[
          'type' => 'string',
        ],
        'options' => dict[
          'type' => 'object',
          'additionalProperties' => false,
          'properties' => dict[
            'visible' => dict[
              'type' => 'boolean',
            ],
          ],
        ],
      ],
    ]);
  }
}
