<?php
header('Content-Type: application/json');
session_start();
if(!isset($_SESSION['username'])) exit();

$data = json_decode(file_get_contents("php://input"), true);
$id = intval($data['id']);
$atelier_id = intval($data['atelier_id']);
$x = floatval($data['x']);
$y = floatval($data['y']);

$conn = new mysqli("localhost","root","","atelierdb");
if($conn->connect_error){ echo json_encode(["error"=>"Connexion échouée"]); exit(); }

$stmt = $conn->prepare("UPDATE machines SET atelier_id=?, x=?, y=? WHERE id=?");
$stmt->bind_param("iddi", $atelier_id, $x, $y, $id);
$stmt->execute();
$stmt->close();
$conn->close();

echo json_encode(["success"=>true]);
