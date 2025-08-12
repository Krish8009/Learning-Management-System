<?php
header('Content-type: image/jpeg');
header('Content-Disposition: attachment; filename="YOUTUBE.jpg"');

$font = realpath('arial.ttf');
$image = imagecreatefromjpeg("format.jpg"); //format.........................................
$color = imagecolorallocate($image, 51, 51, 102);
$date = date('d F, Y');
imagettftext($image, 18, 0, 880, 188, $color, $font, $date);
$name = "YOUTUBE"; // get name from ..........................................bhargav
imagettftext($image, 48, 0, 120, 520, $color, $font, $name);

// Output the image to the browser
imagejpeg($image, null, 100);

// Destroy the image resource
imagedestroy($image);
?>
