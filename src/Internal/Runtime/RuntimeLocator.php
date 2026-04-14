<?php

declare(strict_types=1);

namespace SuperKernel\RuntimeContext\Internal\Runtime;

use Phar;
use SuperKernel\RuntimeContext\Internal\Path\PathHelper;

/**
 * Locates runtime entry and root paths.
 */
final class RuntimeLocator
{
    /**
     * Detects the current entry path.
     */
    public static function detectEntryPath(): string
    {
        $scriptFilename = $_SERVER['SCRIPT_FILENAME'] ?? null;
        if (is_string($scriptFilename) && $scriptFilename !== '') {
            return self::absolutize($scriptFilename);
        }

        $argv0 = $_SERVER['argv'][0] ?? null;
        if (is_string($argv0) && $argv0 !== '' && $argv0 !== '-') {
            return self::absolutize($argv0);
        }

        $phar = Phar::running(false);
        if ($phar !== '') {
            return PathHelper::normalizeAbsolutePath('phar://' . $phar);
        }

        $cwd = getcwd() ?: '/';

        return PathHelper::normalizeAbsolutePath($cwd);
    }

    /**
     * Detects the phar root path.
     */
    public static function detectPharRootPath(): string
    {
        $phar = Phar::running(false);

        return PathHelper::normalizeAbsolutePath('phar://' . $phar);
    }

    /**
     * Detects the project root path for Composer script execution.
     */
    public static function detectComposerScriptRootPath(string $entryPath): string
    {
        foreach (['COMPOSER_VENDOR_DIR', 'COMPOSER_RUNTIME_BIN_DIR'] as $key) {
            $value = getenv($key);
            if ($value === false || $value === '') {
                continue;
            }

            $path = self::absolutize($value);

            if (str_ends_with($path, '/vendor')) {
                return PathHelper::normalizeAbsolutePath(dirname($path));
            }

            if (str_contains($path, '/vendor/')) {
                $pos = strrpos($path, '/vendor/');
                if ($pos !== false) {
                    return PathHelper::normalizeAbsolutePath(substr($path, 0, $pos));
                }
            }
        }

        $cwd = getcwd();
        if (is_string($cwd) && $cwd !== '' && is_file($cwd . '/composer.json')) {
            return PathHelper::normalizeAbsolutePath($cwd);
        }

        $fromEntry = self::findComposerRoot(dirname($entryPath));
        if ($fromEntry !== null) {
            return $fromEntry;
        }

        return self::detectCliEntryRootPath($entryPath);
    }

    /**
     * Detects the project root path for regular CLI entry execution.
     */
    public static function detectCliEntryRootPath(string $entryPath): string
    {
        $fromComposerJson = self::findComposerRoot(dirname($entryPath));
        if ($fromComposerJson !== null) {
            return $fromComposerJson;
        }

        $vendorBinPosition = strrpos($entryPath, '/vendor/bin/');
        if ($vendorBinPosition !== false) {
            return PathHelper::normalizeAbsolutePath(substr($entryPath, 0, $vendorBinPosition));
        }

        $binPosition = strrpos($entryPath, '/bin/');
        if ($binPosition !== false) {
            return PathHelper::normalizeAbsolutePath(substr($entryPath, 0, $binPosition));
        }

        $cwd = getcwd() ?: dirname($entryPath);

        return PathHelper::normalizeAbsolutePath($cwd);
    }

    /**
     * Converts a path into an absolute normalized path.
     */
    public static function absolutize(string $path): string
    {
        if (PathHelper::isAbsolutePath($path)) {
            return PathHelper::normalizeAbsolutePath($path);
        }

        $cwd = getcwd() ?: '/';

        return PathHelper::normalizeAbsolutePath(
            rtrim(str_replace('\\', '/', $cwd), '/') . '/' . ltrim(str_replace('\\', '/', $path), '/'),
        );
    }

    /**
     * Finds the nearest directory that contains a composer.json file.
     */
    private static function findComposerRoot(string $directory): ?string
    {
        $directory = PathHelper::normalizeAbsolutePath($directory);

        while (true) {
            if (is_file($directory . '/composer.json')) {
                return $directory;
            }

            if ($directory === '/') {
                return null;
            }

            $directory = PathHelper::normalizeAbsolutePath(dirname($directory));
        }
    }
}
