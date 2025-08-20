<?php
header('Content-Type: application/json'); // Toujours JSON
header('Access-Control-Allow-Origin: *'); // si nécessaire pour tests locaux

$conn = new mysqli("localhost", "root", "", "atelierdb");
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Connexion échouée: " . $conn->connect_error]);
    exit;
}

// Lire le POST JSON
$data = json_decode(file_get_contents("php://input"), true);
$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

if (!$username || !$password) {
    echo json_encode(["error" => "Veuillez remplir tous les champs"]);
    exit;
}

// Préparer la requête pour éviter injections SQL
$stmt = $conn->prepare("SELECT username, role FROM users WHERE username=? AND password=?");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo json_encode($user); // JSON renvoyé pour JS
} else {
    echo json_encode(["error" => "Identifiants incorrects"]);
}

$stmt->close();
$conn->close();
?>
