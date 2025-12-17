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

---

# Partie 2 — Fonctionnalités avancées (Tâches 2-1 à 2-7)

## Tâche 2-1 — Chargement des types de vêtements en base de données

Dans cette tâche, une commande Symfony a été créée afin de charger automatiquement les différents types de vêtements dans la base de données.

### Création des données produits

Les informations des produits (types de vêtements) ont d’abord été définies manuellement dans le code sous forme de données structurées (nom, description, prix, stock, image, etc.).  
Ces données représentent les vêtements disponibles dans la boutique.

### Exécution de la commande

La commande suivante a été utilisée pour charger les vêtements en base de données :

```sh
php bin/console app:load-products
```

## Tâches 2-2 et 2-3 — Gestion du panier et des achats (invité et client connecté)

Les fonctionnalités demandées dans les Tâches 2 et 3 ont été implémentées ensemble, car elles reposent sur une même logique de gestion du panier, des produits et des achats.  
Toutes les exigences des deux tâches ont cependant été respectées.

---

-   Un **invité** (utilisateur non connecté) peut :

    -   Consulter la liste des vêtements
    -   Accéder au détail d’un produit
    -   Ajouter des produits à un panier temporaire
    -   Lancer un achat direct d’un produit sans passer par le panier

-   Un **client** connecté peut :
    -   Consulter la liste et le détail des produits
    -   Ajouter des produits à son panier personnel
    -   Acheter un produit directement sans passer par le panier

---

### Gestion du panier

Le panier permet :

-   L’ajout de produits
-   La modification des quantités (augmentation / diminution)
-   La suppression de produits
-   Le calcul automatique du sous-total et du total

Ces fonctionnalités sont accessibles :

-   Aux **invités** (panier temporaire)
-   Aux **clients** connectés (panier lié à leur session)

---

### Sécurité et redirection vers la connexion

Lorsqu’un utilisateur **non connecté** tente :

-   De procéder au paiement
-   D’acheter un produit (panier ou achat direct)

Il est automatiquement :

-   Redirigé vers la page de connexion
-   Puis redirigé vers l’action initiale après authentification

Un formulaire d’inscription est également disponible pour permettre la création d’un compte.

---

### Achat direct sans panier

Un bouton **« Acheter maintenant »** permet :

-   D’effectuer l’achat d’un produit sans l’ajouter au panier
-   Cette fonctionnalité est disponible pour :
    -   Les invités (avec redirection vers la connexion)
    -   Les clients connectés

## Tâche 2-4 — Intégration du paiement électronique via PayPal

### Objectif

Permettre à un client connecté d’effectuer un paiement électronique via **PayPal** pour :

-   Un ou plusieurs produits présents dans son panier

---

### Installation du SDK PayPal

Le SDK PayPal a été installé à l’aide de Composer avec la commande suivante :

```sh
composer require paypal/paypal-checkout-sdk
```

## Tâche 2-5 — Historique des commandes du client

Cette tâche consiste à permettre à un **client connecté** de consulter l’**historique de ses commandes**.

---

### Objectif

Permettre à un utilisateur authentifié de :

-   Visualiser la liste de toutes ses commandes passées
-   Consulter le détail d’une commande (produits, quantités, prix)
-   Accéder uniquement à **ses propres commandes**

---

### Mise en place du contrôleur des commandes

Un contrôleur dédié `OrderController` a été créé afin de gérer :

-   L’affichage de l’historique des commandes
-   L’affichage du détail d’une commande

Les routes sont protégées afin que seuls les utilisateurs connectés puissent y accéder.

---

### Affichage de l’historique des commandes

La page d’historique affiche :

-   La date de la commande
-   Le statut de la commande
-   Le montant total
-   Un bouton permettant d’accéder au détail de la commande

---

### Détail d’une commande

Lorsqu’un client clique sur une commande, il accède à une page de détail affichant :

-   Les produits achetés
-   Le prix unitaire
-   La quantité
-   Le sous-total par produit
-   Le total de la commande

---

### Sécurité et restrictions d’accès

Plusieurs règles de sécurité ont été mises en place :

-   Un utilisateur doit être connecté pour accéder à l’historique
-   Un client ne peut consulter **que ses propres commandes**

## Tâche 2-6 — Impression d’une commande en fichier PDF

Cette tâche consiste à permettre à un **client connecté** d’**imprimer une commande sous forme de fichier PDF**.  
Cette fonctionnalité est utile pour conserver une facture ou un reçu après un achat.

---

### Objectif

Permettre à un utilisateur authentifié de :

-   Générer un fichier PDF à partir d’une commande
-   Télécharger ou afficher le PDF dans le navigateur

---

### Installation de la librairie dompdf

La génération de PDF a été réalisée à l’aide de la librairie **dompdf**
La librairie a été installée via Composer avec la commande suivante :

```sh
composer require dompdf/dompdf
```

## Tâche 2-7 — Rédaction du fichier README.md

La dernière tâche du projet consiste à rédiger un fichier **README.md** détaillant l’ensemble des démarches effectuées pour la réalisation du projet final.

---

### Objectif

L’objectif de cette tâche est de :

-   Documenter toutes les étapes du développement du projet
-   Expliquer clairement chaque fonctionnalité implémentée
-   Présenter les technologies utilisées
-   Fournir les commandes nécessaires à l’installation et à l’exécution du projet
-   Faciliter la compréhension du projet pour toute personne externe (enseignant, correcteur, développeur)

---

### Contenu du README

Le fichier README.md contient :

-   Une présentation générale du projet e-commerce
-   La liste des technologies utilisées
-   Un guide d’installation complet
-   Un guide d’utilisation (lancement du serveur)
-   Une description détaillée de chaque tâche du projet, notamment :
    -   Chargement initial des produits en base de données
    -   Gestion du panier pour les invités et les utilisateurs connectés
    -   Authentification et inscription des utilisateurs
    -   Paiement électronique via PayPal
    -   Historique des commandes
    -   Impression des commandes en PDF
    -   Internationalisation (français / anglais)
    -   Sécurité et contrôle d’accès
    -   Utilisation de Bootstrap pour le design

Chaque tâche est expliquée de manière structurée, en suivant l’ordre demandé dans l’énoncé du projet.
