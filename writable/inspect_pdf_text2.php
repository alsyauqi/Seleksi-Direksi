<?php
/**
 * Extract and decompress PDF content streams, then parse font + text operators.
 * Maps: F1=Arial, F3=Arial,Bold, F5=Calibri, F8=Calibri,Bold
 */

$path    = __DIR__ . '/../public/Daftar Riwayat Hidup.pdf';
$raw     = file_get_contents($path);

// Font map from previous analysis
$fontMap = [
    'F1' => 'Arial',
    'F3' => 'Arial,Bold',
    'F5' => 'Calibri',
    'F8' => 'Calibri,Bold',
];

// Find content streams that have /Filter /FlateDecode
// Pattern: obj ... /Filter /FlateDecode ... stream\r\n<data>\r\nendstream
preg_match_all('/\d+ \d+ obj.*?\/Filter\s+\/FlateDecode.*?stream\r?\n(.*?)\r?\nendstream/s', $raw, $m);

$currentFont = '?';
$results = [];
$lineCount = 0;

foreach ($m[1] as $compData) {
    $dec = @gzuncompress($compData);
    if ($dec === false) {
        // Try without wrapper (raw deflate)
        $dec = @gzinflate($compData);
    }
    if ($dec === false) {
        continue;
    }

    // Tokenise the stream
    // States: BT ... ET is a text block
    $inText = false;
    $i = 0;
    // Split into tokens preserving string literals (...)
    $tokens = [];
    $pos = 0;
    $len = strlen($dec);
    while ($pos < $len) {
        // Skip whitespace
        if (ctype_space($dec[$pos])) { $pos++; continue; }
        if ($dec[$pos] === '(') {
            // String literal
            $end = $pos + 1;
            $depth = 1;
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
            // Regular token
            $end = $pos;
            while ($end < $len && !ctype_space($dec[$end]) && $dec[$end] !== '(' && $dec[$end] !== '[') {
                $end++;
            }
            $tokens[] = substr($dec, $pos, $end - $pos);
            $pos = $end;
        }
    }

    for ($i = 0; $i < count($tokens); $i++) {
        $t = $tokens[$i];
        if ($t === 'BT') { $inText = true; continue; }
        if ($t === 'ET') { $inText = false; continue; }
        if (!$inText) continue;

        // Tf: /Fxx size Tf
        if ($t === 'Tf' && $i >= 2) {
            $fname = ltrim($tokens[$i - 2], '/');
            $currentFont = $fontMap[$fname] ?? $fname;
        }

        // Tj: (string) Tj
        if ($t === 'Tj' && $i >= 1) {
            $str = $tokens[$i - 1];
            if ($str[0] === '(') {
                $str = substr($str, 1, -1);
                $str = preg_replace('/\\\\n|\\\\r/', ' ', $str);
                $str = addcslashes($str, '');
                if (strlen(trim($str)) > 0) {
                    $isBold = stripos($currentFont, 'Bold') !== false;
                    $results[] = ($isBold ? '[BOLD] ' : '       ') . "[$currentFont] \"$str\"";
                    $lineCount++;
                }
            }
        }

        // TJ: [(string)...] TJ
        if ($t === 'TJ' && $i >= 1) {
            $arr = $tokens[$i - 1];
            preg_match_all('/\(([^)]*)\)/', $arr, $strs);
            $combined = implode('', $strs[1]);
            $combined = preg_replace('/\\\\[nrtbf\\\\]/', '', $combined);
            if (strlen(trim($combined)) > 0) {
                $isBold = stripos($currentFont, 'Bold') !== false;
                $results[] = ($isBold ? '[BOLD] ' : '       ') . "[$currentFont] \"$combined\"";
                $lineCount++;
            }
        }
    }
}

echo "=== PDF text with font info ===\n";
echo "Total text items: " . count($results) . "\n\n";

// Show all bold ones first
echo "--- BOLD items ---\n";
foreach ($results as $r) {
    if (strpos($r, '[BOLD]') !== false) echo $r . "\n";
}

echo "\n--- ALL items (first 150) ---\n";
$shown = 0;
foreach ($results as $r) {
    echo $r . "\n";
    if (++$shown >= 150) { echo "...(truncated)\n"; break; }
}
