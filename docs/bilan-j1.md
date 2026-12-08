# Bilan du Jour 1 – Questions de recul


**1. Quelle est la différence entre une classe et un objet ?**
Une classe est un modèle qui décrit les propriétés et les comportements d'un type d'élément
(par exemple `Ticket`). Un objet est une instance concrète de ce modèle, créée avec `new`,
qui possède ses propres valeurs (par exemple le ticket n°1 « Ordinateur ne démarre plus »).

**2. Pourquoi peut-on créer plusieurs objets à partir d'une même classe ?**
Parce que la classe est un modèle réutilisable. Chaque `new Ticket(...)` crée un objet distinct en
mémoire, avec ses propres valeurs : modifier un ticket ne modifie pas les autres.

**3. Quel est le rôle du constructeur ?**
Le constructeur (`__construct`) est appelé automatiquement à la création d'un objet. Il initialise
les propriétés et peut vérifier que les valeurs reçues sont valides.

**4. À quoi servent les propriétés ?**
Elles stockent les données de l'objet, c'est-à-dire son état (identifiant, titre, priorité, état...).

**5. Quelle est la différence entre une propriété et une méthode ?**
Une propriété est une information stockée dans l'objet. Une méthode est une action que l'objet
sait réaliser (afficher, modifier le titre, fermer...).

**6. Pourquoi utilise-t-on des propriétés privées ?**
Pour protéger les données : personne ne peut les modifier directement depuis l'extérieur, ce qui
évite d'enregistrer des valeurs incohérentes. C'est le principe d'encapsulation.

**7. Quel est le rôle d'une méthode publique ?**
C'est le point d'accès autorisé à l'objet : elle permet de lire ou de modifier ses données
en appliquant les règles métier.

**8. Pourquoi faut-il contrôler les valeurs reçues par une méthode ?**
Pour empêcher les valeurs invalides (priorité inconnue, titre vide) d'être enregistrées et garder
l'objet toujours cohérent. Une valeur invalide déclenche une exception.

**9. Quelle différence existe entre une méthode d'instance et une méthode statique ?**
Une méthode d'instance s'appelle sur un objet (`$ticket->close()`) et utilise l'état de cet objet
via `$this`. Une méthode statique s'appelle sur la classe (`EmailValidator::isValid(...)`),
sans créer d'objet et sans `$this`.

**10. Pourquoi est-il préférable de séparer la classe Ticket du fichier qui exécute le scénario ?**
Chaque fichier a un rôle précis (séparation des responsabilités). La classe peut être réutilisée
par `index.php` et par plusieurs tests sans duplication, et le code est plus lisible et plus facile
à maintenir.
