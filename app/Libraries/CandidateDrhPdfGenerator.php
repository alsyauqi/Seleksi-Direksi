<?php

namespace App\Libraries;

use RuntimeException;
use TCPDF;

/**
 * Generates a filled-in Daftar Riwayat Hidup PDF.
 *
 * Layout uses millimetres from the top-left of an A4 page so labels, values,
 * and underlines stay aligned. Candidate data is written into the same row
 * geometry that was used to draw the form.
 */
class CandidateDrhPdfGenerator
{
    private const PAGE_W = 210.0;
    private const MARGIN_LEFT = 18.0;
    private const MARGIN_RIGHT = 18.0;
    private const VALUE_X = 92.0;
    private const ROW_H = 7.6;
    private const CELL_HEIGHT_RATIO = 1.15;
    // Raises top-aligned MultiCell text to match the normal single-line field baseline.
    private const MULTILINE_TEXT_RISE = 1.03;
    private const TABLE_ROW_H = 7.2;
    private const TABLE_HEADER_H = 8.0;

    private const SZ_LAMPIRAN  = 11;
    private const SZ_TITLE     = 14;
    private const SZ_SECTION   = 12;
    private const SZ_FIELD_NUM = 11;
    private const SZ_LABEL     = 11;
    private const SZ_TABLE_HDR = 9;
    private const SZ_BODY      = 11;
    private const SZ_DATA      = 10.5;

    private string $arialFont   = 'dejavusans';
    private string $calibriFont = 'dejavuserif';

    /** @var array<string, array{x: float, y: float, w: float, lines: int, align?: string}> */
    private array $fieldSlots = [];

    /** @var array<string, array<string, mixed>> */
    private array $tableSlots = [];

    public function generate(array $drhData, string $outputPath, ?string $photoPath = null): void
    {
        if ($photoPath === null) {
            $photoPath = $drhData['personal']['photo_path'] ?? null;
        }

        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(0, 0, 0);
        $pdf->SetAutoPageBreak(false, 0);
        $pdf->setCellHeightRatio(self::CELL_HEIGHT_RATIO);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetDrawColor(0, 0, 0);
        $pdf->SetLineWidth(0.2);

        [$this->arialFont, $this->calibriFont] = $this->resolveFontFamilies($pdf);
        $pdf->SetFont($this->calibriFont, '', self::SZ_BODY);

        $overflow = [];
        for ($pageNumber = 1; $pageNumber <= 3; $pageNumber++) {
            $this->fieldSlots = [];
            $this->tableSlots = [];
            $pdf->AddPage();
            $this->drawPageLayout($pdf, $pageNumber, $photoPath, $drhData);
            if ($pageNumber === 1) {
                $this->fillPersonalPage($pdf, $drhData);
            } elseif ($pageNumber === 2) {
                $this->fillFamilyAndCareerPage($pdf, $drhData, $overflow);
            } else {
                $this->fillExperiencePage($pdf, $drhData, $overflow);
            }
        }

        if ($overflow !== []) {
            $this->appendOverflowPages($pdf, $overflow);
        }

        $pdf->Output($outputPath, 'F');
        if (! is_file($outputPath) || filesize($outputPath) === 0) {
            throw new RuntimeException('PDF Daftar Riwayat Hidup gagal dibuat.');
        }
    }

