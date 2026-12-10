<?php

namespace Tests\Unit;

use App\Support\BerkasProgram\ProgramCatalog;
use PHPUnit\Framework\TestCase;

class ProgramCatalogTest extends TestCase
{
    public function test_z_auto_is_in_the_economic_productive_program_catalog(): void
    {
        $program = ProgramCatalog::findProgram('z_auto');

        self::assertNotNull($program);
        self::assertSame('ekonomi', $program['bidang']);
        self::assertSame('Program Z-Auto', $program['name']);
        self::assertContains('z-auto', $program['keywords']);
    }
}
