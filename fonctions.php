<?php

function placesRestantes($capacite, $inscrits) {
    return $capacite - $inscrits;
}

function statutPlaces($places) {
    if ($places === 0) {
        return 'Complet';
    } elseif ($places === 1 || $places === 2) {
        return 'Dernières places';
    } else {
        return 'Disponible';
    }
}

function trouverAtelier($ateliers, $id) {
    foreach ($ateliers as $a) {
        if ($a['id'] === $id) {
            return $a;
        }
    }
    return null;
}