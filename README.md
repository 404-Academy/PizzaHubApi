# 🍕 PizzaHub – API Symfony Starter (Projet pédagogique)

Bienvenue sur **PizzaHub**, une API pédagogique en Symfony pour apprendre à développer une API REST sécurisée avec JWT.

---

## Objectif

Vous partez d’un projet Symfony **déjà préparé** avec les entités, la base de données, et les données de test.

Vous devrez :
- Créer une API REST complète avec Symfony (GET, POST, PUT, DELETE)
- Restreindre certaines actions à des **rôles** (ex : `ROLE_ADMIN`)
- Mettre en place la **sécurité avec JWT**
- Créer les **contrôleurs REST**
- Gérer les **routes, statuts HTTP, et sérialisation**
- 
---

## Déjà prêt dans ce repo

| Élément | Détail                                       |
|--------|----------------------------------------------|
| Symfony | 7.3                                          |
| Entités | `User`, `Pizza`, `Order`                     |
| Migrations | Générées                                     |
| Fixtures | 5 pizzas + 4 utilisateur + 1 Admin           |
| Structure | `src/Controller/Api/`, `src/Dto/`, etc.      |
| CORS | Configuré pour autoriser toutes les origines |
| Security | Non configurée volontairement                |

---

## Ce que vous devez faire

| Tâche | Outils / compétences |
|------|----------------------|
| Sécuriser l’API avec JWT | `LexikJWTAuthenticationBundle` |
| Créer les contrôleurs | Symfony HTTP (Request, Response) |
| Sérialiser les réponses | `SerializerInterface` ou `JsonResponse` |
| Protéger les routes (`/api/orders`) |  |

---

## Installation (dev)

### 1. Cloner le projet

```bash
git clone git@github.com:CCI-2024/PizzaHubApi.git
cd PizzaHubApi
```


### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Préparer la base de données

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```

### 4. Lancer le serveur Symfony

```bash
symfony serve
```

---

## Comptes de test

| Email          | Mot de passe  | Role       |
|----------------|---------------|------------|
| user@mail.com  | password      | ROLE_USER  |
| admin@mail.com | adminpassword | ROLE_ADMIN |

> ⚠️ L’authentification JWT ne fonctionnera que **lorsque vous l’aurez installée et configurée** via le bundle [LexikJWTAuthenticationBundle](https://github.com/lexik/LexikJWTAuthenticationBundle).

---

## Ressource : Pizza

### Attributs

```json
{
  "id": 1,
  "name": "4 Fromages",
  "description": "Un classique des amateurs de fromage.",
  "price": 11.5,
  "isAvailable": true
}
```

---

## Routes CRUD à implémenter

| Route               | Méthode | Accès       | Description                        |
|--------------------|---------|-------------|------------------------------------|
| `/api/pizzas`      | GET     | Public      | Liste toutes les pizzas            |
| `/api/pizzas/{id}` | GET     | Public      | Détail d'une pizza                 |
| `/api/pizzas`      | POST    | Admin       | Crée une nouvelle pizza            |
| `/api/pizzas/{id}` | PUT     | Admin       | Met à jour une pizza               |
| `/api/pizzas/{id}` | DELETE  | Admin       | Supprime une pizza                 |

---

## Données disponibles

### Pizzas (disponibles via `/api/pizzas` – à implémenter)

- Margherita
- 4 Fromages
- Reine
- Calzone
- Végétarienne

### Exemple de JSON à envoyer pour créer une commande

```json
{
  "pizzas": [1, 2, 4]
}
```

---

## Routes à implémenter

| Route               | Méthode | Accès  | Description                            |
|--------------------|---------|--------|----------------------------------------|
| `/api/orders`      | POST    | Privé  | Crée une commande                      |
| `/api/orders/me`   | GET     | Privé  | Affiche les commandes de l’utilisateur |

---

## Suggestions

- Retourner des réponses cohérentes avec les bons **codes HTTP** (`201`, `400`, `401`, `403`, `404`, etc.)
- Créer un `OrderInput` et `OrderOutput` DTO pour structurer les données
- Utiliser `SerializerInterface` pour sérialiser proprement les entités
- Restreindre l’accès aux commandes via `security.yaml` et `is_granted('ROLE_USER')`

---

## Ressources utiles

- [Symfony Security](https://symfony.com/doc/current/security.html)
- [LexikJWTAuthenticationBundle](https://github.com/lexik/LexikJWTAuthenticationBundle)
- [Composant Serializer](https://symfony.com/doc/current/components/serializer.html)
- [JsonResponse](https://symfony.com/doc/current/components/http_foundation.html#jsonresponse)
- [Controller API Best Practices](https://symfony.com/doc/current/best_practices/controllers.html#rest)

---
