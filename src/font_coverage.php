<?php

function fontUint16(string $data, int $offset): int
{
    if ($offset < 0 || $offset + 2 > strlen($data)) {
        throw new UnexpectedValueException('Invalid font table offset.');
    }
    return unpack('n', substr($data, $offset, 2))[1];
}

function fontUint32(string $data, int $offset): int
{
    if ($offset < 0 || $offset + 4 > strlen($data)) {
        throw new UnexpectedValueException('Invalid font table offset.');
    }
    return unpack('N', substr($data, $offset, 4))[1];
}

function fontHasGlyph(string $table, int $codepoint): bool
{
    $format = fontUint16($table, 0);
    if ($format === 12) {
        $low = 0;
        $high = fontUint32($table, 12) - 1;
        while ($low <= $high) {
            $mid = intdiv($low + $high, 2);
            $offset = 16 + $mid * 12;
            $start = fontUint32($table, $offset);
            $end = fontUint32($table, $offset + 4);
            if ($codepoint < $start) {
                $high = $mid - 1;
            } elseif ($codepoint > $end) {
                $low = $mid + 1;
            } else {
                return fontUint32($table, $offset + 8) + $codepoint - $start !== 0;
            }
        }
        return false;
    }

    if ($format !== 4 || $codepoint > 0xffff) {
        return false;
    }
    $count = intdiv(fontUint16($table, 6), 2);
    $low = 0;
    $high = $count - 1;
    while ($low <= $high) {
        $mid = intdiv($low + $high, 2);
        if ($codepoint > fontUint16($table, 14 + $mid * 2)) {
            $low = $mid + 1;
        } else {
            $high = $mid - 1;
        }
    }
    if ($low >= $count || $codepoint < fontUint16($table, 16 + $count * 2 + $low * 2)) {
        return false;
    }
    $delta = fontUint16($table, 16 + $count * 4 + $low * 2);
    $rangeOffset = 16 + $count * 6 + $low * 2;
    $range = fontUint16($table, $rangeOffset);
    if ($range === 0) {
        return (($codepoint + $delta) & 0xffff) !== 0;
    }
    $start = fontUint16($table, 16 + $count * 2 + $low * 2);
    $glyph = fontUint16($table, $rangeOffset + $range + ($codepoint - $start) * 2);
    return $glyph !== 0 && (($glyph + $delta) & 0xffff) !== 0;
}

function fontCharacterSets(string $path, array $requiredCodepoints): array
{
    $file = fopen($path, 'rb');
    if ($file === false) {
        return [];
    }
    try {
        $header = fread($file, 12);
        $directory = fread($file, fontUint16($header, 4) * 16);
        $cmap = '';
        for ($offset = 0; $offset + 16 <= strlen($directory); $offset += 16) {
            if (substr($directory, $offset, 4) === 'cmap') {
                fseek($file, fontUint32($directory, $offset + 8));
                $cmap = fread($file, fontUint32($directory, $offset + 12));
                break;
            }
        }

        // Prefer format 12, as browsers do. Never use legacy symbol encodings.
        // https://learn.microsoft.com/en-us/typography/opentype/spec/cmap
        $table = '';
        $selectedFormat = 0;
        $tableCount = fontUint16($cmap, 2);
        for ($i = 0; $i < $tableCount; $i++) {
            $offset = 4 + $i * 8;
            $platform = fontUint16($cmap, $offset);
            $encoding = fontUint16($cmap, $offset + 2);
            if ($platform !== 0 && !($platform === 3 && in_array($encoding, [1, 10], true))) {
                continue;
            }
            $start = fontUint32($cmap, $offset + 4);
            $format = fontUint16($cmap, $start);
            if (!in_array($format, [4, 12], true) || $format <= $selectedFormat) {
                continue;
            }
            $length = $format === 12 ? fontUint32($cmap, $start + 4) : fontUint16($cmap, $start + 2);
            $table = substr($cmap, $start, $length);
            $selectedFormat = $format;
        }
        $supported = [];
        foreach ($requiredCodepoints as $id => $codepoints) {
            foreach ($codepoints as $codepoint) {
                if (!fontHasGlyph($table, $codepoint)) {
                    continue 2;
                }
            }
            $supported[] = $id;
        }
        return $supported;
    } catch (UnexpectedValueException | ValueError $error) {
        // Unknown or invalid coverage must never be presented as full support.
        return [];
    } finally {
        fclose($file);
    }
}
