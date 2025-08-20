<?php
header('Content-Type: application/json');
session_start();
if(!isset($_SESSION['username'])) {
    echo json_encode([]);
    exit();
}

$atelier_id = isset($_GET['atelier_id']) ? intval($_GET['atelier_id']) : 0;

$conn = new mysqli("localhost","root","","atelierdb");
if($conn->connect_error){
    echo json_encode(["error"=>"Connexion échouée"]);
    exit();
}

$sql = "SELECT * FROM machines WHERE atelier_id=$atelier_id OR atelier_id IS NULL";
$result = $conn->query($sql);
$machines = [];
while($row = $result->fetch_assoc()){
    $machines[] = [
        "id" => intval($row['id']),
        "nom" => $row['nom'],
        "etat" => $row['etat'],
        "programme" => $row['programme'],
        "image" => $row['image'],
        "x" => $row['x']!==null ? floatval($row['x']) : null,
        "y" => $row['y']!==null ? floatval($row['y']) : null,
        "en_atelier" => $row['atelier_id']==$atelier_id ? 1 : 0
    ];
}
echo json_encode($machines);
$conn->close();
?>