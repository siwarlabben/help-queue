Q1:Les noms peuvent changer d’une exécution à l’autre, car Faker génère des prénoms aléatoires. Un prénom peut toutefois se répéter par hasard
Q2:/tickets/999` affiche une erreur 404, car aucun ticket ne possède cet identifiant. Laravel cherche le ticket grâce au paramètre `{ticket}` de la route et à `Ticket $ticket` dans le contrôleur.

Q3:/tickets/create` renvoie 404 parce que Laravel rencontre d’abord `/tickets/{ticket}` et interprète `create` comme l’identifiant d’un ticket inexistant.
Q4: Sans @csrf, mon formulaire a quand même été accepté et aucun code 419 ne s’est affiché. Le jeton CSRF protège contre les requêtes falsifiées envoyées depuis un autre site au nom de l’utilisateur.
Q5:e nom reste dans le formulaire grâce à `old('name')` dans le champ du nom.
Q6;Il faut valider côté serveur, car quelqu’un peut modifier le formulaire dans son navigateur ou envoyer une requête falsifiée. La règle `Rule::in(Ticket::TOPICS)` rejette un sujet qui n’est pas autorisé.
Q7:Le formulaire contient deux champs cachés : _token, créé par @csrf, qui protège contre les requêtes falsifiées ; et _method, créé par @method('DELETE'), qui indique à Laravel de traiter le formulaire comme une requête DELETE. Les formulaires HTML n’envoient directement que GET ou POST.
GET|HEAD  tickets             tickets.index
POST      tickets             tickets.store
GET|HEAD  tickets/create      tickets.create
GET|HEAD  tickets/{ticket}    tickets.show
DELETE    tickets/{ticket}    tickets.destroy

Showing [5] routes
Q8:Les deux listes contiennent les mêmes cinq routes. `Route::resource` génère automatiquement les routes, noms et méthodes selon les conventions de Laravel. Il fonctionne sans modifier le contrôleur parce que ses méthodes portent les noms attendus : `index`, `create`, `store`, `show` et `destroy`.
ests manuels
# TP2 — Tests manuels

- [x] `php artisan migrate:fresh --seed` crée 8 tickets
- [x] Le formulaire ajoute un ticket à la fin et affiche le message vert
- [ ] Un formulaire vide affiche deux messages d’erreur
- [ ] Un formulaire refusé conserve le nom saisi
- [ ] Le sujet `Cooking` est refusé
- [x] Details ouvre un ticket ; `/tickets/999` répond 404
- [x] La suppression demande confirmation et affiche `Ticket removed.`
Questions de fin de TP/
1. Pourquoi `/tickets/create` renvoyait-il 404 ?

La route `/tickets/{ticket}` était déclarée avant `/tickets/create`. Laravel interprétait donc `create` comme l’identifiant d’un ticket inexistant et renvoyait 404.
2. À quoi sert `@csrf` ?

`@csrf` protège contre les attaques CSRF, qui tentent de faire envoyer une requête à l’application par un utilisateur depuis un autre site. Le sujet prévoit une erreur 419 sans le jeton ; dans mon essai, le formulaire a été accepté et aucun 419 ne s’est affiché.
3. Pourquoi valider côté serveur ?

Le formulaire du navigateur peut être modifié, et une requête peut être envoyée sans utiliser ce formulaire. La validation côté serveur vérifie donc que les valeurs reçues sont autorisées, par exemple que le sujet appartient à `Ticket::TOPICS`.
