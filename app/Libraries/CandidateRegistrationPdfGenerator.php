<?php

namespace App\Libraries;

use RuntimeException;
use TCPDF;

/**
 * Generates a filled-in Formulir Pendaftaran PDF (Lampiran 1).
 *
 * Coordinates are millimetres from the top-left of an A4 page and follow the
 * layout of public/FormPendaftaran.pdf.
 */
class CandidateRegistrationPdfGenerator
{
    private const FONT = 'helvetica';
    private const SZ_BODY = 12;
    private const SZ_DATA = 11;

    private const NUMBER_X = 25.4;
    private const LABEL_X = 35.0;
    private const COLON_X = 89.0;
    private const VALUE_X = 91.5;
    private const RIGHT_X = 190.0;

    public function generate(array $form, string $outputPath): void
    {
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(0, 0, 0);
        $pdf->SetAutoPageBreak(false, 0);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetDrawColor(0, 0, 0);
        $pdf->AddPage();

        $this->drawHeader($pdf);

        $this->drawValueRow($pdf, 85.4, '1.', 'Nama lengkap sesuai KTP', $this->value($form, 'full_name'));
        $this->drawValueRow($pdf, 95.6, '2.', 'Tempat, tanggal lahir', $this->birthPlaceAndDate($form));
        $this->drawGenderRow($pdf, 106.2, $this->value($form, 'gender'));
        $this->drawValueRow($pdf, 116.8, '4.', 'Pekerjaan', $this->value($form, 'occupation'));
        $this->drawValueRow($pdf, 127.0, '5.', 'Jabatan', $this->value($form, 'job_title'));
        $this->drawValueRow($pdf, 137.6, '6.', 'Pendidikan terakhir/', $this->educationAndMajor($form));
        $this->writeText($pdf, self::LABEL_X, 143.2, 'Jurusan', 50);
        $this->drawValueRow($pdf, 153.8, '7.', 'NPWP', $this->value($form, 'npwp'));
        $this->drawAddressRows($pdf, 159.1, $this->value($form, 'address'));
        $this->drawValueRow($pdf, 170.3, '', 'No. Telp,  HP', $this->phones($form));
        $this->drawValueRow($pdf, 175.9, '', 'Email', $this->value($form, 'email'));
        $this->drawPositionRows($pdf, 181.5, $this->value($form, 'position'));
        $this->drawSignature($pdf, $form);

        $pdf->Output($outputPath, 'F');
        if (! is_file($outputPath) || filesize($outputPath) === 0) {
            throw new RuntimeException('PDF Form Pendaftaran gagal dibuat.');
        }
    }

    private function drawHeader(TCPDF $pdf): void
    {
        $this->writeText($pdf, 24.0, 26.0, 'Lampiran 1:', 60);

        // JPEG avoids TCPDF's GD/Imagick requirement for PNG images with an alpha channel.
        $logoPath = FCPATH . 'Logo_RRI_pdf.jpg';
        if (is_file($logoPath)) {
            $pdf->Image($logoPath, 82.5, 33.0, 45.0, 30.0, 'JPG', '', '', false, 300, '', false, false, 0, 'CM');
        }

        $pdf->SetFont(self::FONT, 'B', self::SZ_BODY);
        foreach (['FORMULIR PENDAFTARAN', 'SELEKSI CALON DEWAN DIREKSI LPP RRI', 'PERIODE 2021-2026'] as $index => $line) {
            $pdf->SetXY(20.0, 65.6 + ($index * 4.95));
            $pdf->Cell(170.0, 4.9, $line, 0, 0, 'C', false, '', 0, false, 'T', 'T');
        }
    }

    private function drawValueRow(TCPDF $pdf, float $y, string $number, string $label, string $value): void
    {
        $this->drawLabel($pdf, $y, $number, $label);
        $this->writeText($pdf, self::COLON_X, $y, ':', 3);
        $this->drawDottedLine($pdf, $y + 4.6);
        $this->writeFitted($pdf, self::VALUE_X + 1.0, $y - 0.2, $value, self::RIGHT_X - self::VALUE_X - 1.0);
    }

