<?php
$mysqli = new mysqli("localhost", "root", "", "atelierdb");

$id = intval($_GET['id']);
$atelier = $mysqli->query("SELECT * FROM ateliers WHERE id=$id")->fetch_assoc();

$machines = [];
$res = $mysqli->query("SELECT * FROM machines WHERE atelier_id=$id");
while ($row = $res->fetch_assoc()) {
    $machines[] = $row;
}

echo json_encode([
    "nom" => $atelier["nom"],
    "machines" => $machines
]);
?>
