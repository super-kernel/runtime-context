<?php

declare(strict_types=1);

namespace SuperKernelTests\RuntimeContext\Support;

use PHPUnit\Framework\TestCase;
use Random\RandomException;
use ReflectionProperty;
use SuperKernel\RuntimeContext\Contract\RuntimeContextInterface;
use SuperKernel\RuntimeContext\RuntimeContext;
use SuperKernel\RuntimeContext\Internal\Runtime\RuntimeContextSnapshot;
use function chdir;
use function dirname;
use function file_put_contents;
use function getcwd;
use function getenv;
use function is_dir;
use function mkdir;
use function putenv;
use function sprintf;
use function str_replace;
use function sys_get_temp_dir;

abstract class RuntimeContextTestCase extends TestCase
{
    /**
     * @var array<string, string|false>
     */
    private array $envSnapshot = [];

    /**
     * @var array<string, mixed>
     */
    private array $serverSnapshot = [];

    private string $workingDirectory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->workingDirectory = getcwd() ?: '/';
        $this->serverSnapshot = $_SERVER;

        foreach ($this->trackedEnvironmentKeys() as $key) {
            $this->envSnapshot[$key] = getenv($key);
            putenv($key);
        }

        $this->resetRuntimeContextCache();
    }

    protected function tearDown(): void
    {
        $_SERVER = $this->serverSnapshot;

        foreach ($this->trackedEnvironmentKeys() as $key) {
            $value = $this->envSnapshot[$key] ?? false;

            if ($value === false) {
                putenv($key);
                continue;
            }

            putenv(sprintf('%s=%s', $key, $value));
        }

        @chdir($this->workingDirectory);
        $this->resetRuntimeContextCache();

        parent::tearDown();
    }

    /**
     * @return list<string>
     */
    private function trackedEnvironmentKeys(): array
    {
        return [
            'COMPOSER_BINARY',
            'COMPOSER_VENDOR_DIR',
            'COMPOSER_RUNTIME_BIN_DIR',
            'COMPOSER_DEV_MODE',
        ];
    }

    protected function setEnvironmentVariable(string $key, string $value): void
    {
        putenv(sprintf('%s=%s', $key, $value));
    }

    protected function unsetEnvironmentVariable(string $key): void
    {
        putenv($key);
    }

    /**
     * @param string $name
     * @return string
     * @throws RandomException
     */
    protected function createTemporaryDirectory(string $name): string
    {
        $path = sys_get_temp_dir() . '/runtime-context-tests/' . $name . '-' . bin2hex(random_bytes(6));

        if (!is_dir($path) && !mkdir($path, 0777, true) && !is_dir($path)) {
            self::fail(sprintf('Unable to create temporary directory "%s".', $path));
        }

        return str_replace('\\', '/', $path);
    }

    protected function touchFile(string $path, string $contents = ''): void
    {
        $directory = dirname($path);

        if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
            self::fail(sprintf('Unable to create directory "%s".', $directory));
        }

        file_put_contents($path, $contents);
    }

    protected function resetRuntimeContextCache(): void
    {
        $property = new ReflectionProperty(RuntimeContext::class, 'context');
        $property->setValue(null, null);
    }

    protected function createSnapshot(
        string $mode = RuntimeContextInterface::MODE_CLI,
        string $rootPath = '/home/example/project',
        string $entryPath = '/home/example/project/bin/super-kernel.php',
    ): RuntimeContextSnapshot
    {
        return new RuntimeContextSnapshot($mode, $rootPath, $entryPath);
    }
}