    private function drawAddressRows(TCPDF $pdf, float $y, string $address): void
    {
        $this->drawLabel($pdf, $y, '8.', 'Alamat lengkap');
        $this->writeText($pdf, self::COLON_X, $y, ':', 3);
        $this->drawDottedLine($pdf, $y + 4.6);
        $this->drawDottedLine($pdf, $y + 10.2);

        $address = trim(preg_replace('/\s+/u', ' ', $address) ?? '');
        if ($address === '') {
            return;
        }

        $width = self::RIGHT_X - self::VALUE_X - 1.0;
        $pdf->SetFont(self::FONT, '', self::SZ_DATA);
        $firstLine = '';
        $words = explode(' ', $address);
        while ($words !== [] && $pdf->GetStringWidth(ltrim($firstLine . ' ' . $words[0])) <= $width) {
            $firstLine = ltrim($firstLine . ' ' . array_shift($words));
        }
        if ($firstLine === '') {
            $firstLine = (string) array_shift($words);
        }

        $this->writeFitted($pdf, self::VALUE_X + 1.0, $y - 0.2, $firstLine, $width);
        $this->writeFitted($pdf, self::VALUE_X + 1.0, $y + 5.4, implode(' ', $words), $width);
    }

    private function drawLabel(TCPDF $pdf, float $y, string $number, string $label): void
    {
        if ($number !== '') {
            $this->writeText($pdf, self::NUMBER_X, $y, $number, 9);
        }
        $this->writeText($pdf, self::LABEL_X, $y, $label, self::COLON_X - self::LABEL_X - 1);
    }

    private function drawGenderRow(TCPDF $pdf, float $y, string $gender): void
    {
        $this->drawLabel($pdf, $y, '3.', 'Jenis kelamin');
        $this->writeText($pdf, self::COLON_X, $y, ':', 3);

        $normalized = strtolower(trim($gender));
        $this->drawCheckbox($pdf, 98.0, $y + 0.6, $normalized === 'laki-laki');
        $this->writeText($pdf, 106.2, $y, 'Laki-laki /', 30);
        $this->drawCheckbox($pdf, 125.6, $y + 0.6, $normalized === 'perempuan');
        $this->writeText($pdf, 133.7, $y, 'Perempuan', 30);
    }

    private function drawPositionRows(TCPDF $pdf, float $y, string $selectedPosition): void
    {
        $this->drawLabel($pdf, $y, '9.', 'Posisi yang dilamar');
        $this->writeText($pdf, self::COLON_X, $y, ': Harap centang salah satu.', 80);

        $columns = [
            ['x' => self::VALUE_X + 1.0, 'width' => 44.0],
            ['x' => 144.5, 'width' => self::RIGHT_X - 144.5 - 7.0],
        ];
        foreach (array_values(CandidatePosition::all()) as $index => $position) {
            $column = $columns[$index % 2];
            $rowY = $y + 5.9 + (intdiv($index, 2) * 5.7);
            $this->drawCheckbox($pdf, $column['x'], $rowY + 0.6, $position === $selectedPosition);
            $this->writeFitted($pdf, $column['x'] + 7.0, $rowY, $position, $column['width']);
        }
    }

    private function drawSignature(TCPDF $pdf, array $form): void
    {
        $place = $this->value($form, 'sign_city');
        $date = $this->indonesianDate($this->value($form, 'signed_at'));
        $this->writeFitted($pdf, 110.0, 217.3, ($place !== '' ? $place . ', ' : '') . $date, 80.0, self::SZ_BODY, 'C');

        $pdf->SetFont(self::FONT, 'B', self::SZ_BODY);
        $pdf->SetXY(110.0, 222.2);
        $pdf->Cell(80.0, 4.9, 'Pendaftar,', 0, 0, 'C', false, '', 0, false, 'T', 'T');

        $pdf->SetLineStyle(['width' => 0.25, 'dash' => 0, 'color' => [0, 0, 0]]);
        $pdf->Line(117.8, 246.6, 178.0, 246.6);
        $this->writeFitted($pdf, 110.0, 241.4, $this->value($form, 'full_name'), 80.0, self::SZ_DATA, 'C');
        $this->writeFitted($pdf, 110.0, 251.2, 'Tanda tangan dan nama terang', 80.0, self::SZ_BODY, 'C');
    }

