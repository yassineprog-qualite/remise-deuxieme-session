# Calcul de remise de 10 %

**Auteur : AIT HAMMOU Yassine** — Qualité de code (UE13), UPJV, deuxième session.

Petit site PHP : un formulaire avec un champ numérique et un bouton « Calcul » affiche
la remise de 10 % du nombre saisi. Le projet suit des règles d'intégration continue :
une branche par cas d'utilisation, une pull request, des tests unitaires lancés par une
GitHub Action.

## Arborescence

| Répertoire | Contenu |
|---|---|
| `public/` | Pages du site (formulaire et résultat) |
| `src/` | Classes PHP (`Remise`) |
| `test/` | Tests unitaires PHPUnit |

## Branches

| Branche | Rôle |
|---|---|
| `master` | Arborescence du projet et ce README |
| `uc-formulaire` | Formulaire + script PHP qui calcule les 10 % |
| `uc-calcul` | Classe `Remise` utilisée par le script (PR vers `uc-formulaire`) |

## Lancer le site

```bash
php -S localhost:8000 -t public
```

Puis ouvrir http://localhost:8000.

## Lancer les tests

```bash
composer install
vendor/bin/phpunit
```
