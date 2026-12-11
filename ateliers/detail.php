<?php
require_once __DIR__ . '/../config.php';
require __DIR__ . '/../donnees.php';
require __DIR__ . '/../fonctions.php';

$id = $_GET['id'] ?? '';

$atelier = trouverAtelier($ateliers, $id);
if ($atelier == null) {

    http_response_code(404);

    echo "Atelier introuvable";

}