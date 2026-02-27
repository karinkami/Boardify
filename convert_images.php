<?php
$gameImages = [
    '0.webp' => 'monopoly.jpg',
    '1.webp' => 'catan.jpg',
    '2.webp' => 'ticket_to_ride.jpg',
    '3.webp' => 'wingspan.jpg',
    '4.webp' => 'codenames.jpg',
    '5.webp' => 'pandemic.jpg',
    '6.webp' => 'splendor.jpg',
    '7.webp' => 'azul.jpg',
    '8.webp' => '7_wonders.jpg',
    '9.webp' => 'dixit.jpg',
    '10.webp' => 'gloomhaven.jpg',
    '11.webp' => 'mysterium.jpg'
];

foreach ($gameImages as $source => $target) {
    $sourcePath = "source/img/gameImg/$source";
    $targetPath = "images/games/$target";
    
    if (file_exists($sourcePath)) {
        $image = imagecreatefromwebp($sourcePath);
        imagejpeg($image, $targetPath, 90);
        imagedestroy($image);
        echo "Converted $source to $target\n";
    } else {
        echo "Source file not found: $sourcePath\n";
    }
}
?> 