    private function drawCheckbox(TCPDF $pdf, float $x, float $y, bool $checked): void
    {
        $pdf->SetLineStyle(['width' => 0.25, 'dash' => 0, 'color' => [0, 0, 0]]);
        $pdf->Rect($x, $y, 5.6, 3.4);
        if (! $checked) {
            return;
        }

        $pdf->SetLineStyle(['width' => 0.45, 'dash' => 0, 'color' => [0, 0, 0]]);
        $pdf->Line($x + 1.3, $y + 1.8, $x + 2.4, $y + 2.9);
        $pdf->Line($x + 2.4, $y + 2.9, $x + 4.5, $y + 0.4);
        $pdf->SetLineStyle(['width' => 0.25, 'dash' => 0, 'color' => [0, 0, 0]]);
    }

    private function drawDottedLine(TCPDF $pdf, float $y): void
    {
        $pdf->SetLineStyle(['width' => 0.25, 'dash' => '0.3,0.9', 'cap' => 'round', 'color' => [0, 0, 0]]);
        $pdf->Line(self::VALUE_X + 1.0, $y, self::RIGHT_X, $y);
        $pdf->SetLineStyle(['width' => 0.25, 'dash' => 0, 'color' => [0, 0, 0]]);
    }

    private function writeText(TCPDF $pdf, float $x, float $y, string $text, float $width): void
    {
        $pdf->SetFont(self::FONT, '', self::SZ_BODY);
        $pdf->SetXY($x, $y);
        $pdf->Cell($width, 4.9, $text, 0, 0, 'L', false, '', 0, false, 'T', 'T');
    }

    private function writeFitted(
        TCPDF $pdf,
        float $x,
        float $y,
        string $value,
        float $maxWidth,
        float $fontSize = self::SZ_DATA,
        string $align = 'L'
    ): void {
        $value = trim(preg_replace('/\s+/u', ' ', $value) ?? '');
        if ($value === '') {
            return;
        }

        for ($size = $fontSize; $size > 7; $size -= 0.5) {
            $pdf->SetFont(self::FONT, '', $size);
            if ($pdf->GetStringWidth($value) <= $maxWidth) {
                break;
            }
        }

        $pdf->SetXY($x, $y);
        $pdf->Cell($maxWidth, 4.9, $value, 0, 0, $align, false, '', 1, false, 'T', 'T');
    }

    private function value(array $form, string $key): string
    {
        $value = $form[$key] ?? '';
        return is_scalar($value) ? trim((string) $value) : '';
    }

    private function birthPlaceAndDate(array $form): string
    {
        $place = $this->value($form, 'birth_place');
        $date = $this->indonesianDate($this->value($form, 'birth_date'));

        return implode(', ', array_filter([$place, $date], static fn (string $part): bool => $part !== ''));
    }

    private function educationAndMajor(array $form): string
    {
        return implode(' / ', array_filter(
            [$this->value($form, 'education'), $this->value($form, 'major')],
            static fn (string $part): bool => $part !== ''
        ));
    }

    private function phones(array $form): string
    {
        return implode(', ', array_filter(
            [$this->value($form, 'phone'), $this->value($form, 'mobile_phone')],
            static fn (string $part): bool => $part !== ''
        ));
    }

    private function indonesianDate(string $isoDate): string
    {
        $timezone = new \DateTimeZone('Asia/Jakarta');
        $date = $isoDate === ''
            ? new \DateTimeImmutable('now', $timezone)
            : \DateTimeImmutable::createFromFormat('!Y-m-d', $isoDate, $timezone);
        if (! $date) {
            return $isoDate;
        }

        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return $date->format('j') . ' ' . $months[(int) $date->format('n')] . ' ' . $date->format('Y');
    }
}