    private function drawPageLayout(
        TCPDF $pdf,
        int $pageNumber,
        ?string $photoPath = null,
        array $drhData = []
    ): void {
        if ($pageNumber === 1) {
            $this->writePlain($pdf, self::MARGIN_LEFT, 14, 'LAMPIRAN 2', 125, $this->arialFont, 'B', self::SZ_LAMPIRAN);
            $this->writePlain($pdf, self::MARGIN_LEFT, 24, 'DAFTAR RIWAYAT HIDUP', 125, $this->calibriFont, 'B', self::SZ_TITLE);
            $this->drawPhotoBox($pdf, $photoPath);

            // $pdf->Line(self::MARGIN_LEFT, 76.0, $this->right(), 76.0);

            $y = $this->drawSectionTitle($pdf, 80.0, 'A.', 'DATA PRIBADI PELAMAR');
            $personal = is_array($drhData['personal'] ?? null) ? $drhData['personal'] : [];

            $fields = [
                ['full_name', '1.', 'Nama Lengkap', 1, false],
                ['nip', '2.', 'NIP', 1, false],
                ['birth', '3.', 'Tempat dan Tanggal Lahir', 1, false],
                ['age', '4.', 'Umur', 1, false],
                ['gender', '5.', 'Jenis Kelamin', 1, false],
                ['religion', '6.', 'Agama', 1, false],
                ['marital_status', '7.', 'Status Perkawinan', 1, false],
                ['position', '8.', 'Jabatan', 1, false],
                ['organization', '9.', 'Organisasi', 1, false],
                ['home_address', '10.', 'Alamat Rumah', $this->requiredAddressLines($pdf, (string) ($personal['home_address'] ?? '')), false],
                ['home_phone', '', 'Nomor Telepon', 1, true],
                ['mobile_phone', '', 'Nomor HP', 1, true],
                ['home_fax', '', 'Nomor Fax', 1, true],
                ['personal_email', '', 'E-mail', 1, true],
                ['office_address', '11.', 'Alamat Kantor', $this->requiredAddressLines($pdf, (string) ($personal['office_address'] ?? '')), false],
                ['office_phone', '', 'Nomor Telepon', 1, true],
                ['office_fax', '', 'Nomor Fax', 1, true],
                ['office_email', '', 'E-mail', 1, true],
            ];
            foreach ($fields as [$key, $number, $label, $lines, $indent]) {
                $y = $this->drawFieldRow($pdf, $y, $key, $number, $label, $lines, $indent);
            }
            return;
        }

        if ($pageNumber === 2) {
            $y = $this->drawFormHeader($pdf, 'DAFTAR RIWAYAT HIDUP (LANJUTAN)');
            $y = $this->drawSectionTitle($pdf, $y, 'B.', 'KETERANGAN KELUARGA');
            $this->writePlain($pdf, self::MARGIN_LEFT + 8, $y, 'Istri / Suami', 80, $this->calibriFont, 'I', self::SZ_LABEL);
            $y += 6.5;

            foreach ([
                ['spouse_name', 'Nama Lengkap'],
                ['spouse_birth', 'Tempat dan Tanggal Lahir'],
                ['spouse_occupation', 'Pekerjaan'],
            ] as [$key, $label]) {
                $y = $this->drawFieldRow($pdf, $y, $key, '', $label, 1, true);
            }

            $y += 2;
            $this->writePlain($pdf, self::MARGIN_LEFT, $y, 'Daftar Anak', 160, $this->calibriFont, 'B', self::SZ_SECTION);
            $y += 7;
            $y = $this->drawTable($pdf, 'children', $y, [
                ['key' => 'number', 'label' => 'No.', 'width' => 12, 'align' => 'C'],
                ['key' => 'name', 'label' => 'Nama', 'width' => 62],
                ['key' => 'birth_date', 'label' => 'Tanggal Lahir', 'width' => 38],
                ['key' => 'gender', 'label' => 'L/P', 'width' => 18, 'align' => 'C'],
                ['key' => 'status', 'label' => 'Status Anak', 'width' => 44],
            ], 3);

            $y += 5;
            $y = $this->drawSectionTitle($pdf, $y, 'C.', 'RIWAYAT PENDIDIKAN FORMAL');
            $y = $this->drawTable($pdf, 'education', $y, [
                ['key' => 'number', 'label' => 'No.', 'width' => 12, 'align' => 'C'],
                ['key' => 'level', 'label' => 'Jenjang', 'width' => 28],
                ['key' => 'major', 'label' => 'Jurusan', 'width' => 36],
                ['key' => 'institution', 'label' => 'Sekolah / Perguruan Tinggi', 'width' => 58],
                ['key' => 'entry_year', 'label' => 'Masuk', 'width' => 18, 'align' => 'C'],
                ['key' => 'graduation_year', 'label' => 'Lulus', 'width' => 22, 'align' => 'C'],
            ], 6);

            $y += 5;
            $y = $this->drawSectionTitle($pdf, $y, 'D.', 'PENDIDIKAN DAN PELATIHAN');
            $y = $this->drawTable($pdf, 'training', $y, [
                ['key' => 'number', 'label' => 'No.', 'width' => 12, 'align' => 'C'],
                ['key' => 'name', 'label' => 'Pendidikan dan Pelatihan', 'width' => 78],
                ['key' => 'year', 'label' => 'Tahun', 'width' => 22, 'align' => 'C'],
                ['key' => 'organizer', 'label' => 'Penyelenggara', 'width' => 62],
            ], 4);

            $y += 5;
            $y = $this->drawSectionTitle($pdf, $y, 'E.', 'PENGALAMAN KERJA');
            $this->drawTable($pdf, 'work', $y, [
                ['key' => 'number', 'label' => 'No.', 'width' => 12, 'align' => 'C'],
                ['key' => 'institution', 'label' => 'Instansi', 'width' => 70],
                ['key' => 'position', 'label' => 'Jabatan', 'width' => 70],
                ['key' => 'year', 'label' => 'Tahun', 'width' => 22, 'align' => 'C'],
            ], 3);
            return;
        }

        $y = $this->drawFormHeader($pdf, 'DAFTAR RIWAYAT HIDUP (LANJUTAN)');
        $y = $this->drawSectionTitle($pdf, $y, 'F.', 'PENGALAMAN AKTIVITAS BADAN PUBLIK');
        $y = $this->drawTable($pdf, 'public_activity', $y, [
            ['key' => 'number', 'label' => 'No.', 'width' => 12, 'align' => 'C'],
            ['key' => 'activity', 'label' => 'Aktivitas Badan Publik', 'width' => 132],
            ['key' => 'year', 'label' => 'Tahun', 'width' => 30, 'align' => 'C'],
        ], 4);

        $y += 6;
        $y = $this->drawSectionTitle($pdf, $y, 'G.', 'PENGHARGAAN/PRESTASI YANG DICAPAI');
        $y = $this->drawTable($pdf, 'awards', $y, [
            ['key' => 'number', 'label' => 'No.', 'width' => 12, 'align' => 'C'],
            ['key' => 'award', 'label' => 'Penghargaan / Prestasi', 'width' => 132],
            ['key' => 'year', 'label' => 'Tahun', 'width' => 30, 'align' => 'C'],
        ], 4);

        $y += 6;
        $y = $this->drawSectionTitle($pdf, $y, 'H.', 'PENGALAMAN ORGANISASI KEMASYARAKATAN');
        $y = $this->drawTable($pdf, 'organizations', $y, [
            ['key' => 'number', 'label' => 'No.', 'width' => 12, 'align' => 'C'],
            ['key' => 'name', 'label' => 'Nama Organisasi Kemasyarakatan', 'width' => 132],
            ['key' => 'year', 'label' => 'Tahun', 'width' => 30, 'align' => 'C'],
        ], 4);

        $y += 12;
        $this->writePlain(
            $pdf,
            self::MARGIN_LEFT,
            $y,
            'Demikian Riwayat Hidup ini dibuat dengan sebenar-benarnya dengan penuh tanggung jawab.',
            $this->contentWidth(),
            $this->calibriFont,
            '',
            self::SZ_BODY
        );

        $sigX = 118.0;
        $sigY = 230.0;
        $this->writePlain($pdf, $sigX, $sigY, 'Pelamar,', 70, $this->calibriFont, '', self::SZ_BODY);
        $this->writePlain($pdf, $sigX, $sigY + 6, $this->currentIndonesianDate(), 70, $this->calibriFont, '', self::SZ_BODY);
        $pdf->Line($sigX, $sigY + 32, $sigX + 64, $sigY + 32);
        $this->fieldSlots['signature_name'] = [
            'x' => $sigX,
            'y' => $sigY + 33.5,
            'w' => 64,
            'lines' => 1,
            'align' => 'C',
        ];
    }

