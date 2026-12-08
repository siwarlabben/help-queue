Q1:Les noms peuvent changer d’une exécution à l’autre, car Faker génère des prénoms aléatoires. Un prénom peut toutefois se répéter par hasard
Q2:/tickets/999` affiche une erreur 404, car aucun ticket ne possède cet identifiant. Laravel cherche le ticket grâce au paramètre `{ticket}` de la route et à `Ticket $ticket` dans le contrôleur.

Q3:/tickets/create` renvoie 404 parce que Laravel rencontre d’abord `/tickets/{ticket}` et interprète `create` comme l’identifiant d’un ticket inexistant.
