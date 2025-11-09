<?php
header("Content-Type: application/json");
include "config.php";
$res = $conn->query("SELECT uid, name FROM users ORDER BY name ASC");
$data = [];
while ($row = $res->fetch_assoc()) { $data[] = $row; }
echo json_encode($data);
?>