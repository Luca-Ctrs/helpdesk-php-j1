# Helpdesk – PHP orienté objet (Jour 1)

## Présentation

Le Helpdesk est une application interne de gestion des incidents informatiques. Ce premier jour
construit le socle métier : des classes PHP (`Ticket`, `Utilisateur`...) manipulées en mémoire,
sans base de données ni interface web.

## Prérequis techniques

- PHP 8.4 minimum
- Un terminal
- Git

## Exécution

```bash
php index.php              # scénario Helpdesk complet
php tests/run-all.php      # tous les tests
php tests/test-ticket.php  # un test précis
php -l src/Ticket.php      # contrôle de syntaxe d'un fichier précis
```

## Modélisation

| Objet       | Propriétés possibles | Comportements possibles   |
|-------------|----------------------|---------------------------|
| Ticket      | Identifiant          | Afficher les informations |
|             | Titre                | Modifier le titre         |
|             | Description          | Changer la priorité       |
|             | Priorité             | Fermer le ticket          |
|             | État                 |                           |
|             | Date de création     |                           |
| Utilisateur | Identifiant          | Afficher les informations |
|             | Nom                  | Modifier l'e-mail         |
|             | Prénom               | Obtenir le nom complet    |
|             | E-mail               |                           |

Détail dans `docs/modelisation.md`.

## Fonctionnalités disponibles

- Création de tickets (identifiant, titre, description, priorité, état)
- Propriétés typées et privées, lecture via des getters
- Méthodes métier : `display()`, `changeTitle()`, `changePriority()`, `changeStatus()`, `close()`
- Règles métier : priorités `basse`, `normale`, `haute`, `critique` ; états `ouvert`, `en_cours`, `ferme` ;
  titre non vide ; valeurs invalides refusées par une `InvalidArgumentException`
- Classe `Utilisateur` avec validation de l'e-mail

## Structure

```
helpdesk/
├── src/        classes métier
├── tests/      fichiers de test (php tests/run-all.php)
├── docs/       modélisation, bilan
├── index.php   scénario complet
└── README.md
```

## Difficultés rencontrées (assez simple à résoudre en réalité)

- Association du dépôt GitHub : l'URL du dépôt distant avait été saisie sans `https://`, ce qui
  provoquait l'erreur « does not appear to be a git repository ». Corrigée avec `git remote set-url`.


## Easter Egg caché dans un commentaire d'une ligne de code

- 48.