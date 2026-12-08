# TP1 — Réponses

## Exercice 2 — Découverte du projet

- La route de la page d’accueil `/` se trouve dans `routes/web.php` et affiche la vue `welcome`.
- Dans `.env`, `DB_CONNECTION` vaut `sqlite`.
- Au début de l’exercice 2, Laravel avait déjà créé trois migrations : `users`, `cache` et `jobs`. La migration de la table `tickets` a été ajoutée à l’exercice 7.
- Dans `app/Models/User.php`, les champs autorisés par `Fillable` sont `name`, `email` et `password`.

## Questions des exercices

### Question 1

Le fichier `.env` contient la configuration propre à chaque machine et peut contenir des informations sensibles. Il ne doit donc pas être publié. Le dossier `vendor/` contient les dépendances installées par Composer ; elles peuvent être recréées avec `composer install`.

### Question 2

L’adresse `/helo` renvoie une erreur 404 parce qu’aucune route ne correspond à cette adresse.

### Question 3

`/hello/a/b` ne correspond pas à la route `/hello/{name}` : le paramètre `{name}` capture un seul segment de l’adresse, pas plusieurs segments séparés par `/`.

### Question 4

`<marquee>Bob` s’affiche comme du texte, sans créer de balise HTML. Les doubles accolades `{{ }}` échappent la valeur et empêchent le navigateur de l’interpréter comme du code HTML.

### Question 5

La table `tickets` contient sept colonnes : `id`, `name`, `topic`, `description`, `status`, `created_at` et `updated_at`. La ligne `$table->timestamps()` crée `created_at` et `updated_at`.

### Question 6

`Illuminate\Database\Eloquent\MassAssignmentException Add [name] to fillable property to allow mass assignment on [App\Models\Ticket].`

### Question 7

Mon ticket, Siwar, porte le numéro 4. Il a été créé après les trois premiers. La liste est triée du plus ancien au plus récent, avec l’identifiant comme critère secondaire en cas d’égalité de date.

## Bonus

L’adresse `/tickets/999` renvoie une erreur 404 si aucun ticket ne possède l’identifiant 999. La liaison automatique du modèle cherche le ticket correspondant et renvoie cette erreur s’il n’existe pas.

## Questions de fin de TP

### 1. Chemin d’une requête vers `/tickets`

La route de `routes/web.php` appelle `TicketController::index`. Le contrôleur utilise le modèle `Ticket` pour récupérer les tickets dans la base SQLite, puis transmet les résultats à `resources/views/tickets/index.blade.php`. Cette vue utilise le layout `resources/views/layouts/app.blade.php`.

### 2. Rôle d’une migration

Une migration décrit une modification de la structure de la base de données sous forme de code versionné. Elle permet d’appliquer les mêmes changements dans le même ordre sur plusieurs machines et de les annuler si nécessaire.

### 3. Rôle de `$fillable`

Eloquent protège les modèles en bloquant par défaut l’assignation de masse. `$fillable` indique les champs autorisés pour des opérations comme `Ticket::create(...)`.