    private function drawFormHeader(TCPDF $pdf, string $title): float
    {
        $this->writePlain($pdf, self::MARGIN_LEFT, 14, 'LAMPIRAN 2', $this->contentWidth(), $this->arialFont, 'B', self::SZ_LAMPIRAN);
        $this->writePlain($pdf, self::MARGIN_LEFT, 24, $title, $this->contentWidth(), $this->calibriFont, 'B', self::SZ_TITLE);
        $pdf->Line(self::MARGIN_LEFT, 31.2, $this->right(), 31.2);
        return 38.0;
    }

    private function drawSectionTitle(TCPDF $pdf, float $y, string $letter, string $title): float
    {
        $this->writePlain($pdf, self::MARGIN_LEFT, $y, $letter, 10, $this->calibriFont, 'B', self::SZ_SECTION);
        $this->writePlain($pdf, self::MARGIN_LEFT + 10, $y, $title, $this->contentWidth() - 10, $this->calibriFont, 'B', self::SZ_SECTION);
        return $y + 8.5;
    }

    private function drawFieldRow(
        TCPDF $pdf,
        float $y,
        string $key,
        string $number,
        string $label,
        int $lines,
        bool $indent
    ): float {
        $labelX = $indent ? self::MARGIN_LEFT + 16 : self::MARGIN_LEFT + 8;
        if ($number !== '') {
            $this->writePlain($pdf, self::MARGIN_LEFT, $y, $number, 8, $this->calibriFont, 'B', self::SZ_FIELD_NUM);
        }
        $this->writePlain($pdf, $labelX, $y, $label, self::VALUE_X - $labelX - 3, $this->calibriFont, '', self::SZ_LABEL);

        $lineY = $y + 4.6;
        for ($i = 0; $i < $lines; $i++) {
            $pdf->Line(self::VALUE_X, $lineY + ($i * self::ROW_H), $this->right(), $lineY + ($i * self::ROW_H));
        }

        $this->fieldSlots[$key] = [
            'x' => self::VALUE_X + 0.8,
            'y' => $y - 0.4,
            'w' => $this->right() - self::VALUE_X - 1.6,
            'lines' => $lines,
        ];

        return $y + (self::ROW_H * $lines);
    }

