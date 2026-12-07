# Modélisation du projet Helpdesk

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

## Remarques

- Le ticket et l'utilisateur sont deux objets distincts : leurs informations ne sont pas mélangées.
- Aucune base de données ni interface HTML à ce stade : les objets existent en mémoire.