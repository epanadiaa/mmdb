<?php

function getDominantColor($imagePath)
{
    $image = imagecreatefromstring(file_get_contents($imagePath));

    $width = imagesx($image);
    $height = imagesy($image);

    $rTotal = 0;
    $gTotal = 0;
    $bTotal = 0;

    $totalPixels = 0;

    for ($x = 0; $x < $width; $x += 10)
    {
        for ($y = 0; $y < $height; $y += 10)
        {
            $rgb = imagecolorat($image, $x, $y);

            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;

            $rTotal += $r;
            $gTotal += $g;
            $bTotal += $b;

            $totalPixels++;
        }
    }

    $avgR = round($rTotal / $totalPixels);
    $avgG = round($gTotal / $totalPixels);
    $avgB = round($bTotal / $totalPixels);

    if($avgR > $avgG && $avgR > $avgB)
        $colorName = "Red";
    elseif($avgG > $avgR && $avgG > $avgB)
        $colorName = "Green";
    elseif($avgB > $avgR && $avgB > $avgG)
        $colorName = "Blue";
    else
        $colorName = "Mixed";

    return [
        'color' => $colorName,
        'r' => $avgR,
        'g' => $avgG,
        'b' => $avgB
    ];
}
?>