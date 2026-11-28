<?php

// Test script untuk upload foto profil

$apiUrl = 'http://192.168.18.169:8000/api/profile/photo';
$token = 'dGVzdDE1NDE1NkBleGFtcGxlLmNvbXwxNzk1ODU1MzE2fDZiMGE5M2Q0YzJmMWM=';

// Create a simple test image
$img = imagecreatetruecolor(200, 200);
$blue = imagecolorallocate($img, 0, 0, 255);
imagefill($img, 0, 0, $blue);

$tempFile = sys_get_temp_dir() . '/test-image.jpg';
imagejpeg($img, $tempFile, 90);
imagedestroy($img);

echo "Test image created at: $tempFile\n";
echo "File size: " . filesize($tempFile) . " bytes\n\n";

// Upload menggunakan cURL
$ch = curl_init();

$cfile = new CURLFile($tempFile, 'image/jpeg', 'test.jpg');
$data = ['photo' => $cfile];

curl_setopt_array($ch, [
    CURLOPT_URL => $apiUrl,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $data,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $token,
        'Accept: application/json'
    ]
]);

echo "Uploading to: $apiUrl\n\n";

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);
unlink($tempFile);

echo "HTTP Status: $httpCode\n";
echo "Response:\n";
echo json_encode(json_decode($response), JSON_PRETTY_PRINT);
echo "\n";
