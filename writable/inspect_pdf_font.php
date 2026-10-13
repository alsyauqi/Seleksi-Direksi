<?php

$content = file_get_contents(__DIR__ . '/../public/Daftar Riwayat Hidup.pdf');

// Extract /BaseFont entries
preg_match_all('/\/BaseFont\s+\/([^\s\/\[\]<>()]+)/', $content, $m1);
echo "BaseFonts found:\n";
foreach (array_unique($m1[1]) as $font) {
    echo "  - " . $font . "\n";
}

// Extract /FontName entries
preg_match_all('/\/FontName\s+\/([^\s\/\[\]<>()]+)/', $content, $m2);
echo "FontNames found:\n";
foreach (array_unique($m2[1]) as $font) {
    echo "  - " . $font . "\n";
}

// Raw substring search
$candidates = ['Arial','Calibri','Times','Helvetica','Courier','Georgia','Verdana','Tahoma','Cambria','Trebuchet','Palatino'];
$hits = [];
foreach ($candidates as $f) {
    if (stripos($content, $f) !== false) {
        $hits[] = $f;
    }
}
echo "Raw font name hits: " . implode(', ', $hits) . "\n";
