<?php

require_once __DIR__ . '/../config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$methode = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$id = $methode === 'POST' ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$atelier = (is_string($id) && $id !== '') ? trouverAtelier($ateliers, $id) : null;

$erreurs = [];
$ok = false;
$prenom = '';
$placesSaisies = '';
$nbPlaces = 0;

if ($atelier === null) {
    $erreurs[] = 'Atelier introuvable ou identifiant manquant.';
} else {
    $reste = placesRestantes($atelier['capacite'], $atelier['inscrits']);

    if ($methode === 'POST') {
        $prenom = trim((string) ($_POST['prenom'] ?? ''));
        $placesSaisies = str_replace(',', '.', trim((string) ($_POST['places'] ?? '')));

        if ($atelier !== null && $reste > 0) {
            if ($prenom === '') {
                $erreurs[] = 'Le prénom ne peut pas être vide.';
            }

            if ($placesSaisies === '' || !preg_match('/^-?\d+(\.\d+)?$/', $placesSaisies)) {
                $erreurs[] = 'Indiquez un nombre entier de places entre 1 et 3.';
            } elseif (strpos($placesSaisies, '.') !== false || !ctype_digit($placesSaisies)) {
                $erreurs[] = 'Le nombre de places doit être un entier (pas de décimales).';
            } else {
                $nbPlaces = (int) $placesSaisies;
                if ($nbPlaces < 1 || $nbPlaces > 3) {
                    $erreurs[] = 'Le nombre de places doit être compris entre 1 et 3.';
                } elseif ($nbPlaces > $reste) {
                    $erreurs[] = 'Il reste seulement ' . $reste . ' place(s) disponible(s).';
                }
            }

            if (empty($erreurs)) {
                $ok = true;
            }
        } else {
            $erreurs[] = 'Il ne reste plus de place pour cet atelier.';
        }
    }
}

require PROJECT_ROOT . '/fragments/header.php';
?>

<h1><?= $atelier ? htmlspecialchars($atelier['titre']) : 'Participation' ?></h1>

<?php foreach ($erreurs as $erreur): ?>
    <p><?= htmlspecialchars($erreur) ?></p>
<?php endforeach; ?>

<?php if ($ok && $atelier): ?>
    <h2>Récapitulatif</h2>
    <p>Prénom : <?= htmlspecialchars($prenom) ?></p>
    <p>Atelier : <?= htmlspecialchars($atelier['titre']) ?></p>
    <p>Nombre de places : <?= $nbPlaces ?></p>
<?php elseif ($atelier): ?>
    <form method="post" action="<?= BASE_URL ?>/ateliers/participation.php?id=<?= urlencode($atelier['id']) ?>">
        <input type="hidden" name="id" value="<?= htmlspecialchars($atelier['id']) ?>">
        <p>
            <label>Prénom : <input type="text" name="prenom" value="<?= htmlspecialchars($prenom) ?>"></label>
        </p>
        <p>
            <label>Nombre de places : <input type="text" name="places" value="<?= htmlspecialchars($_POST['places'] ?? '') ?>"></label>
        </p>
        <button type="submit">Envoyer</button>
    </form>
<?php endif; ?>

<?php
include PROJECT_ROOT . '/fragments/footer.php';