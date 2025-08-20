<?php
header('Content-Type: application/json');
session_start();
if(!isset($_SESSION['username'])) exit();

$data = json_decode(file_get_contents("php://input"), true);
$id = intval($data['id']);
$atelier_id = intval($data['atelier_id']);

$conn = new mysqli("localhost","root","","atelierdb");
if($conn->connect_error){ echo json_encode(["error"=>"Connexion échouée"]); exit(); }

// Sauvegarde avant suppression
$stmt = $conn->prepare("INSERT INTO machines_deleted SELECT * FROM machines WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$stmt->close();

// Retirer de l'atelier
$stmt2 = $conn->prepare("UPDATE machines SET atelier_id=NULL, x=NULL, y=NULL WHERE id=?");
$stmt2->bind_param("i",$id);
$stmt2->execute();
$stmt2->close();
$conn->close();

echo json_encode(["success"=>true]);
