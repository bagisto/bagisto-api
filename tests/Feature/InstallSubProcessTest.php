<?php

namespace Webkul\BagistoApi\Tests\Feature;

use Illuminate\Filesystem\Filesystem;
use Symfony\Component\Process\Process;
use Webkul\BagistoApi\Console\Commands\InstallApiPlatformCommand;
use Webkul\BagistoApi\Tests\BagistoApiTest;

class InstallSubProcessTest extends BagistoApiTest
{
    /**
     * Test the sub-processes of the installer keep the memory limit it runs with.
     */
    public function test_sub_processes_keep_the_memory_limit_of_the_installer(): void
    {
        $process = $this->command()->artisanProcess(['about']);

        $this->assertStringContainsString('memory_limit='.ini_get('memory_limit'), $process->getCommandLine());
    }

    /**
     * Test a sub-process that dies on a fatal error logs it to stderr.
     */
    public function test_a_fatal_error_in_a_sub_process_is_logged_to_stderr(): void
    {
        $memoryLimit = ini_get('memory_limit');

        $process = $this->command()->artisanProcess(['about']);

        $process = Process::fromShellCommandline(
            str_replace('memory_limit='.$memoryLimit, 'memory_limit=8M', $process->getCommandLine()),
            base_path()
        );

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
     * Build the installer with its sub-process helpers open to the test.
     */
    private function command(): InstallApiPlatformCommand
    {
        return new class(new Filesystem) extends InstallApiPlatformCommand
        {
            /**
             * Build an Artisan sub-process.
             */
            public function artisanProcess(array $arguments): Process
            {
                return parent::artisanProcess($arguments);
            }

            /**
             * Everything a failed sub-process printed.
             */
            public function processError(Process $process): string
            {
                return parent::processError($process);
            }
        };
    }
}
