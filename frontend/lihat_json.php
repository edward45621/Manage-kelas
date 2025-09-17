<?php

//GET Data form API
$url = "http://localhost/managekelas/api_kelas.php";
$json = file_get_contents($url);

//Confirm toBrowser bahwa ini file json
header("Content-Type: application/json");

//Ubah json jadi arry dan diubah lagi jadi format yang lebih rapi
$data = json_decode($json, true);
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);