    protected function requiredAddressLines(TCPDF $pdf, string $address): int
    {
        $address = trim($address);
        if ($address === '') {
            return 2;
        }

        $pdf->SetFont($this->calibriFont, '', self::SZ_DATA);

        return max(2, $pdf->getNumLines($address, $this->right() - self::VALUE_X - 1.6));
    }

    /**
     * @param list<array{key: string, label: string, width: float, align?: string}> $columns
     */
    private function drawTable(TCPDF $pdf, string $name, float $y, array $columns, int $rows): float
    {
        $x = self::MARGIN_LEFT;
        $width = array_sum(array_column($columns, 'width'));
        $headerH = self::TABLE_HEADER_H;
        $rowH = self::TABLE_ROW_H;
        $height = $headerH + ($rowH * $rows);

        $pdf->SetFillColor(245, 245, 245);
        $pdf->Rect($x, $y, $width, $headerH, 'F');
        $pdf->Rect($x, $y, $width, $height);

        $colX = $x;
        foreach ($columns as $column) {
            $this->writePlain(
                $pdf,
                $colX + 1.2,
                $y + 1.8,
                $column['label'],
                $column['width'] - 2.4,
                $this->calibriFont,
                'B',
                self::SZ_TABLE_HDR
            );
            $colX += $column['width'];
            if ($colX < $x + $width) {
                $pdf->Line($colX, $y, $colX, $y + $height);
            }
        }

        for ($i = 1; $i <= $rows; $i++) {
            $lineY = $y + $headerH + ($i * $rowH);
            if ($i < $rows) {
                $pdf->Line($x, $lineY, $x + $width, $lineY);
            }
        }
        $pdf->Line($x, $y + $headerH, $x + $width, $y + $headerH);

        $this->tableSlots[$name] = [
            'x' => $x,
            'y' => $y,
            'header_h' => $headerH,
            'row_h' => $rowH,
            'capacity' => $rows,
            'columns' => $columns,
        ];

        return $y + $height;
    }

