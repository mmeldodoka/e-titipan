<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");


// ======================================
// AMBIL JSON
// ======================================
$json =
    file_get_contents("php://input");

$data =
    json_decode($json);


// ======================================
// CEK DATA
// ======================================
if(!$data){

    echo json_encode([

        "status" => "error",
        "message" => "JSON tidak terbaca"

    ]);

    exit;

}


if(!isset($data->image)){

    echo json_encode([

        "status" => "error",
        "message" => "Gambar tidak ditemukan"

    ]);

    exit;

}


// ======================================
// AMBIL BASE64
// ======================================
$image = $data->image;


// hapus header
$image =
    str_replace(
        "data:image/png;base64,",
        "",
        $image
    );

$image =
    str_replace(" ", "+", $image);


// decode
$imageData =
    base64_decode($image);


// ======================================
// CEK DECODE
// ======================================
if($imageData === false){

    echo json_encode([

        "status" => "error",
        "message" => "Base64 gagal decode"

    ]);

    exit;

}


// ======================================
// FOLDER
// ======================================
$folder = "upload/";

if(!file_exists($folder)){

    mkdir($folder, 0777, true);

}


// ======================================
// NAMA FILE
// ======================================
$namaFile =
    "foto_" .
    time() .
    ".png";


// ======================================
// PATH
// ======================================
$path =
    $folder .
    $namaFile;


// ======================================
// SIMPAN FILE
// ======================================
$simpan =
    file_put_contents(
        $path,
        $imageData
    );


// ======================================
// CEK GAGAL
// ======================================
if($simpan === false){

    echo json_encode([

        "status" => "error",
        "message" => "File gagal disimpan"

    ]);

    exit;

}


// ======================================
// BERHASIL
// ======================================
echo json_encode([

    "status" => "success",

    "nama_file" => $namaFile

]);

?>