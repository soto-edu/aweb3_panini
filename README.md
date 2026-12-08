## Configuration du projet avec Composer

Mise en place d'une structure pour un projet web en utilisant variables d'environements

### Etapes à faire pour lancer le projet

1. Depuis le terminal, dans le dossier du projet

```bash
composer install
```

2. Copier le fichier ./config/env/.env.conf à la racine du projet avec les information de votre environnement

```bash
cp ./config/env/.env.conf ./.env
```

### Avec Docker
```bash
docker compose up -d --build
docker compose exec web composer install
```

### Mettre à jour les données du volume 
Si on doit mettre à jour la DB disponible sur `config\db\init.sql`
On peut supprimer le volume et lancer la creation à nouveau

```bash
docker compose down -v
docker compose up -d --build
```

### Comptes de test
- Email : admin@panini.local ; Mdp : admin123 
- Email : modo@panini.local ; Mdp : mod123 