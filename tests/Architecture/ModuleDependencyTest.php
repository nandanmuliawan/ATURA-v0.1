<?php

namespace Tests\Architecture;

use FilesystemIterator;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

/**
 * Architectural test: memastikan dependency rule antar-layer modul
 * sesuai PRD §5.4.
 *
 * Domain tidak boleh bergantung pada Presentation, Infrastructure,
 * Illuminate\Http, atau Inertia.
 * Application tidak boleh bergantung pada Presentation.
 */
class ModuleDependencyTest extends TestCase
{
    private const MODULES_PATH = __DIR__.'/../../app/Modules';

    public function test_domain_layer_tidak_mengimpor_presentation_dan_infrastructure(): void
    {
        $violations = $this->scan('Domain', [
            '/Presentation/',
            '/Infrastructure/',
            'Illuminate\Http',
            'Inertia\\',
        ]);

        $this->assertNoViolations($violations, 'Domain');
    }

    public function test_application_layer_tidak_mengimpor_presentation(): void
    {
        $violations = $this->scan('Application', [
            '/Presentation/',
        ]);

        $this->assertNoViolations($violations, 'Application');
    }

    /**
     * @param  list<string>  $forbidden
     * @return list<string>
     */
    private function scan(string $layer, array $forbidden): array
    {
        $violations = [];

        foreach (new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator(self::MODULES_PATH, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::LEAVES_ONLY,
        ) as $file) {
            /** @var SplFileInfo $file */
            if ($file->getExtension() !== 'php') {
                continue;
            }

            $relative = str_replace('\\', '/', $file->getPathname());

            if (! str_contains($relative, '/'.$layer.'/')) {
                continue;
            }

            $contents = (string) file_get_contents($file->getPathname());

            foreach ($forbidden as $needle) {
                if (str_contains($contents, $needle)) {
                    $violations[] = sprintf('%s -> %s', $relative, $needle);
                }
            }
        }

        return $violations;
    }

    /**
     * @param  list<string>  $violations
     */
    private function assertNoViolations(array $violations, string $layer): void
    {
        $this->assertSame(
            [],
            $violations,
            sprintf("Layer %s melanggar dependency rule:\n%s", $layer, implode("\n", $violations)),
        );
    }
}
