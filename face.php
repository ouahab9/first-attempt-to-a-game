<?php
// face.php - visage pixel art

$face = [
    "0001111000000000",
    "0010000100000000",
    "0100000010000000",
    "0100100010000000",
    "0100000010000000",
    "0100000010000000",
    "0100000010000000",
    "0010000100000000",
    "0001111000000000",
    "0001000100000000",
    "0010000010000000",
    "0100000001000000",
    "0100000001000000",
    "0010000010000000",
    "0001000100000000",
    "0000111000000000"
];

$scale = 10; // agrandir les pixels
$width = strlen($face[0]) * $scale;
$height = count($face) * $scale;

$image = imagecreatetruecolor($width, $height);
$white = imagecolorallocate($image, 255, 255, 255);
$black = imagecolorallocate($image, 0, 0, 0);

imagefill($image, 0, 0, $white);

foreach ($face as $y => $row) {
    foreach (str_split($row) as $x => $pixel) {
        if ($pixel === "1") {
            imagefilledrectangle(
                $image,
                $x * $scale,
                $y * $scale,
                ($x + 1) * $scale - 1,
                ($y + 1) * $scale - 1,
                $black
            );
        }
    }
}

header("Content-Type: image/png");
imagepng($image);
imagedestroy($image);
