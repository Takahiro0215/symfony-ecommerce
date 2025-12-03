# Projet E-Commerce – Symfony

Ce projet est une application web d’e-commerce développée avec le framework **Symfony**.
Ce document décrit, tâche par tâche, toutes les démarches effectuées pour la réalisation du projet (**Tâches 1 à 10**).

---

## Technologies utilisées

-   PHP
-   Symfony
-   Twig
-   MySQL / MariaDB
-   Bootstrap
-   Git / GitLab

---

# Guide d'installation

Exécutez les sommandes suivantes :

```sh
composer install
symfony console doctrine:database:create
symfony console make:migration
symfony console doctrine:migrations:migrate
```

# Guite d'utilisation

Lancer le serveur Symfony ainsi :

```sh
symfony server:start --port=8005
```

---

## Tâche 1 — Création du projet et gestion des branches Git

Le projet Symfony a été créé sous le nom **e-commerce**.

Afin de pouvoir travailler proprement sur chaque tâche, une organisation par branches a été mise en place sur GitLab :

-   La branche **main** est utilisée comme branche principale.
-   Une branche spécifique a été créée pour chaque tâche, par exemple :
    -   `feature/add-task1`

Cette méthode permet :

-   De séparer clairement le travail par fonctionnalité
-   D’éviter les conflits
-   De faciliter les validations via _Merge Request_

## Tâche 2 — Création de la base de données et configuration de l’environnement

Une base de données nommée **db_e_commerce** a été créée afin de stocker toutes les données du projet.

Pour permettre la connexion entre l’application Symfony et la base de données, le fichier **`.env.dev`** a été modifié afin d’y configurer :

-   Le nom de la base de données
-   Le port et l’hôte du serveur de base de données

Cette configuration permet à l’application d’utiliser correctement la base de données en environnement de développement.

## Tâche 3 — Création des entités (tables de la base de données)

Dans cette tâche, les entités correspondant aux tables principales de la base de données ont été créées à l’aide de Doctrine.

Les tables suivantes ont été mises en place :

-   **cart** : représente le panier d’un utilisateur
-   **cartItem** : contient les articles présents dans le panier
-   **order** : représente une commande passée par un utilisateur
-   **orderItem** : contient les produits d’une commande
-   **product** : représente les vêtements/produits mis en vente
-   **user** : représente les utilisateurs du site

Ces entités permettent de structurer correctement les données et de gérer les relations entre les utilisateurs, les produits, les paniers et les commandes.

## Tâche 4 — Création des formulaires, contrôleurs et vues

Les éléments demandés dans la **Tâche 9 (création des contrôleurs et des vues liés aux formulaires)** ont également été réalisés à cette étape du projet.

Les sections suivantes ont été mises en place :

-   **home** : page d’accueil du site
-   **login** : formulaire de connexion utilisateur
-   **logout** : déconnexion de l’utilisateur
-   **main** : page principale après la connexion
-   **product** : formulaire d’ajout de produits
-   **profile** : formulaire de modification du profil utilisateur
-   **userRegister** : formulaire d’inscription des utilisateurs

Chaque section dispose de son propre contrôleur, formulaire et vue afin d’assurer une séparation claire des responsabilités et un bon fonctionnement de l’application.

## Tâche 5 — Création des comptes administrateurs

Dans cette tâche, deux comptes administrateurs ont été créés afin de permettre la gestion du site et des fonctionnalités d’administration.

## Tâche 6 — Mise en place des pages d’erreur avec un Event Listener

Un écouteur d’événements (Event Listener) a été utilisé afin de gérer et personnaliser les pages d’erreur de l’application.  
Les pages d’erreur suivantes ont été créées et configurées :

-   400 — Mauvaise requête
-   401 — Non autorisé
-   404 — Page non trouvée
-   307 — Redirection temporaire
-   500 — Erreur interne du serveur

## Tâche 7 — Mise en place de l’internationalisation (i18n)

L’internationalisation de l’application a été mise en place afin de permettre l’affichage du site en **français** et en **anglais**.

Pour cela, le système de traduction de Symfony a été utilisé avec les fichiers de traduction.  
Une fonctionnalité de **changement de langue** a été ajoutée, permettant à l’utilisateur de basculer dynamiquement entre le français et l’anglais sur l’ensemble du site.

## Tâche 8 — Installation de Bootstrap dans la page de base

Dans cette tâche, le framework **Bootstrap** a été intégré dans la page web de base `base.html.twig`.

Les liens CDN de Bootstrap ont été ajoutés afin de permettre l’utilisation des composants et du système de mise en page réactif dans l’ensemble de l’application.

## Tâche 9 — Ajout des formulaires dans les contrôleurs et affichage dans les vues

Le travail demandé dans cette tâche a été **entièrement réalisé lors de la Tâche 4**.  
Les contrôleurs, formulaires et vues nécessaires avaient déjà été créés et rendus fonctionnels à ce moment-là.

Aucune modification supplémentaire n’a donc été nécessaire pour cette étape.

## Tâche 10 — Rédaction du fichier README.md

Un fichier **README.md** a été rédigé afin d’expliquer **toutes les démarches effectuées dans le projet**, depuis la création du projet jusqu’à sa finalisation.

Ce document présente de façon claire et structurée :

-   Les différentes étapes du développement,
-   Les configurations réalisées,
-   Les fonctionnalités mises en place,
-   Les technologies utilisées.

Ce fichier permet ainsi de comprendre facilement l’ensemble du travail réalisé tout au long du projet.
