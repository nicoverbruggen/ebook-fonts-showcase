<?php
require __DIR__ . '/../src/font_coverage.php';

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

// A uses idDelta. B–D use glyphIdArray, including both forms of missing glyph.
$format4 = pack('n*', 4, 46, 0, 6, 4, 1, 2,
    65, 68, 0xffff, 0,
    65, 66, 0xffff,
    0xffc0, 1, 1,
    0, 4, 0,
    2, 0, 0xffff);
check(fontHasGlyph($format4, 65), 'Format 4 delta mapping');
check(fontHasGlyph($format4, 66), 'Format 4 range mapping with delta');
check(!fontHasGlyph($format4, 67), 'Format 4 missing glyph before delta');
check(!fontHasGlyph($format4, 68), 'Format 4 missing glyph after delta');
check(!fontHasGlyph($format4, 64), 'Format 4 gap');
check(!fontHasGlyph($format4, 0xffff), 'Format 4 sentinel');
check(!fontHasGlyph($format4, 0x10000), 'Format 4 supplementary character');

$format12 = pack('nnN*', 12, 0, 40, 0, 2, 65, 67, 0, 0x1f600, 0x1f601, 50);
check(!fontHasGlyph($format12, 65), 'Format 12 missing glyph');
check(fontHasGlyph($format12, 66), 'Format 12 consecutive glyph');
check(fontHasGlyph($format12, 0x1f600), 'Format 12 supplementary glyph');
check(fontHasGlyph($format12, 0x1f601), 'Format 12 group end');
check(!fontHasGlyph($format12, 68), 'Format 12 gap');
check(!fontHasGlyph($format12, 0x1f602), 'Format 12 beyond last group');

function fontFixture(array $tables): string
{
    $records = '';
    $data = '';
    foreach ($tables as [$platform, $encoding, $table]) {
        $records .= pack('nnN', $platform, $encoding, 4 + count($tables) * 8 + strlen($data));
        $data .= $table;
    }
    $cmap = pack('nn', 0, count($tables)) . $records . $data;
    return pack('Nnnnn', 0x10000, 1, 16, 0, 0)
        . 'cmap' . pack('NNN', 0, 28, strlen($cmap)) . $cmap;
}

$path = tempnam(__DIR__, 'coverage-');
try {
    file_put_contents($path, fontFixture([[3, 1, $format4]]));
    check(fontCharacterSets($path, ['complete' => [65, 66], 'partial' => [65, 67]]) === ['complete'], 'Every required character must exist');
    file_put_contents($path, fontFixture([[3, 1, $format4], [3, 10, $format12]]));
    check(fontCharacterSets($path, ['A' => [65], 'B' => [66]]) === ['B'], 'Prefer format 12 instead of combining tables');
    file_put_contents($path, fontFixture([[3, 0, $format4]]));
    check(fontCharacterSets($path, ['A' => [65]]) === [], 'Ignore symbol encoding');
    file_put_contents($path, 'broken font');
    check(fontCharacterSets($path, ['A' => [65]]) === [], 'Invalid fonts must not qualify');
} finally {
    unlink($path);
}

echo "Font coverage checks passed.\n";
