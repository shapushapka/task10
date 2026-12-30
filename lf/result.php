<?php
header('Content-Type: text/html; charset=UTF-8');

// Приведение букв к нижнему регистру без обязательного расширения mbstring
if (!function_exists('mb_strtolower')) {
    function mb_strtolower($value, $encoding = 'UTF-8') {
        $upper = 'АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯ';
        $lower = 'абвгдеёжзийклмнопрстуфхцчшщъыьэюя';
        return strtolower(strtr($value, array_combine(
            preg_split('//u', $upper, -1, PREG_SPLIT_NO_EMPTY),
            preg_split('//u', $lower, -1, PREG_SPLIT_NO_EMPTY)
        )));
    }
}

$text = $_POST['data'] ?? '';

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Матренин Николай Алексеевич, группа 251-362, лабораторная работа № 10</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
    <img src="logo.svg" alt="Логотип университета">
    <h1>Матренин Николай Алексеевич, группа 251-362, лабораторная работа № 10</h1>
</header>
<main>
<?php
echo '<h2>Результат анализа</h2>';

if ($text == '') {
    echo 'Нет текста для анализа';
} else {

    echo '<p style="color: blue;"><i>';
    echo htmlspecialchars($text);
    echo '</i></p>';

    //текст на символы
    $symbols = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);

    $letters = 0;
    $big = 0;
    $small = 0;
    $punctuation = 0;
    $digits = 0;

    $words = array();
    $chars = array();

    $alphabet = 'АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $alphabet = preg_split('//u', $alphabet, -1, PREG_SPLIT_NO_EMPTY);

    $upper = 'АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯ';
    $lower = 'абвгдеёжзийклмнопрстуфхцчшщъыьэюя';

    //перебираем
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

    echo '<table>';

    echo '<tr><td>Количество символов</td><td>' . count($symbols) . '</td></tr>';
    echo '<tr><td>Количество букв</td><td>' . $letters . '</td></tr>';
    echo '<tr><td>Заглавных букв</td><td>' . $big . '</td></tr>';
    echo '<tr><td>Строчных букв</td><td>' . $small . '</td></tr>';
    echo '<tr><td>Знаков препинания</td><td>' . $punctuation . '</td></tr>';
    echo '<tr><td>Цифр</td><td>' . $digits . '</td></tr>';
    echo '<tr><td>Количество слов</td><td>' . count($matches[0]) . '</td></tr>';

    echo '</table>';

    echo '<h3>Повторения символов</h3>';

    echo '<table>';

    foreach ($chars as $key => $value) {
        echo '<tr><td>' . htmlspecialchars($key) . '</td><td>' . $value . '</td></tr>';
    }

    echo '</table>';

    echo '<h3>Повторения слов</h3>';

    echo '<table>';

    foreach ($words as $key => $value) {
        echo '<tr><td>' . htmlspecialchars($key) . '</td><td>' . $value . '</td></tr>';
    }

    echo '</table>';
}
?>

<br>
<a href="index.html">Другой анализ</a>

</main>
<footer>
    Анализ текста
</footer>
</body>
</html>
