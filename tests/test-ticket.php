<?php

require_once __DIR__ . '/../src/Ticket.php';

$ticket1 = new Ticket(
    1,
    'Ordinateur ne démarre plus',
    "Le PC de l'utilisateur reste sur un écran noir au démarrage.",
    'haute',
    'ouvert'
);

$ticket2 = new Ticket(
    2,
    "Impossible d'accéder à la messagerie",
    'Le mot de passe est refusé à la connexion à la messagerie.',
    'normale',
    'ouvert'
);

echo "Ticket 1 : " . $ticket1->title . " (id " . $ticket1->id . ")" . PHP_EOL;
echo "Ticket 2 : " . $ticket2->title . " (id " . $ticket2->id . ")" . PHP_EOL;

// Vérification de l'indépendance des objets
$ticket1->title = 'Ordinateur en panne';

echo PHP_EOL . "Après modification du ticket 1 :" . PHP_EOL;
echo "Ticket 1 : " . $ticket1->title . PHP_EOL;
echo "Ticket 2 : " . $ticket2->title . PHP_EOL;