<?php

require_once __DIR__ . '/../src/Utilisateur.php';
require_once __DIR__ . '/helpers.php';


$user = new Utilisateur(1, 'Martin', 'Claire', 'claire.martin@example.com');
$user->display();
echo PHP_EOL;

check('getFullName() retourne « Claire Martin »', $user->getFullName() === 'Claire Martin');

$user->changeEmail('c.martin@example.com');
check('Un e-mail valide est accepté', $user->getEmail() === 'c.martin@example.com');

expectException('Un e-mail invalide est refusé', function () use ($user) {
    $user->changeEmail('pas-un-email');
});
check("L'e-mail est inchangé après un refus", $user->getEmail() === 'c.martin@example.com');

expectException('Création avec un nom vide refusée', function () {
    new Utilisateur(2, '', 'Paul', 'paul@example.com');
});

summary();