    private function fillPersonalPage(TCPDF $pdf, array $drhData): void
    {
        $p = is_array($drhData['personal'] ?? null) ? $drhData['personal'] : [];

        $this->fillSlot($pdf, 'full_name', (string) ($p['full_name'] ?? ''));
        $this->fillSlot($pdf, 'nip', (string) ($p['nip'] ?? ''));
        $this->fillSlot($pdf, 'birth', $this->birthPlaceAndDate($p));
        $this->fillSlot($pdf, 'age', (string) ($p['age'] ?? ''));
        $this->fillSlot($pdf, 'gender', $this->displayGender((string) ($p['gender'] ?? '')));
        $this->fillSlot($pdf, 'religion', (string) ($p['religion'] ?? ''));
        $this->fillSlot($pdf, 'marital_status', (string) ($p['marital_status'] ?? ''));
        $this->fillSlot($pdf, 'position', (string) ($p['position'] ?? ''));
        $this->fillSlot($pdf, 'organization', $this->firstFilled($p, ['organization', 'institution']));
        $this->fillSlot($pdf, 'home_address', (string) ($p['home_address'] ?? ''), true);
        $this->fillSlot($pdf, 'home_phone', $this->firstFilled($p, ['home_phone', 'phone']));
        $this->fillSlot($pdf, 'mobile_phone', $this->firstFilled($p, ['mobile_phone', 'mobile']));
        $this->fillSlot($pdf, 'home_fax', (string) ($p['home_fax'] ?? ''));
        $this->fillSlot($pdf, 'personal_email', $this->firstFilled($p, ['personal_email', 'email']));
        $this->fillSlot($pdf, 'office_address', (string) ($p['office_address'] ?? ''), true);
        $this->fillSlot($pdf, 'office_phone', (string) ($p['office_phone'] ?? ''));
        $this->fillSlot($pdf, 'office_fax', (string) ($p['office_fax'] ?? ''));
        $this->fillSlot($pdf, 'office_email', (string) ($p['office_email'] ?? ''));
    }

    private function fillFamilyAndCareerPage(TCPDF $pdf, array $drhData, array &$overflow): void
    {
        $spouse = is_array($drhData['spouse'] ?? null) ? $drhData['spouse'] : [];
        $this->fillSlot($pdf, 'spouse_name', (string) ($spouse['name'] ?? ''));
        $this->fillSlot($pdf, 'spouse_birth', $this->birthPlaceAndDate($spouse));
        $this->fillSlot($pdf, 'spouse_occupation', (string) ($spouse['occupation'] ?? ''));

        $this->fillTable($pdf, $drhData['children'] ?? [], 'children', $overflow, [
            'name' => 'Nama',
            'birth_date' => 'Tanggal lahir',
            'gender' => 'L/P',
            'status' => 'Status anak',
        ]);
        $this->fillTable($pdf, $drhData['education'] ?? [], 'education', $overflow, [
            'level' => 'Jenjang pendidikan',
            'major' => 'Jurusan',
            'institution' => 'Sekolah/perguruan tinggi',
            'entry_year' => 'Tahun masuk',
            'graduation_year' => 'Tahun lulus',
        ]);
        $this->fillTable($pdf, $drhData['training'] ?? [], 'training', $overflow, [
            'name' => 'Pendidikan/pelatihan',
            'year' => 'Tahun',
            'organizer' => 'Penyelenggara',
        ]);
        $this->fillTable($pdf, $drhData['work'] ?? [], 'work', $overflow, [
            'institution' => 'Instansi',
            'position' => 'Jabatan',
            'year' => 'Tahun',
        ], static function (array $row): array {
            if (! isset($row['year']) || trim((string) $row['year']) === '') {
                $start = trim((string) ($row['start_year'] ?? ''));
                $end   = trim((string) ($row['end_year'] ?? ''));
                $row['year'] = trim($start . ($start !== '' && $end !== '' ? '–' : '') . $end);
            }
            return $row;
        });
    }

