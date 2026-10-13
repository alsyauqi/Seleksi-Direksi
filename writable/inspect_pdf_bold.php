<?php
/**
 * Deep-inspect the reference DRH PDF for bold font references.
 * We look for:
 *  /BaseFont /XxxxBold  or  /XxxxBd  or  /Xxxx,Bold
 *  /FontWeight  700 / 900
 *  Raw substring hits for Bold / bold
 */

$path    = __DIR__ . '/../public/Daftar Riwayat Hidup.pdf';
$content = file_get_contents($path);

// --- 1. /BaseFont entries ---
preg_match_all('/\/BaseFont\s+\/([^\s\/\[\]<>()\r\n]+)/', $content, $m1);
$baseFonts = array_unique($m1[1]);
echo "=== /BaseFont entries ===\n";
foreach ($baseFonts as $f) {
    $isBold = stripos($f, 'bold') !== false || stripos($f, ',Bold') !== false;
    echo ($isBold ? "[BOLD] " : "       ") . $f . "\n";
}

// --- 2. /FontName entries ---
preg_match_all('/\/FontName\s+\/([^\s\/\[\]<>()\r\n]+)/', $content, $m2);
$fontNames = array_unique($m2[1]);
echo "\n=== /FontName entries ===\n";
foreach ($fontNames as $f) {
    $isBold = stripos($f, 'bold') !== false || stripos($f, ',Bold') !== false;
    echo ($isBold ? "[BOLD] " : "       ") . $f . "\n";
}

// --- 3. /FontWeight entries ---
preg_match_all('/\/FontWeight\s+(\d+)/', $content, $m3);
echo "\n=== /FontWeight values ===\n";
foreach (array_unique($m3[1]) as $w) {
    echo "  $w\n";
}

// --- 4. Find the context around each bold BaseFont hit ---
echo "\n=== Context around bold font references ===\n";
$boldFonts = array_filter($baseFonts, fn($f) => stripos($f, 'bold') !== false || stripos($f, ',Bold') !== false);
foreach ($boldFonts as $font) {
    $pos = 0;
    while (($pos = stripos($content, $font, $pos)) !== false) {
        $snippet = substr($content, max(0, $pos - 120), 240);
        // Only printable ASCII
        $snippet = preg_replace('/[^\x20-\x7E\n]/', '.', $snippet);
        echo "\n-- Hit for '$font' at offset $pos --\n$snippet\n";
        $pos += strlen($font);
    }
}
