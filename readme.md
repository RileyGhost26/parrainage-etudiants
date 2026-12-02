# Plateforme Web de Parrainage Étudiant (PHP sans Base de Données)

Application web développée en **PHP 8.2** permettant d'inscrire des parrains et des filleuls, puis de former automatiquement ou manuellement des binômes selon la filière et la disponibilité. La persistance des données repose sur des fichiers **JSON** sécurisés par verrouillage (`flock`).

## Équipe & Rôles

| Nom complet | Rôle | Responsabilités principales |
| :--- | :--- | :--- |
| **Paul Emmanuel Thôby Sassou** | **Lead** | Coordination Git/GitHub, revue des PR, documentation, pipeline CI/CD (`ci.yml`) et déploiement |
| *Koffi Bosson Tresor* | **Dev A** | Stockage JSON sans BD (`src/Storage.php`), structure des données et tests automatisés (`tests/run.php`) |
| *Assamoi Jean Daniel* | **Dev B** | Logique métier PHP, formulaires d'inscription (`inscription.php`) et attribution des binômes (`parrainage.php`) |
| *Felix Okon* | **Dev C** | Interface utilisateur (`style.css`), conteneurisation Docker (`Dockerfile`, `.dockerignore`) et publication d'image |

## Lancer le projet

### En local (PHP 8.2+)
```bash
php -S localhost:8000 -t public