    private function fillExperiencePage(TCPDF $pdf, array $drhData, array &$overflow): void
    {
        $this->fillTable($pdf, $drhData['public_activity'] ?? [], 'public_activity', $overflow, [
            'activity' => 'Aktivitas badan publik',
            'year' => 'Tahun',
        ]);
        $this->fillTable($pdf, $drhData['awards'] ?? [], 'awards', $overflow, [
            'award' => 'Penghargaan/prestasi',
            'year' => 'Tahun',
        ], static function (array $row): array {
            if (! isset($row['award']) || trim((string) $row['award']) === '') {
                $row['award'] = (string) ($row['name'] ?? '');
            }
            return $row;
        });
        $this->fillTable($pdf, $drhData['organizations'] ?? [], 'organizations', $overflow, [
            'name' => 'Organisasi kemasyarakatan',
            'year' => 'Tahun',
        ]);

        $this->fillSlot($pdf, 'signature_name', (string) ($drhData['personal']['full_name'] ?? ''));
    }

    /**
     * @param array<string, string> $labels
     * @param null|callable(array): array $normalizer
     */
    private function fillTable(
        TCPDF $pdf,
        mixed $rows,
        string $section,
        array &$overflow,
        array $labels,
        ?callable $normalizer = null
    ): void {
        if (! is_array($rows) || ! isset($this->tableSlots[$section])) {
            return;
        }

        $layout = $this->tableSlots[$section];
        $rows = array_values(array_filter($rows, static fn ($r) => is_array($r)));
        if ($normalizer !== null) {
            $rows = array_map($normalizer, $rows);
        }

        $capacity = (int) $layout['capacity'];
        foreach (array_slice($rows, 0, $capacity) as $index => $row) {
            $rowY = $layout['y'] + $layout['header_h'] + ($index * $layout['row_h']) + 1.4;
            $colX = $layout['x'];
            foreach ($layout['columns'] as $column) {
                $key = $column['key'];
                if ($key === 'number') {
                    $value = (string) ($index + 1);
                } else {
                    $raw = $row[$key] ?? '';
                    $value = is_scalar($raw) ? $this->formatTableValue($key, (string) $raw) : '';
                }
                $this->writeFitted(
                    $pdf,
                    $colX + 1.1,
                    $rowY,
                    $value,
                    $column['width'] - 2.2,
                    $this->calibriFont,
                    '',
                    9,
                    $column['align'] ?? 'L'
                );
                $colX += $column['width'];
            }
        }

        if (count($rows) > $capacity) {
            $overflow[$section] = [
                'title'  => $section,
                'labels' => $labels,
                'rows'   => array_slice($rows, $capacity),
            ];
        }
    }

    private function appendOverflowPages(TCPDF $pdf, array $overflow): void
    {
        $pdf->SetAutoPageBreak(true, 18);
        $pdf->AddPage('P', 'A4');
        $this->writeAppendixHeader($pdf);

        foreach ($overflow as $section) {
            if ($pdf->GetY() > 255) {
                $pdf->AddPage('P', 'A4');
                $this->writeAppendixHeader($pdf);
            }

            $title = ucwords(str_replace('_', ' ', $section['title']));
            $pdf->SetFont($this->calibriFont, 'B', 11);
            $pdf->SetXY(18, $pdf->GetY());
            $pdf->Cell(174, 7, $title . ' (lanjutan)', 0, 1, 'L');
            $pdf->SetFont($this->calibriFont, '', 10);

            foreach ($section['rows'] as $index => $row) {
                $parts = [];
                foreach ($section['labels'] as $key => $label) {
                    $value = $row[$key] ?? '';
                    if (is_scalar($value) && trim((string) $value) !== '') {
                        $parts[] = $label . ': ' . trim((string) $value);
                    }
                }
                if ($parts === []) {
                    continue;
                }
                $text = ($index + 1) . '. ' . implode(' | ', $parts);
                $pdf->SetXY(20, $pdf->GetY());
                $pdf->MultiCell(174, 5, $text, 0, 'L', false, 1);
                $pdf->Ln(1);
            }
            $pdf->Ln(3);
        }
    }

