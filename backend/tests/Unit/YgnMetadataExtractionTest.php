<?php

namespace Tests\Unit;

use App\Http\Controllers\PdfController;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

class YgnMetadataExtractionTest extends TestCase
{
    #[DataProvider('metadataSamples')]
    public function test_it_keeps_present_values_when_the_paired_field_is_blank(
        string $text,
        array $expected
    ): void {
        $method = new ReflectionMethod(PdfController::class, 'extractDocumentMetadata');
        $metadata = $method->invoke(new PdfController(), $text);

        foreach ($expected as $key => $value) {
            $this->assertSame($value, $metadata[$key], $key);
        }
    }

    public static function metadataSamples(): array
    {
        return [
            'blank licence in standard YGN layout' => [
                <<<'TEXT'
1. Importer (Name & Address) 2. Registration No/ Valid Date 7. Licence No.
137465841 (12/08/2028)
PRO 1 (MYANMAR) COMPANY LIMITED Republic of the Union of Myanmar
No.(76), Lanthit Street, Nant Thar Kone Quarter/ Yangon/ Insein Ministry of Commerce
T/s, Yangon Region,MYANMAR - Department of Trade
3. Consignor (Name & Address)
SCG CERAMICS PUBLIC COMPANY LIMITED IMPORT LICENCE
TEXT,
                [
                    'licence' => '',
                    'document_date' => '',
                    'registration_valid_date' => '137465841 (12/08/2028)',
                    'importer' => 'PRO 1 (MYANMAR) COMPANY LIMITED Republic of the Union of Myanmar No.(76), Lanthit Street, Nant Thar Kone Quarter/ Yangon/ Insein Ministry of Commerce T/s, Yangon Region,MYANMAR - Department of Trade',
                ],
            ],
            'complete paired values' => [
                <<<'TEXT'
4. Last Date of Import 8. Country Whence Consigned
16/03/2026 THAILAND
6. Place/Port of Discharge 12. Total CIF Value (Kyats)
Yangon 109,906,516.5000
11. Value THB 1649010.0000
TEXT,
                [
                    'last_date_of_import' => '16/03/2026',
                    'country_whence_consigned' => 'THAILAND',
                    'place_port_of_discharge' => 'Yangon',
                    'total_cif_kyats' => '109,906,516.5000',
                    'value_currency' => 'THB',
                ],
            ],
            'blank date and cif value' => [
                <<<'TEXT'
4. Last Date of Import 8. Country Whence Consigned
THAILAND
6. Place/Port of Discharge 12. Total CIF Value (Kyats)
Yangon
11. Value USD 311500.0000
TEXT,
                [
                    'last_date_of_import' => '',
                    'country_whence_consigned' => 'THAILAND',
                    'place_port_of_discharge' => 'Yangon',
                    'total_cif_kyats' => '',
                    'value_currency' => 'USD',
                ],
            ],
        ];
    }
}
