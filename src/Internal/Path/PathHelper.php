<?php

declare(strict_types=1);

namespace SuperKernel\RuntimeContext\Internal\Path;

use SuperKernel\RuntimeContext\Exception\InvalidPathException;
use SuperKernel\RuntimeContext\Exception\PathBoundaryViolationException;
use function array_pop;
use function explode;
use function implode;
use function sprintf;
use function str_contains;
use function str_replace;
use function str_starts_with;
use function substr;
use function trim;

/**
 * Provides internal path normalization and navigation helpers.
 */
final class PathHelper
{
    /**
     * Normalizes an absolute path.
     */
    public static function normalizeAbsolutePath(string $path): string
    {
        $path = str_replace('\\', '/', trim($path));

        if ($path === '') {
            throw new InvalidPathException('Path must not be empty.');
        }

        if (str_starts_with($path, 'phar://')) {
            $rest = substr($path, 7);

            if ($rest === '' || !str_starts_with($rest, '/')) {
                throw new InvalidPathException(sprintf('Invalid phar absolute path "%s".', $path));
            }

            return 'phar://' . self::normalizeUnixAbsolutePath($rest);
        }

        return self::normalizeUnixAbsolutePath($path);
    }

    /**
     * Returns whether the given path is absolute.
     */
    public static function isAbsolutePath(string $path): bool
    {
        $path = str_replace('\\', '/', trim($path));

        return str_starts_with($path, '/') || str_starts_with($path, 'phar://');
    }

    /**
     * Normalizes the stored relative path representation.
     */
    public static function normalizeStoredRelativePath(string $relativePath): string
    {
        if ($relativePath === '.') {
            return '.';
        }

        $segments = self::parseRelativePath($relativePath, false);

        return $segments === [] ? '.' : implode('/', $segments);
    }

    /**
     * Enters one or more child segments from the current relative path.
     */
    public static function enter(string $currentRelativePath, string ...$segments): string
    {
        $current = self::storedRelativeSegments($currentRelativePath);

        foreach ($segments as $segment) {
            $segment = trim($segment);

            if ($segment === '' || $segment === '.' || $segment === '..') {
                throw new InvalidPathException(sprintf(
                    'Invalid path segment "%s".',
                    $segment,
                ));
            }

            if (self::isAbsolutePath($segment)) {
                throw new InvalidPathException(sprintf(
                    'Absolute path segment "%s" is not allowed.',
                    $segment,
                ));
            }

            if (str_contains($segment, '/') || str_contains($segment, '\\')) {
                throw new InvalidPathException(sprintf(
                    'Path segment "%s" must be a single segment.',
                    $segment,
                ));
            }

            $current[] = $segment;
        }

        return $current === [] ? '.' : implode('/', $current);
    }

    /**
     * Moves upward by the given number of levels.
     */
    public static function parent(string $currentRelativePath, int $levels): string
    {
        if ($levels < 1) {
            throw new InvalidPathException('Parent levels must be greater than 0.');
        }

        $current = self::storedRelativeSegments($currentRelativePath);

        for ($index = 0; $index < $levels; $index++) {
            if ($current === []) {
                throw new PathBoundaryViolationException('Cannot move above the runtime root path.');
            }

            array_pop($current);
        }

        return $current === [] ? '.' : implode('/', $current);
    }

    /**
     * Resolves a relative path from the current relative path.
     */
    public static function resolveRelative(string $currentRelativePath, string $relativePath): string
    {
        if (self::isAbsolutePath($relativePath)) {
            throw new InvalidPathException(sprintf('Absolute path "%s" is not allowed.', $relativePath));
        }

        $current = self::storedRelativeSegments($currentRelativePath);
        $parts = self::parseRelativePath($relativePath, true);

        foreach ($parts as $part) {
            if ($part === '..') {
                if ($current === []) {
                    throw new PathBoundaryViolationException('Cannot resolve path above the runtime root path.');
                }

                array_pop($current);
                continue;
            }

            $current[] = $part;
        }

        return $current === [] ? '.' : implode('/', $current);
    }

    /**
     * Builds an absolute path from the runtime root path and a stored relative path.
     */
    public static function absoluteFromRoot(string $rootPath, string $relativePath): string
    {
        $rootPath = self::normalizeAbsolutePath($rootPath);
        $relativePath = self::normalizeStoredRelativePath($relativePath);

        if ($relativePath === '.') {
            return $rootPath;
        }

        if ($rootPath === '/') {
            return '/' . $relativePath;
        }

        return $rootPath . '/' . $relativePath;
    }

    /**
     * Returns the normalized stored relative path segments.
     *
     * @return list<string>
     */
    private static function storedRelativeSegments(string $relativePath): array
    {
        if ($relativePath === '.') {
            return [];
        }

        return self::parseRelativePath($relativePath, false);
    }

    /**
     * Parses a relative path into segments.
     *
     * @return list<string>
     */
    private static function parseRelativePath(string $relativePath, bool $allowParentReference): array
    {
        $relativePath = str_replace('\\', '/', trim($relativePath));

        if ($relativePath === '.') {
            return [];
        }

        if ($relativePath === '') {
            throw new InvalidPathException('Relative path must not be empty.');
        }

        if (self::isAbsolutePath($relativePath)) {
            throw new InvalidPathException(sprintf('Absolute path "%s" is not allowed.', $relativePath));
        }

        $segments = explode('/', $relativePath);
        $result = [];

        foreach ($segments as $segment) {
            if ($segment === '') {
                throw new InvalidPathException(sprintf('Relative path "%s" contains an empty segment.', $relativePath));
            }

            if ($segment === '.') {
                continue;
            }

            if ($segment === '..') {
                if (!$allowParentReference) {
                    throw new InvalidPathException(sprintf('Parent reference is not allowed in "%s".', $relativePath));
                }

                $result[] = '..';
                continue;
            }

            $result[] = $segment;
        }

        return $result;
    }

    /**
     * Normalizes a Unix-style absolute path.
     */
    private static function normalizeUnixAbsolutePath(string $path): string
    {
        if (!str_starts_with($path, '/')) {
            throw new InvalidPathException(sprintf('Path "%s" is not an absolute path.', $path));
        }

        $segments = explode('/', $path);
        $normalized = [];

        foreach ($segments as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }

            if ($segment === '..') {
                array_pop($normalized);
                continue;
            }

            $normalized[] = $segment;
        }

        return $normalized === [] ? '/' : '/' . implode('/', $normalized);
    }
}