    private function writeAppendixHeader(TCPDF $pdf): void
    {
        $pdf->SetFont($this->calibriFont, 'B', 13);
        $pdf->SetXY(18, 16);
        $pdf->Cell(174, 8, 'DAFTAR RIWAYAT HIDUP - DATA LANJUTAN', 0, 1, 'C');
        $pdf->Line(18, 26, 192, 26);
        $pdf->SetFont($this->calibriFont, '', 10);
        $pdf->SetY(32);
    }

    private function fillSlot(TCPDF $pdf, string $key, string $value, bool $wrap = false): void
    {
        if (! isset($this->fieldSlots[$key])) {
            return;
        }
        $slot = $this->fieldSlots[$key];
        $value = trim($value);
        if ($value === '') {
            return;
        }

        if ($wrap && $slot['lines'] > 1) {
            $pdf->SetFont($this->calibriFont, '', self::SZ_DATA);
            $textY = $slot['y'] - self::MULTILINE_TEXT_RISE;
            $pdf->SetXY($slot['x'], $textY);
            $pdf->setCellHeightRatio((self::ROW_H * 72 / 25.4) / self::SZ_DATA);
            try {
                $pdf->MultiCell(
                    $slot['w'],
                    self::ROW_H,
                    $value,
                    0,
                    'L',
                    false,
                    1,
                    $slot['x'],
                    $textY,
                    true,
                    0,
                    false,
                    true,
                    self::ROW_H * $slot['lines'],
                    'T',
                    false
                );
            } finally {
                $pdf->setCellHeightRatio(self::CELL_HEIGHT_RATIO);
            }
            return;
        }

        $this->writeFitted(
            $pdf,
            $slot['x'],
            $slot['y'],
            $value,
            $slot['w'],
            $this->calibriFont,
            '',
            self::SZ_DATA,
            $slot['align'] ?? 'L'
        );
    }

    private function writePlain(
        TCPDF $pdf,
        float $x,
        float $y,
        string $value,
        float $maxWidth,
        string $family,
        string $style,
        float $fontSize,
        string $align = 'L'
    ): void {
        $value = trim(str_replace(["\r", "\n"], ' ', $value));
        if ($value === '') {
            return;
        }
        $this->writeFitted($pdf, $x, $y, $value, $maxWidth, $family, $style, $fontSize, $align);
    }

