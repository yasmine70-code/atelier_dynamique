<?php
header('Content-Type: application/json; charset=utf-8');

// Connexion MySQL
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "atelierdb";
$conn = new mysqli($host, $user, $pass, $dbname);
if($conn->connect_error) {
    echo json_encode(["success"=>false,"message"=>"Connexion échouée: ".$conn->connect_error]);
    exit;
}

// Récupérer méthode et input
$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch($method){
    case 'GET':
        $sql = "SELECT id, nom, responsable, description FROM ateliers";
        $res = $conn->query($sql);
        $ateliers = [];
        while($row = $res->fetch_assoc()) $ateliers[] = $row;
        echo json_encode($ateliers, JSON_PRETTY_PRINT);
        break;

    case 'POST':
        if(!isset($input['nom'],$input['responsable'])) {
            echo json_encode(["success"=>false,"message"=>"Nom et responsable obligatoires"]);
            break;
        }
        $stmt = $conn->prepare("INSERT INTO ateliers (nom,responsable,description) VALUES (?,?,?)");
        $stmt->bind_param("sss",$input['nom'],$input['responsable'],$input['description']);
        if($stmt->execute()) echo json_encode(["success"=>true]);
        else echo json_encode(["success"=>false,"message"=>$stmt->error]);
        break;

    case 'PUT':
        if(!isset($input['id'],$input['nom'],$input['responsable'])) {
            echo json_encode(["success"=>false,"message"=>"Données manquantes"]);
            break;
        }
        $stmt = $conn->prepare("UPDATE ateliers SET nom=?, responsable=?, description=? WHERE id=?");
        $stmt->bind_param("sssi",$input['nom'],$input['responsable'],$input['description'],$input['id']);
        if($stmt->execute()) echo json_encode(["success"=>true]);
        else echo json_encode(["success"=>false,"message"=>$stmt->error]);
        break;

    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if(!$id){ echo json_encode(["success"=>false,"message"=>"ID manquant"]); break; }
        $stmt = $conn->prepare("DELETE FROM ateliers WHERE id=?");
        $stmt->bind_param("i",$id);
        if($stmt->execute()) echo json_encode(["success"=>true]);
        else echo json_encode(["success"=>false,"message"=>$stmt->error]);
        break;

    default:
        echo json_encode(["success"=>false,"message"=>"Méthode non autorisée"]);
        break;
}

$conn->close();
?>
