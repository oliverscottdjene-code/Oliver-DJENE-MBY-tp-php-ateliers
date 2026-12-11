<?php

require_once __DIR__ . '/../config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$id = $_GET['id'] ?? '';
$atelier = (is_string($id) && $id !== '') ? trouverAtelier($ateliers, $id) : null;

if ($atelier === null) {
    http_response_code(404);
    require PROJECT_ROOT . '/fragments/header.php';
    echo '<p>Atelier introuvable (404).</p>';
    include PROJECT_ROOT . '/fragments/footer.php';
    exit;
}

$reste = placesRestantes($atelier['capacite'], $atelier['inscrits']);
$statut = statutPlaces($reste);

require PROJECT_ROOT . '/fragments/header.php';
?>

<h1><?= htmlspecialchars($atelier['titre']) ?></h1>
<p>Jour : <?= htmlspecialchars($atelier['jour']) ?></p>
<p>Capacité : <?= $atelier['capacite'] ?></p>
<p>Inscrits : <?= $atelier['inscrits'] ?></p>
<p>Places restantes : <?= $reste ?></p>
<p>Statut : <?= htmlspecialchars($statut) ?></p>

<?php if ($reste > 0): ?>
    <p><a href="<?= BASE_URL ?>/ateliers/participation.php?id=<?= urlencode($atelier['id']) ?>">Demander à participer</a></p>
<?php endif; ?>

<?php
include PROJECT_ROOT . '/fragments/footer.php';