<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

/**
 * PSR-4 requires a class's file name to match its class name EXACTLY, including
 * case. Windows and macOS filesystems are case-insensitive, so a mismatch is
 * invisible in local development and only explodes on a Linux container, where
 * the autoloader cannot find the file and every request touching it 500s.
 *
 * This project shipped nine such mismatches at once (Techpackcontroller vs
 * TechPackController, Adminchatcontroller vs AdminChatController, and so on).
 * This test makes that class of bug impossible to merge.
 *
 * Pure filesystem inspection - no database, no HTTP, runs in milliseconds.
 */
class ClassFileNamingTest extends TestCase
{
    public function test_every_php_class_file_is_named_after_its_class(): void
    {
        $appPath = dirname(__DIR__, 2) . '/app';
        $this->assertDirectoryExists($appPath, 'app/ directory not found.');

        $mismatches = [];

        /** @var SplFileInfo $file */
        foreach ($this->phpFilesIn($appPath) as $file) {
            $source = file_get_contents($file->getPathname());
            if ($source === false) {
                continue;
            }

            // Only classes/interfaces/traits/enums declare a PSR-4 name.
            if (!preg_match('/^\s*(?:final\s+|abstract\s+)?(?:class|interface|trait|enum)\s+(\w+)/m', $source, $m)) {
                continue;
            }

            $declared = $m[1];
            $expected = $file->getBasename('.php');

            if ($declared !== $expected) {
                $relative = str_replace(dirname(__DIR__, 2) . '/', '', $file->getPathname());
                $mismatches[] = sprintf(
                    '%s declares "%s" but the file is named "%s.php"',
                    $relative,
                    $declared,
                    $expected
                );
            }
        }

        $this->assertSame(
            [],
            $mismatches,
            "PSR-4 filename/class-name mismatches found. These work on Windows but "
            . "break autoloading on Linux in production:\n  - "
            . implode("\n  - ", $mismatches)
        );
    }

    /**
     * @return iterable<SplFileInfo>
     */
    private function phpFilesIn(string $path): iterable
    {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file instanceof SplFileInfo && $file->isFile() && $file->getExtension() === 'php') {
                yield $file;
            }
        }
    }
}
