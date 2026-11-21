<?php

namespace Tests\Unit;

use App\Domain\Authorization\PermissionRegistry;
use PHPUnit\Framework\TestCase;

class PermissionRegistryTest extends TestCase
{
    private const MATRIX_PATH = __DIR__.'/../../../docs/stage0/permission_matrix.json';

    private const BASELINE_PATH = __DIR__.'/../../../docs/PERMISSION_BASELINE.md';

    public function test_registry_has_exactly_57_keys_split_39_tenant_and_18_platform(): void
    {
        $this->assertCount(57, PermissionRegistry::keys());
        $this->assertCount(57, PermissionRegistry::all());
        $this->assertCount(39, PermissionRegistry::tenantKeys());
        $this->assertCount(18, PermissionRegistry::platformKeys());
    }

    public function test_keys_have_no_duplicates(): void
    {
        $keys = PermissionRegistry::keys();

        $this->assertSame(count($keys), count(array_unique($keys)));
    }

    public function test_every_key_matches_the_key_pattern(): void
    {
        foreach (PermissionRegistry::keys() as $key) {
            $this->assertMatchesRegularExpression('/^[a-z][a-z0-9_]*(\.[a-z][a-z0-9_]*)+$/', $key, "Invalid key: {$key}");
        }
    }

    public function test_deferred_keys_are_absent(): void
    {
        $matrix = $this->loadMatrix();

        foreach ($matrix['deferred_keys_must_be_absent'] as $deferred) {
            $this->assertFalse(PermissionRegistry::has($deferred), "Deferred key must be absent: {$deferred}");
        }
    }

    public function test_key_list_equals_the_baseline_document_table(): void
    {
        $content = file_get_contents(self::BASELINE_PATH);
        $this->assertIsString($content, 'Cannot read docs/PERMISSION_BASELINE.md');

        preg_match_all('/^\|\s*(T-\d\d|P-\d\d)\s*\|\s*`([^`]+)`/m', $content, $matches);
        $documented = $matches[2];

        $this->assertCount(
            57,
            $documented,
            sprintf('docs/PERMISSION_BASELINE.md has %d key rows, expected 57. Registry and doc have diverged.', count($documented)),
        );

        $registered = PermissionRegistry::keys();
        sort($documented);
        sort($registered);

        $this->assertSame(
            $documented,
            $registered,
            'PermissionRegistry keys differ from docs/PERMISSION_BASELINE.md §6/§7.',
        );
    }

    /**
     * @return array{deferred_keys_must_be_absent: list<string>, permissions: list<array<string, mixed>>, roles: array<string, list<string>>}
     */
    private function loadMatrix(): array
    {
        $json = file_get_contents(self::MATRIX_PATH);
        $this->assertIsString($json, 'Cannot read docs/stage0/permission_matrix.json');

        return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    }
}
