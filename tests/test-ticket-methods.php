<?php



require_once __DIR__ . '/../src/Ticket.php';
require_once __DIR__ . '/helpers.php';

$ticket = new Ticket(
    10,
    'Problème imprimante',
    "L'imprimante du service comptabilité n'imprime plus.",
    'basse',
    'ouvert'
);


echo '--- Avant les modifications ---' . PHP_EOL;
$ticket->display();

$ticket->changeTitle('Imprimante hors service');
$ticket->changePriority('critique');
$ticket->close();

echo PHP_EOL . '--- Après les modifications ---' . PHP_EOL;
$ticket->display();
echo PHP_EOL;

check('Le titre a été modifié', $ticket->getTitle() === 'Imprimante hors service');
check('La priorité a été modifiée', $ticket->getPriority() === 'critique');
check("L'état est devenu ferme", $ticket->getStatus() === 'ferme');

summary();
