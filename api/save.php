<?php
header("Content-Type: application/json");
include "config.php";
$input = json_decode(file_get_contents("php://input"), true);
if (!$input || !isset($input["uid"], $input["name"])) {
    echo json_encode(["success" => false, "message" => "Data tidak lengkap"]);
    exit;
}
$uid = $conn->real_escape_string($input["uid"]);
$name = $conn->real_escape_string($input["name"]);
$phone = $conn->real_escape_string($input["phone"] ?? "");
$nid = $conn->real_escape_string($input["nid"] ?? "");
$email = $conn->real_escape_string($input["email"] ?? "");
$address = $conn->real_escape_string($input["address"] ?? "");
$sql = "INSERT INTO users (uid, name, phone, nid, email, address) VALUES ('$uid', '$name', '$phone', '$nid', '$email', '$address')";
if ($conn->query($sql)) echo json_encode(["success" => true]);
else echo json_encode(["success" => false, "message" => $conn->error]);
?>