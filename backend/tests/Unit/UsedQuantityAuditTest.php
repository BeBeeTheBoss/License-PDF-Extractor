<?php

namespace Tests\Unit;

use App\Http\Controllers\PdfController;
use Carbon\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

class UsedQuantityAuditTest extends TestCase
{
    #[DataProvider('quantitySamples')]
    public function test_it_identifies_non_zero_used_quantities($value, bool $expected): void
    {
        $method = new ReflectionMethod(PdfController::class, 'isNonZeroQuantity');

        $this->assertSame($expected, $method->invoke(new PdfController(), $value));
    }

    public static function quantitySamples(): array
    {
        return [
            'empty' => ['', false],
            'integer zero' => ['0', false],
            'decimal zero' => ['0.0000', false],
            'sheet text zero' => ["'0.0000", false],
            'formatted positive number' => ['1,250.5000', true],
            'negative number' => ['-2', true],
            'unexpected text' => ['N/A', true],
        ];
    }

    #[DataProvider('dateSamples')]
    public function test_it_matches_supported_sheet_dates(string $value, bool $expected): void
    {
        $method = new ReflectionMethod(PdfController::class, 'sheetDateMatches');
        $target = Carbon::create(2026, 8, 9, 0, 0, 0, 'Asia/Yangon');

        $this->assertSame($expected, $method->invoke(new PdfController(), $value, $target));
    }

    public static function dateSamples(): array
    {
        return [
            'day month year' => ['09/08/2026', true],
            'unpadded day month year' => ['9/8/2026', true],
            'ISO date' => ['2026-08-09', true],
            'short month name' => ['Aug 9, 2026', true],
            'different day' => ['08/08/2026', false],
            'invalid date' => ['not-a-date', false],
            'empty date' => ['', false],
        ];
    }
}
