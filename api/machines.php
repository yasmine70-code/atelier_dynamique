<?php
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "atelierdb");

if ($conn->connect_error) {
    echo json_encode(["error" => "Connexion échouée"]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $atelier_id = $_GET['atelier_id'];
    $result = $conn->query("SELECT * FROM machines WHERE atelier_id=$atelier_id");
    $machines = [];
    while ($row = $result->fetch_assoc()) {
        $machines[] = $row;
    }
    echo json_encode($machines);
}
elseif ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $atelier_id = $data['atelier_id'];
    $nom = $data['nom'];
    $x = $data['posX'];
    $y = $data['posY'];
    $conn->query("INSERT INTO machines (atelier_id, nom, posX, posY) VALUES ('$atelier_id','$nom','$x','$y')");
    echo json_encode(["success" => true]);
}
elseif ($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data['id'];
    $x = $data['posX'];
    $y = $data['posY'];
    $conn->query("UPDATE machines SET posX='$x', posY='$y' WHERE id=$id");
    echo json_encode(["success" => true]);
}
?>
<?php
header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$conn = new mysqli("localhost", "root", "", "studyshare"); // change selon ta config
if ($conn->connect_error) { die(json_encode(["error"=>"Connexion échouée"])); }

switch($method) {
    case 'GET':
        $atelierId = isset($_GET['atelier_id']) ? intval($_GET['atelier_id']) : 0;
        $res = $conn->query("SELECT * FROM machines WHERE atelier_id = $atelierId OR atelier_id IS NULL");
        $machines = [];
        while($row = $res->fetch_assoc()) { $machines[] = $row; }
        echo json_encode($machines);
        break;

    case 'POST': // ajouter machine à atelier
        $data = json_decode(file_get_contents('php://input'), true);
        $id = intval($data['id']);
        $atelierId = intval($data['atelier_id']);
        $conn->query("UPDATE machines SET atelier_id=$atelierId WHERE id=$id");
        echo json_encode(["success"=>true]);
        break;

    case 'PUT': // modifier position machine
        $data = json_decode(file_get_contents('php://input'), true);
        $id = intval($data['id']);
        $x = floatval($data['x']);
        $y = floatval($data['y']);
        $conn->query("UPDATE machines SET x=$x, y=$y WHERE id=$id");
        echo json_encode(["success"=>true]);
        break;

    case 'DELETE': // retirer machine de l’atelier
        $id = intval($_GET['id']);
        $conn->query("UPDATE machines SET atelier_id=NULL WHERE id=$id");
        echo json_encode(["success"=>true]);
        break;
}
$conn->close();
?>
