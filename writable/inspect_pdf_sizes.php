<?php
/**
 * Extract font name + size + text for every rendered string in the reference PDF.
 * Tf operator syntax: /Fname size Tf
 */

$path = __DIR__ . '/../public/Daftar Riwayat Hidup.pdf';
$raw  = file_get_contents($path);

$fontMap = [
    'F1' => 'Arial',
    'F3' => 'Arial,Bold',
    'F5' => 'Calibri',
    'F8' => 'Calibri,Bold',
];

preg_match_all('/\d+ \d+ obj.*?\/Filter\s+\/FlateDecode.*?stream\r?\n(.*?)\r?\nendstream/s', $raw, $m);

$currentFont = '?';
$currentSize = '?';
$results = [];

foreach ($m[1] as $compData) {
    $dec = @gzuncompress($compData);
    if ($dec === false) $dec = @gzinflate($compData);
    if ($dec === false) continue;

    // Tokenize preserving string literals
    $tokens = [];
    $pos = 0; $len = strlen($dec);
    while ($pos < $len) {
        if (ctype_space($dec[$pos])) { $pos++; continue; }
        if ($dec[$pos] === '(') {
            $end = $pos + 1; $depth = 1;
            while ($end < $len && $depth > 0) {
                if ($dec[$end] === '\\') { $end += 2; continue; }
                if ($dec[$end] === '(') $depth++;
                if ($dec[$end] === ')') $depth--;
                $end++;
            }
            $tokens[] = substr($dec, $pos, $end - $pos);
            $pos = $end;
        } elseif ($dec[$pos] === '[') {
            $end = strpos($dec, ']', $pos);
            $tokens[] = $end !== false ? substr($dec, $pos, $end - $pos + 1) : '[';
            $pos = $end !== false ? $end + 1 : $pos + 1;
        } else {
            $end = $pos;
            while ($end < $len && !ctype_space($dec[$end]) && $dec[$end] !== '(' && $dec[$end] !== '[') $end++;
            $tokens[] = substr($dec, $pos, $end - $pos);
            $pos = $end;
        }
    }

    $inText = false;
    for ($i = 0; $i < count($tokens); $i++) {
        $t = $tokens[$i];
        if ($t === 'BT') { $inText = true; continue; }
        if ($t === 'ET') { $inText = false; continue; }
        if (!$inText) continue;

        // Tf: /Fname size Tf  (tokens at i-2, i-1, i)
        if ($t === 'Tf' && $i >= 2) {
            $fname = ltrim($tokens[$i - 2], '/');
            $currentFont = $fontMap[$fname] ?? $fname;
            $currentSize = $tokens[$i - 1];
        }

        // Tj
        if ($t === 'Tj' && $i >= 1) {
            $str = $tokens[$i - 1];
            if (isset($str[0]) && $str[0] === '(') {
                $str = substr($str, 1, -1);
                $str = preg_replace('/\\\\[nrtbf]/', '', $str);
                $displayStr = trim($str);
                if ($displayStr !== '') {
                    $isBold = stripos($currentFont, 'Bold') !== false;
                    $results[] = [
                        'bold' => $isBold,
                        'font' => $currentFont,
                        'size' => $currentSize,
                        'text' => $displayStr,
                    ];
                }
            }
        }

        // TJ
        if ($t === 'TJ' && $i >= 1) {
            $arr = $tokens[$i - 1];
            preg_match_all('/\(([^)]*)\)/', $arr, $strs);
            $combined = trim(implode('', $strs[1]));
            if ($combined !== '') {
                $isBold = stripos($currentFont, 'Bold') !== false;
                $results[] = [
                    'bold' => $isBold,
                    'font' => $currentFont,
                    'size' => $currentSize,
                    'text' => $combined,
                ];
            }
        }
    }
}

// Print a table
printf("%-20s %5s  %s\n", 'FONT', 'SIZE', 'TEXT');
printf("%-20s %5s  %s\n", str_repeat('-', 20), '-----', str_repeat('-', 50));
foreach ($results as $r) {
    $label = $r['font'] . ($r['bold'] ? ' [B]' : '');
    printf("%-24s %5s  %s\n", $label, $r['size'], $r['text']);
}
