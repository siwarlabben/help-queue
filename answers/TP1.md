# TP1 — Réponses

## Exercice 2 — Découverte du projet

- La route de la page d'accueil (`/`) se trouve dans `routes/web.php` et renvoie la vue `welcome`.
- `DB_CONNECTION` vaut `sqlite` dans `.env`.
- À l'exercice 2, Laravel avait déjà créé trois migrations : `users`, `cache` et `jobs`. La migration `tickets` a été ajoutée à l'exercice 7.
- `app/Models/User.php` autorise les champs `name`, `email` et `password` avec l'attribut `#[Fillable([...])]`.

## Questions des exercices

### Question 1

`.env` contient la configuration propre à la machine et des valeurs sensibles, donc il ne faut pas la publier. `vendor/` contient les dépendances installées par Composer ; elles peuvent être recréées avec `composer install` et n'ont pas besoin d'être versionnées.

### Question 2

L'adresse `/helo` renvoie une erreur 404, car aucune route ne correspond à cette adresse.

### Question 3

`/hello/a/b` ne correspond pas à `/hello/{name}` : le paramètre `{name}` capture un seul segment d'URL, et non plusieurs segments séparés par `/`.

### Question 4

`<marquee>` est affiché comme du texte, sans créer de balise HTML. Les doubles accolades `{{ }}` échappent la valeur pour éviter qu'un contenu utilisateur soit interprété comme du HTML.

### Question 5

La table contient sept colonnes : `id`, `name`, `topic`, `description`, `status`, `created_at` et `updated_at`. La ligne `$table->timestamps()` crée les deux colonnes de date `created_at` et `updated_at`.

### Question 6

`Illuminate\Database\Eloquent\MassAssignmentException Add [name] to fillable property to allow mass assignment on [App\Models\Ticket].`

### Question 7

Mon ticket porte le numéro 4, car il est créé après les trois premiers et la liste est triée du plus ancien au plus récent (`created_at`, puis `id` en cas d'égalité).

## Bonus

L'URL `/tickets/999` renvoie une erreur 404 si aucun ticket ne possède l'identifiant 999. Le binding implicite de `Ticket $ticket` cherche le ticket correspondant et répond 404 quand il est absent.

## Questions de fin de TP

### 1. Chemin d'une requête vers `/tickets`

La route dans `routes/web.php` appelle `TicketController::index`. Le contrôleur lit les tickets avec le modèle `Ticket`, Eloquent récupère les lignes dans la base SQLite, puis le contrôleur transmet les résultats à `resources/views/tickets/index.blade.php`, qui utilise le layout `resources/views/layouts/app.blade.php`.

### 2. Rôle d'une migration

Une migration décrit une évolution de la structure de la base de données en code versionné. Elle permet à toute l'équipe d'appliquer les mêmes changements dans le même ordre et de les annuler, au lieu de modifier manuellement chaque base.

### 3. Rôle de `$fillable`

Par défaut, Eloquent bloque l'assignation de masse pour protéger les modèles contre l'écriture de champs non autorisés. `$fillable` énumère les champs que `Ticket::create(...)` a le droit d'enregistrer.
