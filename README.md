# BiblioConnect — TP Symfony

Plateforme de gestion de bibliothèque développée avec Symfony 7.

## Installation
```bash
composer install
php bin/console doctrine:fixtures:load
symfony server:start
```

## Comptes de test

| Rôle | Email | Mot de passe |
|---|---|---|
| Admin | admin@biblio.com | Admin1234 |
| Bibliothécaire | librarian@biblio.com | Biblio1234 |
| Usager | user@biblio.com | User1234 |

## Tests
```bash
php .\vendor\bin\phpunit
```