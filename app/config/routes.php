<?php
Flight::route('GET /test-db', function () {
    try {
        $version = Flight::db()->query('SELECT VERSION() AS v')->fetch();
        echo 'Connexion MySQL OK, version : ' . $version['v'];
    } catch (Throwable $e) {
        echo 'ERREUR : ' . $e->getMessage();
    }
});