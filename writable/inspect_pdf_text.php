<?php
/**
 * Extract text streams and font usage from the reference PDF.
 * We map font resource names (F3=Arial,Bold, F8=Calibri,Bold etc.)
 * to figure out which rendered text uses bold.
 */

$path    = __DIR__ . '/../public/Daftar Riwayat Hidup.pdf';
$content = file_get_contents($path);

// --- 1. Build font resource map: /Fxx -> face name ---
// Find all font objects like: /Name /F3  + /BaseFont /Arial,Bold
preg_match_all('/\/Name\s+\/(F\d+)\s.*?\/BaseFont\s+\/([^\s\/\[\]<>()\r\n]+)/s', $content, $fm);
$fontMap = [];
for ($i = 0; $i < count($fm[1]); $i++) {
    $fontMap[$fm[1][$i]] = $fm[2][$i];
}
// Also try BaseFont first then Name
preg_match_all('/\/BaseFont\s+\/([^\s\/\[\]<>()\r\n]+).*?\/Name\s+\/(F\d+)/s', $content, $fm2);
for ($i = 0; $i < count($fm2[1]); $i++) {
    $fontMap[$fm2[2][$i]] = $fm2[1][$i];
}

echo "=== Font Resource Map ===\n";
foreach ($fontMap as $alias => $face) {
    echo "  $alias => $face\n";
}

// --- 2. Extract content streams and parse Tf (font set) + Tj/TJ (text draw) operators ---
// Find all compressed stream pairs and try to decompress
echo "\n=== Text rendering analysis ===\n";

// Match uncompressed streams (non-/Filter streams for simple inspection)
// Use a regex to pull stream content
preg_match_all('/stream\r?\n(.*?)\r?\nendstream/s', $content, $streams);

$currentFont = 'unknown';
$lineCount = 0;
foreach ($streams[1] as $stream) {
    // Skip if it looks like binary (> 30% non-printable)
    $printable = preg_match_all('/[\x20-\x7E]/', $stream, $tmp);
    $total = strlen($stream);
    if ($total > 0 && ($printable / $total) < 0.5) {
        // Try to decompress
        $decompressed = @gzuncompress($stream);
        if ($decompressed === false) {
            continue;
        }
        $stream = $decompressed;
    }

    // Parse font selections and text output
    $tokens = preg_split('/\s+/', $stream);
    $i = 0;
    while ($i < count($tokens)) {
        $token = $tokens[$i];
        // Tf operator: prev two tokens are font-name and size
        if ($token === 'Tf' && $i >= 2) {
            $fName = ltrim($tokens[$i - 2], '/');
            $currentFont = $fontMap[$fName] ?? $fName;
        }
        // Tj or ' operator: prev token is string
        if (in_array($token, ['Tj', "'", '"'], true) && $i >= 1) {
            $str = $tokens[$i - 1];
            $str = trim($str, '()');
            // Only print readable ASCII
            if (preg_match('/^[\x20-\x7E]+$/', $str) && strlen($str) > 1) {
                $isBold = stripos($currentFont, 'bold') !== false || stripos($currentFont, ',Bold') !== false;
                echo ($isBold ? "[BOLD] " : "       ") . "[$currentFont] \"$str\"\n";
                $lineCount++;
            }
        }
        $i++;
    }
    if ($lineCount > 200) {
        echo "\n... (truncated at 200 lines)\n";
        break;
    }
}