    private function drawPhotoBox(TCPDF $pdf, ?string $photoPath): void
    {
        $photoW = 40.0;
        $photoH = 60.0;
        $photoX = self::PAGE_W - self::MARGIN_RIGHT - $photoW; // 152.0 mm
        $photoY = 14.0;

        $redR = 218;
        $redG = 37;
        $redB = 28;

        $hasImage = false;
        if ($photoPath !== null && is_file($photoPath)) {
            $imageInfo = @getimagesize($photoPath);
            if ($imageInfo !== false && in_array($imageInfo[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
                $hasImage = true;
            }
        }

        if ($hasImage && $photoPath !== null) {
            // Draw solid red background behind image (guarantees official red background)
            $pdf->SetFillColor($redR, $redG, $redB);
            $pdf->Rect($photoX, $photoY, $photoW, $photoH, 'F');

            try {
                $pdf->Image(
                    $photoPath,
                    $photoX,
                    $photoY,
                    $photoW,
                    $photoH,
                    '',
                    '',
                    '',
                    false,
                    300,
                    '',
                    false,
                    false,
                    0,
                    'CM'
                );
            } catch (\Throwable $e) {
                $hasImage = false;
            }
        }

        if (! $hasImage) {
            // Subtle placeholder box when no photo is uploaded
            $pdf->SetFillColor(250, 250, 250);
            $pdf->Rect($photoX, $photoY, $photoW, $photoH, 'F');
        }

        // Draw crisp border around 4 x 6 cm photo box
        $pdf->SetDrawColor(0, 0, 0);
        $pdf->SetLineWidth(0.25);
        $pdf->Rect($photoX, $photoY, $photoW, $photoH, 'D');
    }

    private function writeFitted(
        TCPDF $pdf,
        float $x,
        float $y,
        string $value,
        float $maxWidth,
        string $family,
        string $style,
        float $fontSize,
        string $align = 'L'
    ): void {
        $value = trim(str_replace(["\r", "\n"], ' ', $value));
        if ($value === '') {
            return;
        }

        for ($size = $fontSize; $size >= 8; $size -= 0.5) {
            $pdf->SetFont($family, $style, $size);
            if ($pdf->GetStringWidth($value) <= $maxWidth) {
                break;
            }
        }

        $height = max(4.2, $size * 0.42);
        $pdf->SetXY($x, $y);
        $pdf->Cell($maxWidth, $height, $value, 0, 0, $align, false, '', 0, true, 'T', 'M');
    }

    private function birthPlaceAndDate(array $section): string
    {
        $city = (string) ($section['birth_city'] ?? '');
        if ($city === 'other') {
            $city = (string) ($section['birth_city_other'] ?? '');
        }
        $province = (string) ($section['birth_province'] ?? '');
        $date     = (string) ($section['birth_date'] ?? '');

        $place = implode(', ', array_filter([$city, $province], static fn ($p) => $p !== ''));
        if ($date !== '') {
            $parsedDate = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
            $place .= ($place === '' ? '' : ', ') . ($parsedDate ? $parsedDate->format('d-m-Y') : $date);
        }

        return $place;
    }

    private function formatTableValue(string $key, string $value): string
    {
        if ($key !== 'birth_date' || $value === '') {
            return $value;
        }
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date ? $date->format('d-m-Y') : $value;
    }

    private function displayGender(string $value): string
    {
        $normalized = strtolower(trim($value));
        return match ($normalized) {
            'laki-laki', 'laki laki', 'l' => 'Laki-laki',
            'perempuan', 'p' => 'Perempuan',
            default => $value,
        };
    }

    /**
     * @param list<string> $keys
     */
    private function firstFilled(array $data, array $keys): string
    {
        foreach ($keys as $key) {
            $value = $data[$key] ?? '';
            if (is_scalar($value) && trim((string) $value) !== '') {
                return trim((string) $value);
            }
        }
        return '';
    }

    private function currentIndonesianDate(): string
    {
        $date   = new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jakarta'));
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        return $date->format('j') . ' ' . $months[(int) $date->format('n')] . ' ' . $date->format('Y');
    }

    private function right(): float
    {
        return self::PAGE_W - self::MARGIN_RIGHT;
    }

    private function contentWidth(): float
    {
        return self::PAGE_W - self::MARGIN_LEFT - self::MARGIN_RIGHT;
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function resolveFontFamilies(TCPDF $pdf): array
    {
        $arial   = $this->resolveFont($pdf, 'dejavusans', '', [], 'helvetica');
        $calibri = $this->resolveFont($pdf, 'dejavuserif', '', [], 'helvetica');
        return [$arial, $calibri];
    }

    private function resolveFont(TCPDF $pdf, string $name, string $ttfPath, array $extraTtf, string $fallback): string
    {
        try {
            $pdf->SetFont($name, '', 10);
            return $name;
        } catch (\Throwable) {
            if (is_file($ttfPath) && class_exists(\TCPDF_FONTS::class)) {
                try {
                    \TCPDF_FONTS::addTTFfont($ttfPath, 'TrueTypeUnicode', '', 96);
                    foreach ($extraTtf as $extra) {
                        if (is_file($extra)) {
                            \TCPDF_FONTS::addTTFfont($extra, 'TrueTypeUnicode', '', 96);
                        }
                    }
                    $pdf->SetFont($name, '', 10);
                    return $name;
                } catch (\Throwable) {
                }
            }
            return $fallback;
        }
    }
}
