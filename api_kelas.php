<?php
header("Content-Type: application/json");
include "koneksi.php";

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $result = $conn->query("SELECT * FROM informasi_kelas");
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
        break;

    case 'POST':
    $input = json_decode(file_get_contents("php://input"), true);
    $nama   = $conn->real_escape_string($input['nama_kelas']);
    $status = $conn->real_escape_string($input['status']);
    $jumlah = (int)$input['jumlah_siswa'];

    $sql = "INSERT INTO informasi_kelas (nama_kelas, status, jumlah_siswa)
            VALUES ('$nama', '$status', $jumlah)";
    if ($conn->query($sql)) {
        $id = $conn->insert_id;
        $result = $conn->query("SELECT * FROM informasi_kelas WHERE id=$id");
        $row = $result->fetch_assoc();

        echo json_encode($row, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $conn->error]);
    }
    break;


    case 'PUT':
    $input = json_decode(file_get_contents("php://input"), true);
    $id     = (int)$input['id'];
    $nama   = $conn->real_escape_string($input['nama_kelas']);
    $status = $conn->real_escape_string($input['status']);
    $jumlah = (int)$input['jumlah_siswa'];

    $sql = "UPDATE informasi_kelas
            SET nama_kelas='$nama', status='$status', jumlah_siswa=$jumlah
            WHERE id=$id";
    if ($conn->query($sql)) {
        // Ambil lagi data yang sudah diperbarui
        $result = $conn->query("SELECT * FROM informasi_kelas WHERE id=$id");
        $row = $result->fetch_assoc();

        echo json_encode($row, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(500);
        echo json_encode(["error" => $conn->error]);
    }
    break;


    case 'DELETE':
        $input = json_decode(file_get_contents("php://input"), true);
        $id = (int)$input['id'];

        $sql = "DELETE FROM informasi_kelas WHERE id=$id";
        if ($conn->query($sql)) {
            echo json_encode(["message" => "Kelas berhasil dihapus"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => $conn->error]);
        }
        break;

    default:
        http_response_code(405); 
        echo json_encode(["error" => "Metode tidak didukung"]);
        break;
}
