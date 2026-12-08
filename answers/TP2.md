Q1:Les noms peuvent changer d’une exécution à l’autre, car Faker génère des prénoms aléatoires. Un prénom peut toutefois se répéter par hasard
Q2:/tickets/999` affiche une erreur 404, car aucun ticket ne possède cet identifiant. Laravel cherche le ticket grâce au paramètre `{ticket}` de la route et à `Ticket $ticket` dans le contrôleur.

Q3:/tickets/create` renvoie 404 parce que Laravel rencontre d’abord `/tickets/{ticket}` et interprète `create` comme l’identifiant d’un ticket inexistant.
Q4: Sans @csrf, mon formulaire a quand même été accepté et aucun code 419 ne s’est affiché. Le jeton CSRF protège contre les requêtes falsifiées envoyées depuis un autre site au nom de l’utilisateur.
Q5:e nom reste dans le formulaire grâce à `old('name')` dans le champ du nom.
Q6;Il faut valider côté serveur, car quelqu’un peut modifier le formulaire dans son navigateur ou envoyer une requête falsifiée. La règle `Rule::in(Ticket::TOPICS)` rejette un sujet qui n’est pas autorisé.
Q7:Le formulaire contient deux champs cachés : _token, créé par @csrf, qui protège contre les requêtes falsifiées ; et _method, créé par @method('DELETE'), qui indique à Laravel de traiter le formulaire comme une requête DELETE. Les formulaires HTML n’envoient directement que GET ou POST.