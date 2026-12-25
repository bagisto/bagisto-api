<?php

namespace Webkul\BagistoApi\Tests\Feature;

use Illuminate\Console\OutputStyle;
use Illuminate\Filesystem\Filesystem;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\Process\Process;
use Webkul\BagistoApi\Console\Commands\InstallApiPlatformCommand;
use Webkul\BagistoApi\Tests\BagistoApiTest;

class InstallSubProcessTest extends BagistoApiTest
{
    /**
     * Test a child process receives the memory limit the installer runs with.
     */
    public function test_a_sub_process_receives_the_memory_limit_of_the_installer(): void
    {
        $memoryLimit = ini_get('memory_limit');

        ini_set('memory_limit', '777M');

        try {
            $process = new Process([...$this->command()->phpCommand(), '-r', 'echo ini_get("memory_limit");']);

            $process->run();
        } finally {
            ini_set('memory_limit', $memoryLimit);
        }

        $this->assertSame('777M', trim($process->getOutput()));
    }

    /**
     * Test a sub-process that dies on a fatal error logs it to stderr.
     */
    public function test_a_fatal_error_in_a_sub_process_is_logged_to_stderr(): void
    {
        if (ini_get('error_log')) {
            $this->markTestSkipped('This PHP sends its errors to an error log of its own.');
        }

        $command = array_map(
            fn (string $argument) => str_starts_with($argument, 'memory_limit=') ? 'memory_limit=2M' : $argument,
            $this->command()->phpCommand()
        );

        $process = new Process([...$command, '-r', 'str_repeat("a", 50 * 1024 * 1024);']);

        $process->run();

        $this->assertFalse($process->isSuccessful());
        $this->assertStringContainsString('Allowed memory size', $process->getErrorOutput());
    }

    /**
     * Test an error printed on the standard output only is reported.
     */
    public function test_an_error_on_the_standard_output_is_reported(): void
    {
        $process = new Process([PHP_BINARY, '-r', 'echo "The real error"; exit(1);']);

        $process->run();

        $this->assertSame('The real error', $this->command()->processError($process));
    }

    /**
     * Test a sub-process that fails without printing anything is reported by its exit code.
     */
    public function test_a_silent_failure_is_reported_by_its_exit_code(): void
    {
        $process = new Process([PHP_BINARY, '-r', 'exit(3);']);

        $process->run();

        $this->assertStringContainsString('3', $this->command()->processError($process));
    }

    /**
     * Test a failing second asset publish is warned about and not reported as published.
     */
    public function test_a_failing_asset_publish_is_not_reported_as_published(): void
    {
        $command = $this->command([
            'exit(0);',
            'echo "The disk is full"; exit(1);',
        ]);

        $output = new BufferedOutput;

        $command->setOutput(new OutputStyle(new ArrayInput([]), $output));

        $command->publishPackageAssets();

        $printed = $output->fetch();

        $this->assertStringContainsString('The disk is full', $printed);
        $this->assertStringNotContainsString(__('bagistoapi::app.graphql.install.assets-published'), $printed);
    }

    /**
     * Build the installer with its sub-process helpers open to the test, running the given scripts in turn
     * in place of Artisan when any are given.
     */
    private function command(array $scripts = []): InstallApiPlatformCommand
    {
        return new class(new Filesystem, $scripts) extends InstallApiPlatformCommand
        {
            /**
             * Create the command with the scripts that stand in for its Artisan sub-processes.
             */
            public function __construct(Filesystem $files, private array $scripts)
            {
                parent::__construct($files);
            }

            /**
             * Publish the package assets.
             */
            public function publishPackageAssets(): void
            {
                parent::publishPackageAssets();
            }

            /**
             * The PHP binary and settings of the sub-processes.
             */
            public function phpCommand(): array
            {
                return parent::phpCommand();
            }

            /**
             * Everything a failed sub-process printed.
             */
            public function processError(Process $process): string
            {
                return parent::processError($process);
            }

            /**
             * Build an Artisan sub-process, or the next stand-in script.
             */
            protected function artisanProcess(array $arguments): Process
            {
                if ($this->scripts === []) {
                    return parent::artisanProcess($arguments);
                }

                return new Process([PHP_BINARY, '-r', array_shift($this->scripts)]);
            }
        };
    }
}
