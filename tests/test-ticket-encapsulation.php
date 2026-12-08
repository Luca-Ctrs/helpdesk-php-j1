<?php

require_once __DIR__ . '/../src/Ticket.php';
require_once __DIR__ . '/helpers.php';

$ticket = new Ticket(1, 'Ordinateur ne démarre plus', 'Écran noir au démarrage.', 'haute', 'ouvert');

// T03
check('T03 - getTitle() retourne le titre', $ticket->getTitle() === 'Ordinateur ne démarre plus');
check('getId(), getPriority() et getStatus() retournent les valeurs', $ticket->getId() === 1 && $ticket->getPriority() === 'haute' && $ticket->getStatus() === 'ouvert');

// T04
$ticket->changeTitle('PC portable en panne');
check('T04 - titre valide accepté', $ticket->getTitle() === 'PC portable en panne');

// T07
expectException('T07 - titre vide refusé', function () use ($ticket) {
    $ticket->changeTitle('');
});
expectException('T07 - titre composé uniquement d\'espaces refusé', function () use ($ticket) {
    $ticket->changeTitle('     ');
});
check('Le titre est inchangé après un refus', $ticket->getTitle() === 'PC portable en panne');

// T06
expectException('T06 - priorité « urgente++ » refusée', function () use ($ticket) {
    $ticket->changePriority('urgente++');
});
check('La priorité est inchangée après un refus', $ticket->getPriority() === 'haute');

// T05
$ticket->changePriority('critique');
check('T05 - priorité « critique » acceptée', $ticket->getPriority() === 'critique');

// Etats
expectException('État inconnu refusé', function () use ($ticket) {
    $ticket->changeStatus('termine');
});

$ticket->changeStatus('en_cours');
check('État « en_cours » accepté', $ticket->getStatus() === 'en_cours');

// T08
$ticket->close();
check('T08 - close() passe le ticket à ferme', $ticket->getStatus() === 'ferme');

// T09
expectException('T09 - lecture directe de $ticket->title refusée', function () use ($ticket) {
    echo $ticket->title; // Salut à toi développeur, si qlq lis ça, je suis à la recherche d'un stage ; venez MP svp
}, Error::class);
expectException('T09 - modification directe de $ticket->priority refusée', function () use ($ticket) {
    $ticket->priority = 'priorite_inconnue';
}, Error::class);

// Valeurs invalides dès création
expectException('Création avec une priorité invalide refusée', function () {
    new Ticket(2, 'Titre', 'Description', 'urgente++', 'ouvert');
});
expectException('Création avec un titre vide refusée', function () {
    new Ticket(3, '   ', 'Description', 'basse', 'ouvert');
});

summary();
