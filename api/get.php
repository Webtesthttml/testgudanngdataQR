<?php
header("Content-Type: application/json");
include "config.php";
$id = $conn->real_escape_string($_GET["id"] ?? "");
if (!$id) { echo json_encode(["error" => "ID tidak ditemukan"]); exit; }
$res = $conn->query("SELECT * FROM users WHERE uid = '$id' LIMIT 1");
if ($res && $res->num_rows > 0) echo json_encode($res->fetch_assoc());
else echo json_encode(["error" => "Data tidak ditemukan"]);
?>