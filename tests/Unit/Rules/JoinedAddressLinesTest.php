<?php

namespace Webkul\BagistoApi\Tests\Unit\Rules;

use Illuminate\Support\Facades\Validator;
use Webkul\BagistoApi\Rules\JoinedAddressLines;
use Webkul\BagistoApi\Tests\BagistoApiTest;

class JoinedAddressLinesTest extends BagistoApiTest
{
    // ========================================================================
    // Joined Length
    // ========================================================================

    /**
     * Test lines filling the column exactly once joined are accepted.
     */
    public function test_lines_of_255_characters_once_joined_pass(): void
    {
        $this->assertTrue($this->passes([str_repeat('a', 127), str_repeat('b', 127)]));
        $this->assertTrue($this->passes([str_repeat('a', 255)]));
    }

    /**
     * Test the separator between two lines counts towards the limit.
     */
    public function test_the_line_separator_counts_towards_the_limit(): void
    {
        $this->assertFalse($this->passes([str_repeat('a', 128), str_repeat('b', 127)]));
        $this->assertFalse($this->passes([str_repeat('a', 256)]));
    }

    /**
     * Test the limit counts characters rather than bytes.
     */
    public function test_the_limit_counts_characters(): void
    {
        $this->assertTrue($this->passes([str_repeat('é', 255)]));
    }

    /**
     * Test a line that is not scalar is measured as an empty line.
     */
    public function test_a_non_scalar_line_is_measured_as_empty(): void
    {
        $this->assertTrue($this->passes([str_repeat('a', 254), ['nested']]));
        $this->assertFalse($this->passes([str_repeat('a', 255), ['nested']]));
    }

    /**
     * Whether the rule accepts the street lines.
     */
    private function passes(array $lines): bool
    {
        return Validator::make(['address' => $lines], ['address' => [new JoinedAddressLines]])->passes();
    }
}
