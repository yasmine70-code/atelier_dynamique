<?php
header("Content-Type: application/json; charset=UTF-8");

// Connexion à la base de données
$host = "localhost";
$user = "root";       // utilisateur par défaut XAMPP
$pass = "";           // mot de passe par défaut XAMPP (vide)
$db   = "atelierdb";  // ⚠️ à adapter selon le nom de ta base

$conn = new mysqli($host, $user, $pass, $db);

// Vérification de connexion
if ($conn->connect_error) {
    echo json_encode(["error" => "Échec de connexion : " . $conn->connect_error]);
    exit;
}

// Récupération des données envoyées
$data = json_decode(file_get_contents("php://input"), true);
$username = $data["username"] ?? "";
$password = $data["password"] ?? "";

// Vérification champs vides
if (!$username || !$password) {
    echo json_encode(["error" => "Veuillez remplir tous les champs."]);
    exit;
}

// Vérifier si l'utilisateur existe déjà
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode(["error" => "Ce nom d'utilisateur existe déjà."]);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// Hasher le mot de passe
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Insérer l'utilisateur
$stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
$stmt->bind_param("ss", $username, $hashedPassword);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "username" => $username]);
} else {
    echo json_encode(["error" => "Erreur lors de l'inscription."]);
}

$stmt->close();
$conn->close();
?>
