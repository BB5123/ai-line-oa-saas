<?php

namespace Tests\Unit;

use App\Domain\Authorization\RoleMatrix;
use PHPUnit\Framework\TestCase;

class RoleMatrixTest extends TestCase
{
    private const MATRIX_PATH = __DIR__.'/../../../docs/stage0/permission_matrix.json';

    public function test_every_cell_in_the_full_grid_matches_the_json(): void
    {
        $matrix = $this->loadMatrix();
        $roles = array_merge($matrix['roles']['tenant'], $matrix['roles']['platform']);
        $checked = 0;

        foreach ($matrix['permissions'] as $row) {
            foreach ($roles as $role) {
                $checked++;
                $expected = $row[$role] ?? null;

                $this->assertSame(
                    $expected,
                    RoleMatrix::cell($role, $row['key']),
                    "Cell mismatch for {$role} / {$row['key']}",
                );
            }
        }

        $this->assertSame(513, $checked, 'Expected 513 cells: 9 roles x 57 keys.');
    }

    public function test_json_contains_285_tenant_role_cells_and_147_non_null_cells(): void
    {
        $matrix = $this->loadMatrix();
        $tenantCells = 0;
        $nonNull = 0;

        foreach ($matrix['permissions'] as $row) {
            foreach ($matrix['roles']['tenant'] as $role) {
                $tenantCells++;
                if (isset($row[$role])) {
                    $nonNull++;
                }
            }
        }

        $this->assertSame(285, $tenantCells, 'Tenant roles x all 57 keys.');
        $this->assertSame(147, $nonNull + $this->platformNonNull($matrix), 'Non-null cells across the whole matrix.');
    }

    private function platformNonNull(array $matrix): int
    {
        $count = 0;
        foreach ($matrix['permissions'] as $row) {
            foreach ($matrix['roles']['platform'] as $role) {
                if (isset($row[$role])) {
                    $count++;
                }
            }
        }

        return $count;
    }

    public function test_conditional_and_jit_cells_are_never_granted(): void
    {
        $matrix = $this->loadMatrix();
        $roles = array_merge($matrix['roles']['tenant'], $matrix['roles']['platform']);
        $seen = 0;

        foreach ($matrix['permissions'] as $row) {
            foreach ($roles as $role) {
                if (! in_array($row[$role] ?? null, ['C', 'J'], true)) {
                    continue;
                }

                $seen++;
                $this->assertFalse(RoleMatrix::grants($role, $row['key']), "{$row[$role]} must not be a default grant: {$role} / {$row['key']}");
            }
        }

        $this->assertGreaterThan(0, $seen);
    }

    public function test_total_granted_pairs_is_140(): void
    {
        $total = 0;

        foreach (RoleMatrix::roleKeys() as $role) {
            $total += count(RoleMatrix::grantedKeys($role));
        }

        $this->assertSame(140, $total);
    }

    /**
     * @return array{permissions: list<array<string, mixed>>, roles: array{tenant: list<string>, platform: list<string>}, deferred_keys_must_be_absent: list<string>}
     */
    private function loadMatrix(): array
    {
        $json = file_get_contents(self::MATRIX_PATH);
        $this->assertIsString($json, 'Cannot read docs/stage0/permission_matrix.json');

        return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    }
}
