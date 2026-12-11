<?php

require_once __DIR__ . '/config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$jour = $_GET['jour'] ?? null;
$erreur = null;
$liste = [];

if ($jour === null || $jour === '') {
    $liste = $ateliers;
} elseif ($jour === '1' || $jour === '2') {
    foreach ($ateliers as $a) {
        if ($a['jour'] === $jour) {
            $liste[] = $a;
        }
    }
} else {
    $erreur = 'Valeur de jour invalide (utilisez 1 ou 2).';
}

$nbAteliers = count($liste);
$totalPlaces = 0;
foreach ($liste as $a) {
    $totalPlaces += placesRestantes($a['capacite'], $a['inscrits']);
}

$atelierDispo = null;
$i = 0;
while ($i < count($liste)) {
    if (placesRestantes($liste[$i]['capacite'], $liste[$i]['inscrits']) > 0) {
        $atelierDispo = $liste[$i];
        break;
    }
    $i++;
}

$bilan = 'Nombre d\'ateliers affichés : ' . $nbAteliers . ' - Total des places restantes : ' . $totalPlaces;

require PROJECT_ROOT . '/fragments/header.php';
?>

<h1>Programme des ateliers</h1>

<p>
    <a href="<?= BASE_URL ?>/index.php">Tous les jours</a>
    <?php for ($j = 1; $j <= 2; $j++): ?>
        | <a href="<?= BASE_URL ?>/index.php?jour=<?= $j ?>">Jour <?= $j ?></a>
    <?php endfor; ?>
</p>

<?php if ($erreur !== null): ?>
    <p><?= htmlspecialchars($erreur) ?></p>
<?php else: ?>
    <p><?= htmlspecialchars($bilan) ?></p>

    <h2>Atelier à découvrir</h2>
    <?php if ($atelierDispo !== null): ?>
        <p><?= htmlspecialchars($atelierDispo['titre']) ?></p>
    <?php else: ?>
        <p>Aucun atelier disponible.</p>
    <?php endif; ?>

    <ul>
        <?php foreach ($liste as $a): ?>
            <?php $reste = placesRestantes($a['capacite'], $a['inscrits']); ?>
            <li>
                <?= htmlspecialchars($a['titre']) ?>
                - Jour <?= htmlspecialchars($a['jour']) ?>
                - Places restantes : <?= $reste ?>
                - <a href="<?= BASE_URL ?>/ateliers/detail.php?id=<?= urlencode($a['id']) ?>">Voir la fiche</a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php
include PROJECT_ROOT . '/fragments/footer.php';
