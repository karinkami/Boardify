<?php
// Создаем директорию если её нет
$target_dir = "source/img/gameImg/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// Массив соответствия id и имен файлов
$images = [
    0 => '0.webp',
    1 => '1.webp',
    2 => '2.webp',
    3 => '3.webp',
    4 => '4.webp',
    5 => '5.webp',
    6 => '6.webp',
    7 => '7.webp',
    8 => '8.webp',
    9 => '9.webp',
    10 => '10.webp',
    11 => '11.webp'
];

// Проверяем наличие исходных изображений
$source_dir = "images/";
$missing = [];

foreach ($images as $id => $filename) {
    $source = $source_dir . $filename;
    $target = $target_dir . $filename;
    
    if (file_exists($source)) {
        if (copy($source, $target)) {
            echo "Copied: $filename<br>";
        } else {
            echo "Failed to copy: $filename<br>";
        }
    } else {
        $missing[] = $filename;
    }
}

if (!empty($missing)) {
    echo "<br>Missing images:<br>";
    foreach ($missing as $file) {
        echo "$file<br>";
    }
    echo "<br>Please make sure all images are in the 'images' directory";
}
?> 