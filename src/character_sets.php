<?php
// Each set is an explicit reading repertoire, not an entire Unicode block.
$characterSets = [
    'latin' => [
        'label' => 'Latin', 'lang' => 'en', 'dir' => 'ltr',
        'characters' => 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz',
    ],
    'greek' => [
        'label' => 'Greek', 'lang' => 'el', 'dir' => 'ltr',
        'characters' => 'ΑΒΓΔΕΖΗΘΙΚΛΜΝΞΟΠΡΣΤΥΦΧΨΩαβγδεζηθικλμνξοπρσςτυφχψωΆΈΉΊΌΎΏάέήίόύώΪΫϊϋΐΰ',
    ],
    'cyrillic' => [
        'label' => 'Russian', 'lang' => 'ru', 'dir' => 'ltr',
        'characters' => 'АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯабвгдеёжзийклмнопрстуфхцчшщъыьэюя',
    ],
    'ukrainian' => [
        'label' => 'Ukrainian', 'lang' => 'uk', 'dir' => 'ltr',
        'characters' => 'АБВГҐДЕЄЖЗИІЇЙКЛМНОПРСТУФХЦЧШЩЬЮЯабвгґдеєжзиіїйклмнопрстуфхцчшщьюя',
    ],
    'hebrew' => [
        'label' => 'Hebrew', 'lang' => 'he', 'dir' => 'rtl',
        'characters' => 'אבגדהוזחטיךכלםמןנסעףפץצקרשת',
    ],
];

require __DIR__ . '/reading_samples.php';

// Check every excerpt, including headings, punctuation, and combining marks.
$requiredCodepoints = [];
foreach ($characterSets as $id => $set) {
    $characters = $set['characters'];
    foreach ($readingSamples as $sample) {
        if ($sample['characterSet'] === $id) {
            $characters .= html_entity_decode(strip_tags($sample['html']), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
    }
    $characters = preg_replace('/\s/u', '', $characters);
    $requiredCodepoints[$id] = array_unique(array_values(unpack('N*', iconv('UTF-8', 'UTF-32BE', $characters))));
}
