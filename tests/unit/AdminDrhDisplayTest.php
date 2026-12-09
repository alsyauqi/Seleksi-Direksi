<?php

use App\Controllers\Admin;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class AdminDrhDisplayTest extends CIUnitTestCase
{
    public function testBirthCityRegionCodeIsDisplayedAsItsName(): void
    {
        $admin = new class extends Admin {
            public function formatBirthCities(array $drhData, array $regions): array
            {
                return $this->formatDrhBirthCityCodes($drhData, $regions);
            }
        };
        $drhData = [
            'personal' => [
                'birth_province' => 'DKI Jakarta',
                'birth_city' => '31.75',
            ],
        ];
        $regions = [
            'provinces' => [
                [
                    'name' => 'DKI Jakarta',
                    'cities' => [
                        ['code' => '31.75', 'name' => 'Kota Administrasi Jakarta Timur'],
                    ],
                ],
            ],
        ];

        $formatted = $admin->formatBirthCities($drhData, $regions);

        $this->assertSame('Kota Administrasi Jakarta Timur', $formatted['personal']['birth_city']);
    }
}
