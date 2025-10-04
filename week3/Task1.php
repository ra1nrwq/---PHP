<?php
echo "<h2>Задание 1: Генератор статистики текста</h2>";

function getTextStats($text) {
    $character_count = mb_strlen($text);
    $words = preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
    $word_count = count($words);
    $sentence_count = preg_match_all('/[.!?]/u', $text);
    $average_word_length = $word_count > 0 ? round(array_sum(array_map('mb_strlen', $words)) / $word_count, 2) : 0;

    // Частота слов
    $word_freq = [];
    foreach ($words as $word) {
        $w = mb_strtolower(preg_replace('/[^\p{L}\p{N}]/u','',$word));
        if($w !== "") {
            if(!isset($word_freq[$w])) $word_freq[$w] = 0;
            $word_freq[$w]++;
        }
    }
    $max_freq = max($word_freq ?? [0]);
    $most_common_word = [];
    foreach ($word_freq as $w => $f) {
        if ($f == $max_freq) $most_common_word[] = $w;
    }

    return [
        'character_count' => $character_count,
        'word_count' => $word_count,
        'sentence_count' => $sentence_count,
        'average_word_length' => $average_word_length,
        'most_common_word' => $most_common_word
    ];
}

// Пример использования
$text = "The quick brown fox jumps over the lazy dog. The dog was not amused.";
$stats = getTextStats($text);
echo "<pre>";
print_r($stats);
echo "</pre>";

echo "<p><a href='index.php'>← Вернуться в меню</a></p>";
