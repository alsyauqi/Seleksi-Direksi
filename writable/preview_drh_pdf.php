<?php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/Libraries/CandidateDrhPdfGenerator.php';

$generator = new App\Libraries\CandidateDrhPdfGenerator();
$output = __DIR__ . '/preview_drh.pdf';

$generator->generate([
    'personal' => [
        'full_name'      => 'Ali Syauqi',
        'nip'            => '9888989',
        'birth_city'     => 'Kabupaten Blora',
        'birth_province' => 'Jawa Tengah',
        'birth_date'     => '1999-10-10',
        'age'            => '27 tahun 0 bulan',
        'gender'         => 'laki-laki',
        'religion'       => 'Islam',
        'marital_status' => 'Belum kawin',
        'position'       => 'Direktur Utama',
        'organization'   => 'LPP RRI',
        'home_address'   => 'Jl. Merdeka No. 12, Blora, Jawa Tengah',
        'home_phone'     => '0213840001',
        'mobile_phone'   => '081234567890',
        'personal_email' => 'ali@example.test',
        'office_address' => 'Gedung RRI Lantai 7, Jakarta Pusat',
        'office_phone'   => '0213840002',
        'office_email'   => 'ali@rri.co.id',
    ],
    'spouse' => [
        'name'           => '',
        'occupation'     => '',
    ],
    'children' => [
        ['name' => 'Rizky Pratama', 'birth_date' => '2005-08-17', 'gender' => 'L', 'status' => 'Anak Kandung'],
    ],
    'education' => [
        ['level' => 'S1', 'major' => 'Ilmu Komunikasi', 'institution' => 'Universitas Indonesia', 'entry_year' => '2017', 'graduation_year' => '2021'],
    ],
    'training' => [
        ['name' => 'Pelatihan Kepemimpinan Nasional', 'organizer' => 'LAN RI', 'year' => '2020'],
    ],
    'work' => [
        ['position' => 'Kepala Stasiun', 'institution' => 'RRI Jakarta', 'year' => '2018-2023'],
    ],
    'public_activity' => [
        ['activity' => 'Anggota Dewan Pengawas', 'year' => '2024'],
    ],
    'awards' => [
        ['award' => 'Satyalancana Karya Satya XX', 'year' => '2022'],
    ],
    'organizations' => [
        ['name' => 'Ikatan Sarjana Komunikasi Indonesia', 'year' => '2019'],
    ],
], $output);

echo $output . PHP_EOL . filesize($output) . PHP_EOL;
