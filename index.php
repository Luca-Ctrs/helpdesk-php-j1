<?php

require_once __DIR__ . '/src/Ticket.php';

echo 'Bienvenue dans le projet Helpdesk !' . PHP_EOL . PHP_EOL;


$tickets = [
    new Ticket(1, 'Ordinateur ne démarre plus', "Le PC reste sur un écran noir au démarrage.", 'haute', 'ouvert'),
    new Ticket(2, 'Problème de connexion Wi-Fi', 'Le Wi-Fi se déconnecte toutes les dix minutes.', 'normale', 'ouvert'),
    new Ticket(3, 'Accès à la messagerie impossible', 'Le mot de passe est refusé à la connexion.', 'critique', 'ouvert'),
];


echo '=== État initial ===' . PHP_EOL;
foreach ($tickets as $ticket) {
    $ticket->display();
    echo PHP_EOL;
}



$tickets[1]->changePriority('haute');
$tickets[2]->changeTitle('Accès à la messagerie bloqué');
$tickets[0]->close();


try {
    $tickets[1]->changePriority('urgente++');
} catch (InvalidArgumentException $e) {
    echo 'Valeur refusée : ' . $e->getMessage() . PHP_EOL . PHP_EOL;
}

echo '=== État final ===' . PHP_EOL;
foreach ($tickets as $ticket) {
    $ticket->display();
    echo PHP_EOL;
}
