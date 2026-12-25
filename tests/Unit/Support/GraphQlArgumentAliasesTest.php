<?php

namespace Webkul\BagistoApi\Tests\Unit\Support;

use Webkul\BagistoApi\Support\GraphQlArgumentAliases;
use Webkul\BagistoApi\Tests\BagistoApiTest;

class GraphQlArgumentAliasesTest extends BagistoApiTest
{
    // ========================================================================
    // Declaring Aliases
    // ========================================================================

    /**
     * Test a snake_case argument gains a camelCase twin of the same type, declared before it.
     */
    public function test_a_snake_case_argument_gains_a_camel_case_twin(): void
    {
        $declared = GraphQlArgumentAliases::declare([
            'status' => ['type' => 'String'],
            'grand_total_from' => ['type' => 'Float', 'description' => 'Lowest grand total.'],
        ]);

        expect(array_keys($declared))->toBe(['status', 'grandTotalFrom', 'grand_total_from']);
        expect($declared['grandTotalFrom'])->toBe(['type' => 'Float', 'description' => 'Lowest grand total.']);
        expect($declared['grand_total_from']['type'])->toBe('Float');
        expect($declared['grand_total_from']['description'])->toBe('Lowest grand total.');
        expect($declared['grand_total_from']['deprecationReason'])->toContain('Use `grandTotalFrom`.');
    }

    /**
     * Test a required argument becomes optional in both spellings, so that either one can be sent.
     */
    public function test_a_required_argument_becomes_optional_in_both_spellings(): void
    {
        $declared = GraphQlArgumentAliases::declare(['admin_id' => ['type' => 'Int!']]);

        expect($declared['adminId']['type'])->toBe('Int');
        expect($declared['admin_id']['type'])->toBe('Int');
    }

    /**
     * Test an argument that is not snake_case, `_id` included, or whose camelCase name is already declared, is left alone.
     */
    public function test_an_argument_that_needs_no_twin_is_left_alone(): void
    {
        $args = [
            'first' => ['type' => 'Int'],
            '_id' => ['type' => 'Int'],
            'orderId' => ['type' => 'Int'],
            'order_id' => ['type' => 'String'],
        ];

        expect(GraphQlArgumentAliases::declare($args))->toBe($args);
    }

    // ========================================================================
    // Reading Either Spelling
    // ========================================================================

    /**
     * Test a camelCase value is handed over under the snake_case name the state classes read.
     */
    public function test_a_camel_case_value_is_read_as_snake_case(): void
    {
        $declared = GraphQlArgumentAliases::declare(['date_from' => ['type' => 'String'], 'status' => ['type' => 'String']]);

        expect(GraphQlArgumentAliases::normalize($declared, ['dateFrom' => '2026-01-01', 'status' => 'pending', 'first' => 5]))
            ->toBe(['status' => 'pending', 'first' => 5, 'date_from' => '2026-01-01']);
    }

    /**
     * Test the snake_case value wins when a request sends both spellings.
     */
    public function test_the_snake_case_value_wins_when_both_are_sent(): void
    {
        $declared = GraphQlArgumentAliases::declare(['date_from' => ['type' => 'String']]);

        expect(GraphQlArgumentAliases::normalize($declared, ['date_from' => '2026-02-02', 'dateFrom' => '2026-01-01']))
            ->toBe(['date_from' => '2026-02-02']);
    }

    /**
     * Test two arguments the operation itself declares in both spellings stay two arguments.
     */
    public function test_arguments_declared_in_both_spellings_stay_apart(): void
    {
        $declared = GraphQlArgumentAliases::declare([
            'orderId' => ['type' => 'Int'],
            'order_id' => ['type' => 'String'],
        ]);

        expect(GraphQlArgumentAliases::normalize($declared, ['orderId' => 7]))->toBe(['orderId' => 7]);
    }
}
