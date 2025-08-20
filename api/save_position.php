<?php
$mysqli = new mysqli("localhost", "root", "", "atelierdb");

$data = json_decode(file_get_contents("php://input"), true);
$id = intval($data["id"]);
$x = intval($data["x"]);
$y = intval($data["y"]);

$mysqli->query("UPDATE machines SET x=$x, y=$y WHERE id=$id");

echo json_encode(["success" => true]);
?>
