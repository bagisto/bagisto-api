<?php

namespace Webkul\BagistoApi\Tests\Unit\Admin;

use Webkul\BagistoApi\Tests\BagistoApiTest;

class SystemConfigurationTest extends BagistoApiTest
{
    /**
     * Test every boolean configuration field of the package defaults to the integer 0 or 1.
     */
    public function test_boolean_fields_default_to_an_integer(): void
    {
        $wrong = [];

        foreach (require dirname(__DIR__, 3).'/src/Admin/Config/system.php' as $item) {
            foreach ($item['fields'] ?? [] as $field) {
                if (
                    ($field['type'] ?? null) !== 'boolean'
                    || ! array_key_exists('default', $field)
                    || in_array($field['default'], [0, 1], true)
                ) {
                    continue;
                }

                $wrong[] = $item['key'].'.'.$field['name'];
            }
        }

        $this->assertSame([], $wrong);
    }
}
