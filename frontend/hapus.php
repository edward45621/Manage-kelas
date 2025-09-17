<?php
$id = $_GET['id'] ?? null;
if ($id) {
    $data = ["id" => (int)$id];

    $options = [
        "http" => [
            "header"  => "Content-Type: application/json\r\n",
            "method"  => "DELETE",
            "content" => json_encode($data)
        ]
    ];

    $context  = stream_context_create($options);
    file_get_contents("http://localhost/managekelas/api_kelas.php", false, $context);
}

header("Location: index.php");
exit;
