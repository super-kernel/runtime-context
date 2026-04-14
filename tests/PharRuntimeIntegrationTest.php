<?php

declare(strict_types=1);

namespace SuperKernelTests\RuntimeContext;

use JsonException;
use Random\RandomException;
use SuperKernel\RuntimeContext\Contract\RuntimeContextInterface;
use SuperKernelTests\RuntimeContext\Support\RuntimeContextTestCase;
use function dirname;
use function escapeshellarg;
use function extension_loaded;
use function function_exists;
use function ini_get;
use function json_decode;
use function shell_exec;
use function sprintf;
use function str_contains;
use function trim;

final class PharRuntimeIntegrationTest extends RuntimeContextTestCase
{
    /**
     * @return void
     * @throws RandomException
     */
    public function testPharExecutionIsDetectedAsPharRuntimeMode(): void
    {
        if (!extension_loaded('phar')) {
            self::markTestSkipped('The phar extension is not available.');
        }

        if (!function_exists('shell_exec') || str_contains((string)ini_get('disable_functions'), 'shell_exec')) {
            self::markTestSkipped('shell_exec is required for the phar integration test.');
        }

        $workspace = $this->createTemporaryDirectory('phar-integration');
        $pharPath = $workspace . '/runtime-context-test.phar';
        $builderPath = $workspace . '/build-phar.php';
        $projectRoot = dirname(__DIR__);

        $builderScript = <<<'PHP'
<?php

declare(strict_types=1);

[$script, $pharPath, $projectRoot] = $argv;

@unlink($pharPath);

$phar = new Phar($pharPath, 0, 'runtime-context-test.phar');
$phar->startBuffering();

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($projectRoot . '/src', FilesystemIterator::SKIP_DOTS),
);

foreach ($iterator as $fileInfo) {
    $filePath = str_replace('\\', '/', $fileInfo->getPathname());
    $localName = substr($filePath, strlen(str_replace('\\', '/', $projectRoot)) + 1);
    $phar->addFile($filePath, $localName);
}

$stub = <<<'STUB'
<?php

declare(strict_types=1);

Phar::mapPhar('runtime-context-test.phar');

spl_autoload_register(static function (string $class): void {
    $prefix = 'SuperKernel\\RuntimeContext\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = 'phar://runtime-context-test.phar/src/' . str_replace('\\', '/', $relative) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

$context = \SuperKernel\RuntimeContext\RuntimeContext::getContext();

echo json_encode([
    'mode' => $context->mode(),
    'rootPath' => $context->rootPath(),
    'entryPath' => $context->entryPath(),
], JSON_THROW_ON_ERROR);

__HALT_COMPILER();
STUB;

$phar->setStub($stub);
$phar->stopBuffering();
PHP;

        $this->touchFile($builderPath, $builderScript);

        $buildCommand = sprintf(
            '%s -d phar.readonly=0 %s %s %s',
            escapeshellarg(PHP_BINARY),
            escapeshellarg($builderPath),
            escapeshellarg($pharPath),
            escapeshellarg($projectRoot),
        );

        shell_exec($buildCommand);

        self::assertFileExists($pharPath);

        $executionCommand = sprintf('%s %s', escapeshellarg(PHP_BINARY), escapeshellarg($pharPath));
        $output = shell_exec($executionCommand);

        self::assertNotFalse($output);

        try {
            /** @var array{mode: string, rootPath: string, entryPath: string} $payload */
            $payload = json_decode(trim((string)$output), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            self::fail(sprintf('The phar output is not valid JSON: %s', $exception->getMessage()));
        }

        self::assertSame(RuntimeContextInterface::MODE_PHAR, $payload['mode']);
        self::assertStringStartsWith('phar://', $payload['rootPath']);
        self::assertStringStartsWith('phar://', $payload['entryPath']);
        self::assertSame($payload['rootPath'], $payload['entryPath']);
    }
}
