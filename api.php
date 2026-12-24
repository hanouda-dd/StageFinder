<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit;
}

try {
    $connexion = new PDO(
        "mysql:host=localhost;dbname=stagefinder;charset=utf8mb4",
        "root",
        ""
    );

    $connexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $requete = $connexion->query(
        "SELECT * FROM offres ORDER BY id DESC"
    );

    $offres = $requete->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($offres, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        "erreur" => "Erreur de connexion à la base de données"
    ]);
}