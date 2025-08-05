<?php

require 'vendor/autoload.php';

use Picqer\Barcode\BarcodeGeneratorPNG;
use TCPDF;

$dataList = [
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0XD3'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0XDV'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0XFL'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0XFM'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0XH1'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0XJA'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0XJL'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZV6'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0PM2'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0PNP'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0PW6'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0RFF'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0RKS'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0RL4'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0RLE'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0RNB'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0RNP'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0RVJ'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0RVK'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0RWK'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0TH8'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0TVJ'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VE7'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VEF'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VEH'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VEK'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VEL'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VF6'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VFY'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VFZ'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VG0'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VG1'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VG2'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VGL'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VGM'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VGP'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VGY'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VGZ'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0X9Z'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0XAV'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0XAW'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0XAX'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0XBN'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0XBP'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0XBS'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0XBW'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0XBY'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZSE'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZV4'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZVN'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZVP'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZVV'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZWW'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZWX'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZWY'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZWZ'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZX1'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZX3'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZXE'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZXL'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZXM'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZXP'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZYD'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZYE'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZYJ'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZYS'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZYZ'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZZ2'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZZ3'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0ZZ4'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG1005'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG100A'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG100E'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG100Y'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG1014'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG101F'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG101G'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG101H'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG101J'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG101K'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG101L'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG101M'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG101P'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG101S'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG101V'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG101W'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG101X'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG101Y'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG1023'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG1025'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG1026'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG102M'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG102V'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG102Z'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG1030'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG1036'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG1039'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG103X'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG103Z'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG1040'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG1044'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG1045'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG1046'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG1048'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG104S'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG104Y'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG1058'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG105C'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG105G'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG1066'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VH0'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VH1'],
    ['model' => 'S19j Pro+_120T', 'sn' => 'YNAHADABCJCBG0VH2'],
];
$logoPath = __DIR__ . '/antminer-logo.png';
$generator = new BarcodeGeneratorPNG();

$pdf = new TCPDF('P', 'mm', [1000, 1500], true, 'UTF-8', false);
$pdf->SetMargins(10, 10, 10);
$pdf->setPrintHeader(false);   // ← убирает верхний “header” с линией
$pdf->setPrintFooter(false);
$pdf->AddPage();

$w = 34.5; // ширина этикетки в мм
$h = 14; // высота этикетки в мм
$x = 10;
$y = 10;
$col = 0;
$row = 0;

foreach ($dataList as $item) {
    $model = $item['model'];
    $sn = $item['sn'];


// Генерация штрихкода с белым фоном
    $barcodeData = $generator->getBarcode($sn, $generator::TYPE_CODE_128, 2, 30); // можно увеличить 1.3 до 1.5 по необходимости
    $barcodeImage = imagecreatefromstring($barcodeData);
    $wBarcode = imagesx($barcodeImage);
    $hBarcode = imagesy($barcodeImage);
    $finalImage = imagecreatetruecolor($wBarcode, $hBarcode);
    $white = imagecolorallocate($finalImage, 255, 255, 255);
    imagefilledrectangle($finalImage, 0, 0, $wBarcode, $hBarcode, $white);
    imagecopy($finalImage, $barcodeImage, 0, 0, 0, 0, $wBarcode, $hBarcode);
    $tmp = tempnam(sys_get_temp_dir(), 'barcode') . '.png';
    imagepng($finalImage, $tmp);
    imagedestroy($barcodeImage);
    imagedestroy($finalImage);

    // Рамка
    $paddingX = 2;

// Рамка
    $pdf->SetLineWidth(0.2);
    $pdf->RoundedRect($x, $y, $w, $h, 1, '1111');

// Логотип
    $pdf->Image($logoPath, $x + $paddingX, $y + 1.8, 10.5, 3.5, '', '', '', false);

// Модель
    $pdf->SetFont('helvetica', 'B', 5);
    $pdf->SetXY($x + 14, $y + 2.1);
    $pdf->Cell($w - 15 - $paddingX, 3, $model, 0, 0, 'L');

// Линия над SN
    $pdf->SetLineWidth(0.3);
    $pdf->Line($x + $paddingX, $y + 6, $x + $w - $paddingX, $y + 6);
    $pdf->SetLineWidth(0.2);

// SN
    $snText   = 'M SN: ' . $sn;
    $offset   = 0.8;                        // зазор
    $pdf->SetFont('helvetica', '', 5.2);

    $txtW   = $pdf->GetStringWidth($snText);
    $xRight = $x + $w - $paddingX - $offset;
    $xLeft  = $xRight - $txtW;

    $pdf->SetXY($xLeft, $y + 6.4);
    $pdf->Cell($txtW, 3, $snText, 0, 0, 'L');

// Штрихкод
    $barcodeWidth = $w - 2 * $paddingX;
    $barcodeHeight = 4.2;
    $barcodeX = $x + $paddingX;
    $barcodeY = $y + 9.1;
    $pdf->Image($tmp, $barcodeX, $barcodeY, $barcodeWidth, $barcodeHeight, 'PNG');
    unlink($tmp);

    // Расположение
    $col++;
    if ($col >= 5) { // влезает 5 по ширине на A4
        $col = 0;
        $row++;
        $x = 10;
        $y += $h + 2;
    } else {
        $x += $w + 2;
    }
}

$pdf->Output('antminer_labels.pdf', 'I');