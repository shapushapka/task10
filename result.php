
<?php
header('Content-Type: text/html; charset=UTF-8');

$text = $_POST['data'] ?? '';

echo '<h2>Результат анализа</h2>';

if ($text == '') {
    echo 'Нет текста для анализа';
} else {

    echo '<p style="color: blue;"><i>';
    echo htmlspecialchars($text);
    echo '</i></p>';

    // Разбиваем текст на символы
    $symbols = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);

    $letters = 0;
    $big = 0;
    $small = 0;
    $punctuation = 0;
    $digits = 0;

    $words = array();
    $chars = array();

    // Список русских и английских букв
    $alphabet = 'АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $alphabet = preg_split('//u', $alphabet, -1, PREG_SPLIT_NO_EMPTY);

    $upper = 'АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯ';
    $lower = 'абвгдеёжзийклмнопрстуфхцчшщъыьэюя';

    // Перебираем все символы
    foreach ($symbols as $s) {

        if (in_array($s, $alphabet)) {
            $letters++;

            if (mb_strtolower($s, 'UTF-8') == $s) {
                $small++;
            } else {
                $big++;
            }
        }

        if (preg_match('/[0-9]/', $s)) {
            $digits++;
        }

        if (preg_match('/\p{P}/u', $s)) {
            $punctuation++;
        }

        // Считаем повторения символов
        $s = mb_strtolower($s, 'UTF-8');

        if (isset($chars[$s])) {
            $chars[$s]++;
        } else {
            $chars[$s] = 1;
        }
    }

    // Находим все слова
    preg_match_all('/[А-Яа-яЁёA-Za-z]+/u', $text, $matches);

    foreach ($matches[0] as $word) {

        $word = mb_strtolower($word, 'UTF-8');

        if (isset($words[$word])) {
            $words[$word]++;
        } else {
            $words[$word] = 1;
        }
    }

    // Сортируем слова
    ksort($words, SORT_STRING);

    echo '<h3>Информация о тексте</h3>';

    echo '<table border="1" cellpadding="5">';

    echo '<tr><td>Количество символов</td><td>' . count($symbols) . '</td></tr>';
    echo '<tr><td>Количество букв</td><td>' . $letters . '</td></tr>';
    echo '<tr><td>Заглавных букв</td><td>' . $big . '</td></tr>';
    echo '<tr><td>Строчных букв</td><td>' . $small . '</td></tr>';
    echo '<tr><td>Знаков препинания</td><td>' . $punctuation . '</td></tr>';
    echo '<tr><td>Цифр</td><td>' . $digits . '</td></tr>';
    echo '<tr><td>Количество слов</td><td>' . count($matches[0]) . '</td></tr>';

    echo '</table>';

    echo '<h3>Повторения символов</h3>';

    echo '<table border="1" cellpadding="5">';

    foreach ($chars as $key => $value) {
        echo '<tr><td>' . htmlspecialchars($key) . '</td><td>' . $value . '</td></tr>';
    }

    echo '</table>';

    echo '<h3>Повторения слов</h3>';

    echo '<table border="1" cellpadding="5">';

    foreach ($words as $key => $value) {
        echo '<tr><td>' . htmlspecialchars($key) . '</td><td>' . $value . '</td></tr>';
    }

    echo '</table>';
}
?>

<br>
<a href="index.html">Другой анализ</a>
