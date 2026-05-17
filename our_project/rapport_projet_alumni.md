# Rapport de Mini-Projet : Plateforme Réseau Alumni (UCA Connect)

## Introduction générale

Dans un monde universitaire et professionnel de plus en plus compétitif, la construction d'un réseau solide est devenue une nécessité primordiale pour les étudiants et les jeunes diplômés. Les réseaux d'alumni (anciens élèves) jouent un rôle crucial dans cette dynamique, en facilitant l'insertion professionnelle, le partage d'expérience et le mentorat. Au Maroc, bien que la conscience de l'importance de ces réseaux grandisse, de nombreuses institutions souffrent encore d'un manque de centralisation et d'outils dédiés pour maintenir le lien entre les différentes générations d'étudiants.

C'est dans ce contexte que s'inscrit notre projet de conception et de développement de la plateforme **UCA Connect** (également désignée sous le nom d'AlumniConnect). Il s'agit d'une application web centralisée visant à rapprocher les étudiants actuels de l'Université Cadi Ayyad (UCA) et ses anciens diplômés. L'objectif principal est de créer un écosystème d'entraide où les alumni peuvent partager leurs expériences (success stories), offrir du mentorat, et où les étudiants peuvent trouver de l'inspiration et des opportunités de carrière.

Ce rapport détaille de manière exhaustive l'ensemble du cycle de vie du projet, de l'analyse des besoins à l'implémentation technique, en passant par la conception de l'architecture et les choix technologiques adoptés.

---

## Chapitre 1 : Contexte général et problématique

### 1.1 Introduction
L'intégration professionnelle des jeunes diplômés est l'un des défis majeurs de l'enseignement supérieur contemporain. Les étudiants se retrouvent souvent désorientés face aux réalités du marché du travail. Paradoxalement, les anciens élèves, qui ont déjà franchi ces obstacles et acquis une expérience précieuse, sont souvent prêts à partager leur savoir, mais manquent d'un canal structuré pour le faire.

### 1.2 Présentation du projet
Le projet **UCA Connect** consiste en la réalisation d'une plateforme web interactive qui sert de pont entre les étudiants et les alumni. La plateforme offre un espace sécurisé où les utilisateurs peuvent s'inscrire selon leur rôle, interagir via des demandes de connexion, échanger des messages et consulter des parcours de réussite.

### 1.3 Problématique
Avant l'idéation de cette plateforme, les interactions entre étudiants et anciens élèves souffraient de plusieurs maux :
* **Manque de centralisation :** Les informations et les contacts sont éparpillés.
* **Communication dispersée :** Les échanges se font de manière informelle et non structurée via des groupes WhatsApp ou des pages Facebook, ce qui rend la recherche d'informations spécifiques difficile.
* **Difficulté d'orientation :** Les étudiants peinent à trouver des mentors pertinents dans leur domaine d'études ou l'industrie qu'ils visent.
* **Perte du lien institutionnel :** L'université perd le contact avec ses diplômés une fois qu'ils intègrent le marché du travail.

### 1.4 Solution proposée
Pour pallier ces problèmes, nous avons développé UCA Connect, un réseau social professionnel exclusif à l'institution. La plateforme centralise les profils, authentifie les utilisateurs (notamment via la vérification stricte de l'email académique `@uca.ac.ma` pour les étudiants) et propose des outils de mise en relation directe (système de requêtes et messagerie) et de partage (publications de "Success Stories").

### 1.5 Objectifs du projet
**Objectifs fonctionnels :**
* Fournir un système d'authentification robuste avec validation par e-mail.
* Permettre la création de profils détaillés pour les étudiants (filière, année) et les alumni (entreprise, poste, industrie).
* Implémenter un système de demandes de connexion et de messagerie privée.
* Offrir un tableau de bord administratif pour la modération des inscriptions et des publications.

**Objectifs stratégiques :**
* Favoriser l'insertion professionnelle des étudiants.
* Renforcer le sentiment d'appartenance à l'université.
* Valoriser les parcours professionnels des anciens élèves.

### 1.6 Méthodologie adoptée
Pour mener à bien ce projet, nous avons opté pour une approche de développement itérative inspirée des méthodes agiles. Le projet a été découpé en plusieurs sprints :
1. **Conception :** Maquettage des interfaces et modélisation de la base de données.
2. **Fondations (Backend/Auth) :** Mise en place de la base de données, du système d'inscription, de login et de vérification d'emails via PHPMailer.
3. **Développement des modules (Frontend/Backend) :** Création des tableaux de bord Admin et Alumni, et intégration des requêtes asynchrones (AJAX/Fetch).
4. **Tests et Modération :** Implémentation des mécanismes d'approbation et correction de bugs.

### 1.7 Conclusion
Ce premier chapitre a posé les fondements du projet en explicitant les raisons de sa création et la valeur ajoutée qu'il apporte à l'écosystème universitaire. Les chapitres suivants se concentreront sur la traduction de ces objectifs en spécifications techniques concrètes.

---

## Chapitre 2 : Analyse et spécification des besoins

### 2.1 Introduction
L'analyse des besoins est une phase charnière qui permet de définir clairement les attentes du système et d'encadrer le périmètre du projet.

### 2.2 Identification des acteurs
Le système interagit principalement avec trois types d'utilisateurs, chacun possédant des droits et des parcours spécifiques :
* **Étudiant :** Utilisateur s'inscrivant avec un email académique obligatoire. Il cherche à s'informer, à se connecter avec des alumni et à lire des retours d'expérience.
* **Alumni :** Ancien élève diplômé. Son compte nécessite une approbation manuelle par un administrateur après vérification de son e-mail. Il est là pour encadrer (mentorat), accepter des requêtes de connexion et publier ses succès.
* **Administrateur :** Garanti l'intégrité de la plateforme. Il modère les inscriptions des alumni et valide les "Success Stories" avant leur publication publique.

### 2.3 Besoins fonctionnels
Sur la base du code source implémenté, la plateforme répond aux besoins fonctionnels suivants :
* **Gestion de l'authentification et de la sécurité :**
  * Inscription distincte (Étudiant vs Alumni) avec validation des champs (RegEx, format d'image, limitation de taille à 2MB).
  * Vérification stricte de l'email (`@uca.ac.ma` pour les étudiants).
  * Hachage des mots de passe (`password_hash`).
  * Envoi d'e-mail de vérification via un token généré aléatoirement (`bin2hex(random_bytes(32))`).
  * Fonctionnalité de mot de passe oublié avec génération de lien de réinitialisation envoyé par e-mail.
* **Tableau de bord Administrateur :**
  * Visualisation de statistiques en temps réel (total utilisateurs, requêtes en attente, histoires en attente) via une API interne.
  * Interface d'approbation ou de rejet des nouveaux comptes Alumni.
  * Interface d'approbation ou de rejet des "Success Stories".
* **Tableau de bord Alumni :**
  * Aperçu des statistiques personnelles (Vues de ses histoires, requêtes en attente, messages non lus).
  * Gestion des demandes de connexion des étudiants (Accepter / Décliner).
  * Navigation vers la gestion du profil, de la messagerie et de la création d'histoires.
* **Tableau de bord Étudiant :**
  * *(Actuellement en cours de développement, base initialisée)*. Prévu pour explorer les profils alumni et envoyer des demandes de mentorat.
* **Gestion des connexions et messagerie :**
  * Enregistrement des statuts de connexion (`pending`, `accepted`).
  * Suivi des messages et de leur état de lecture (`is_read`).

### 2.4 Besoins non fonctionnels
* **Sécurité :** Prévention des injections SQL via l'utilisation rigoureuse de requêtes préparées (`mysqli_prepare`, `bind_param`). Filtrage des entrées utilisateurs (XSS) lors de l'affichage avec `htmlspecialchars()`.
* **Performance :** Utilisation de requêtes asynchrones (API Fetch en Javascript) dans le dashboard administrateur pour mettre à jour les statistiques sans recharger la page.
* **Responsive Design :** Utilisation du framework Tailwind CSS pour garantir une interface fluide et adaptée aux écrans de toutes tailles (ordinateur, tablette, mobile).
* **Ergonomie :** Design épuré, feedback visuel lors des interactions (hover, animations CSS), et affichage des messages d'erreur/succès via le système de sessions PHP.

### 2.5 Diagramme de cas d’utilisation
*(Insérer ici le diagramme des cas d'utilisation)*
* **Étudiant :** S'inscrire -> Vérifier son email -> Se connecter -> (Bientôt: Chercher un alumni -> Envoyer une requête).
* **Alumni :** S'inscrire -> Vérifier son email -> Attendre validation Admin -> Se connecter -> Gérer les requêtes -> Publier une histoire.
* **Admin :** Se connecter -> Visualiser les KPI -> Valider/Rejeter un Alumni -> Valider/Rejeter une histoire.

### 2.6 Scénarios d’utilisation
**Scénario 1 : Inscription d'un Étudiant**
1. L'étudiant navigue vers `register.php`.
2. Il remplit le formulaire avec son nom, prénom, email académique, mot de passe, CNE/Apogée, filière et photo de profil.
3. Le backend (`register-handler.php`) vérifie la validité des données (taille de l'image, extension, format de l'email).
4. Le compte est créé avec le statut `pending` et `verified = 0`.
5. Un email contenant un lien unique est envoyé.
6. L'étudiant clique sur le lien, son compte devient actif.

**Scénario 2 : Approbation d'un Alumni par l'Admin**
1. L'admin se connecte et accède à son tableau de bord.
2. Le système récupère via un appel Fetch asynchrone la liste des alumni en attente.
3. L'admin clique sur "Accept".
4. La base de données met à jour le statut de l'utilisateur.
5. Le dashboard se rafraîchit dynamiquement pour refléter le changement.

### 2.7 Conclusion
L'analyse minutieuse des besoins a permis de structurer la logique métier de l'application. La séparation claire des rôles et des autorisations garantit une plateforme organisée, sécurisée et évolutive.

---

## Chapitre 3 : Conception et choix technologiques

### 3.1 Introduction
La phase de conception permet de passer des exigences fonctionnelles à une architecture technique solide. Ce chapitre détaille l'architecture logicielle, la structure de la base de données et justifie les choix technologiques effectués.

### 3.2 Architecture générale
Le projet repose sur une architecture de type Client-Serveur, développée en PHP procédural avec une séparation logique s'approchant du modèle MVC (Modèle-Vue-Contrôleur) :
* **Couche Présentation (Vue) :** Les fichiers `.php` contenant le HTML et Tailwind CSS (ex: `login.php`, `admin/dashboard.php`).
* **Couche Logique (Contrôleur) :** Les fichiers "handlers" situés dans le dossier `auth` (ex: `login-handler.php`, `register-handler.php`) ou les scripts d'API (`admin/api/get-stats.php`) qui traitent les formulaires et la logique métier.
* **Couche Accès aux Données (Modèle) :** Centralisée via le fichier `auth/config.php` instanciant l'objet de connexion `mysqli`.

### 3.3 Base de données
La base de données relationnelle MySQL, nommée `alumni-network`, est au cœur du système. L'analyse du code source révèle la structure suivante :

1. **Table `users` :** Table principale gérant l'authentification universelle.
   * *Champs :* id, email, password, role (student/alumni/admin), first_name, last_name, profile_photo/profile_picture, status, verified, verification_token, created_at.
2. **Table `student_profiles` :** Table liée à `users` (relation 1-1).
   * *Champs :* user_id, student_id, major, current_year, bio, linkedin_url, github_url, other_url.
3. **Table `alumni_profiles` :** Table liée à `users` (relation 1-1).
   * *Champs :* user_id, graduation_year, major, current_company, current_position, industry, willing_to_mentor, bio, réseaux sociaux.
4. **Table `connections` :** Gère les demandes de mise en relation (relation n-n).
   * *Champs :* id, alumni_id, student_id, status (pending, accepted, declined), message, created_at.
5. **Table `messages` :** Stocke le chat interne.
   * *Champs :* id, sender_id, receiver_id, message_body, is_read, timestamp.
6. **Table `stories` :** Stocke les success stories partagées par les alumni.
   * *Champs :* id, alumni_id, title, content, views, status, created_at.

### 3.4 Diagrammes UML
*(Insérer ici le Diagramme de Classes reflétant les tables de la BDD et leurs relations)*
*(Insérer ici un Diagramme de Séquence pour le processus d'inscription et de vérification d'email)*

### 3.5 Choix technologiques
La pile technologique "Stack" a été choisie pour sa fiabilité, sa rapidité de développement et sa grande communauté :

* **Backend - PHP (8.x) :** Langage de script robuste, idéal pour le développement web dynamique. L'utilisation de requêtes préparées via l'extension `mysqli` garantit la sécurité de la base de données.
* **Base de données - MySQL :** Système de gestion de base de données relationnelle puissant, couplé à PHPMyAdmin pour l'administration visuelle.
* **Frontend - HTML5 & JavaScript (Vanilla) :** Utilisation de l'API moderne `Fetch` pour les requêtes asynchrones, offrant une expérience utilisateur fluide sans rechargement de page.
* **Styling - Tailwind CSS :** Framework CSS utilitaire injecté via CDN. Il a permis de créer un design "pixel-perfect", moderne et entièrement responsive (animations CSS customisées, typographie moderne issue de Google Fonts).
* **Mailing - PHPMailer :** Librairie standard installée via Composer pour gérer de manière fiable l'envoi d'emails transactionnels (SMTP, gestion des erreurs).
* **Environnement & Outils :**
  * **XAMPP :** Pour simuler le serveur local (Apache/MySQL).
  * **Composer :** Pour la gestion des dépendances PHP.
  * **Visual Studio Code :** Environnement de développement intégré.
  * **Lucide Icons & FontAwesome :** Pour l'intégration d'une iconographie moderne.

### 3.6 Conclusion
Les choix technologiques s'alignent parfaitement avec les besoins du projet : créer une application robuste, sécurisée, tout en offrant une interface utilisateur attrayante et moderne. La structure relationnelle de la base de données est pensée pour évoluer facilement (ajout de nouvelles entités comme des événements ou des offres d'emploi).

---

## Chapitre 4 : Réalisation et implémentation

### 4.1 Introduction
Ce chapitre met en lumière l'architecture des dossiers, les interfaces développées et les mécanismes techniques mis en œuvre pour faire fonctionner la plateforme.

### 4.2 Réalisation technique et structure du projet
Le projet est organisé de manière modulaire :
* `/admin/` : Contient le dashboard et les scripts API pour la gestion côté administrateur.
* `/alumni/` : Logique et interfaces dédiées aux anciens élèves.
* `/student/` : Espace dédié aux étudiants.
* `/auth/` : Cœur de la sécurité (config BDD, vérification d'email, hashage des mots de passe, requêtes d'insertion).
* `/includes/` : Composants réutilisables (header, footer, sidebar, scripts).
* `/uploads/` : Répertoire sécurisé stockant les photos de profil.

**Sécurité de bout en bout :**
Chaque page sensible débute par une vérification stricte de la session. Par exemple, dans le dashboard alumni :
```php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'alumni') {
    header("Location: ../login.php");
    exit;
}
```

### 4.3 Interfaces d’authentification
*(Insérer des captures d'écran des pages Landing, Login, et Register)*

* **Landing Page (`index.php`) :** Présente la proposition de valeur de UCA Connect avec des animations CSS avancées (boutons interactifs, icônes Lucide) et des appels à l'action clairs.
* **Page d'inscription (`register.php`) :** Un formulaire dynamique (probablement avec du JavaScript pour basculer entre les champs spécifiques Étudiant et Alumni). Il gère l'upload sécurisé des photos de profil.
* **Gestion des erreurs :** Les erreurs de validation (email existant, mot de passe trop court, extension de fichier non autorisée) sont stockées dans `$_SESSION['errors']` et affichées proprement à l'utilisateur.

### 4.4 Interface étudiant
Bien que l'architecture (routing et dossiers) soit en place, l'interface du tableau de bord étudiant est la composante qui fera l'objet du prochain grand sprint de développement. Elle permettra à terme de filtrer les alumni par industrie et d'envoyer les fameuses "Connection requests".

### 4.5 Interface alumni
*(Insérer une capture d'écran du Dashboard Alumni)*

L'interface Alumni (`alumni/dashboard.php`) est un modèle d'ergonomie et de restitution de données complexes :
* **Indicateurs de performance (KPIs) :** Affiche le nombre de requêtes en attente, de connexions actives, de messages non lus et les vues totales sur les histoires. Ces données sont agrégées via des requêtes SQL complexes (`LEFT JOIN`, `COUNT`, `COALESCE(SUM)`).
* **Gestion des requêtes (Pending Connections) :** Le dashboard affiche les dernières requêtes des étudiants. L'alumni peut, en un clic, accepter ou décliner la demande via des formulaires postant vers `connection-handler.php`.
* **Design :** Utilisation de cartes avec effets de survol, ombres portées douces, et typographie élégante ("Plus Jakarta Sans").

### 4.6 Interface administrateur
*(Insérer une capture d'écran du Dashboard Administrateur)*

Le tableau de bord administrateur (`admin/dashboard.php`) agit comme la tour de contrôle de la plateforme :
* **Mises à jour asynchrones :** Les statistiques (Nouveaux utilisateurs, Alumni en attente) et les tableaux de données sont chargés dynamiquement via Javascript (`fetch("api/get-stats.php")`).
* **Tableaux de modération :** Affichage des Alumni en attente d'approbation et des Stories en attente de publication.
* **Actions rapides :** L'administrateur peut valider un compte instantanément via l'interface, déclenchant potentiellement l'envoi d'un email de confirmation à l'alumni.

### 4.7 Difficultés rencontrées et solutions
* **Upload et sécurité des fichiers :** La gestion des photos de profil a nécessité des vérifications strictes (type MIME avec `mime_content_type`, taille maximale, renommage avec `uniqid()`) pour éviter les failles de sécurité (upload de scripts malveillants).
* **Logique des sessions et redirections :** Conserver les inputs de l'utilisateur (`$_SESSION['user_input']`) lors d'une erreur d'inscription pour éviter qu'il ne doive tout retaper a nécessité une gestion fine des variables de session.
* **Architecture relationnelle :** La séparation des informations communes (`users`) et des informations spécifiques (`student_profiles`, `alumni_profiles`) a imposé l'utilisation de transactions ou de suppression en cascade en cas d'échec partiel de l'inscription.
* **Envoi d'e-mails en local :** La configuration de PHPMailer avec un serveur SMTP (comme Gmail) a demandé un paramétrage précis des mots de passe d'application.

### 4.8 Conclusion
La phase de réalisation a prouvé la faisabilité technique du projet. Le couplage de PHP pour la robustesse backend et de Tailwind/Javascript pour la dynamique frontend offre un résultat de qualité professionnelle.

---

## Chapitre 5 : Conclusion générale et perspectives

### 5.1 Bilan du projet
Le développement de la plateforme **UCA Connect** a été une expérience technique et conceptuelle extrêmement enrichissante. Le projet a permis de couvrir l'intégralité du cycle de développement d'une application web : de la modélisation des données à la conception d'interfaces responsives, en passant par la gestion complexe de l'authentification et de la sécurité des données.

Les objectifs principaux ont été atteints : la plateforme dispose d'un système d'inscription différencié, sécurisé et modéré, et fournit aux alumni et aux administrateurs des outils puissants pour gérer leur réseau.

### 5.2 Limites actuelles
Comme tout projet informatique itératif, l'application présente encore certaines limites à ce stade :
* L'espace étudiant nécessite d'être enrichi avec les fonctionnalités de recherche avancée d'alumni.
* La messagerie instantanée, bien que modélisée dans la base de données, n'est pas encore totalement interfacée en temps réel (nécessité de WebSockets).

### 5.3 Perspectives d’amélioration
Pour faire évoluer UCA Connect et en faire un produit final exploitable par l'université, plusieurs pistes d'amélioration sont envisagées :
* **Intégration Temps Réel :** Implémentation de WebSockets (via Ratchet ou Socket.io couplé à Node.js) pour un système de messagerie et de notifications instantanées.
* **Algorithme de Matching Intelligent :** Suggestion automatique de mentors (Alumni) aux étudiants en fonction de leur filière et de leurs aspirations professionnelles.
* **Offres d'emploi et Stages :** Création d'un module permettant aux Alumni de publier des opportunités professionnelles exclusives aux étudiants de l'UCA.
* **Développement d'une API REST :** Refonte partielle du backend pour exposer une API complète, permettant à terme le développement d'une application mobile native (React Native ou Flutter).
* **Support Multilingue :** Internationalisation de la plateforme (Français, Anglais) pour s'adapter à la diversité des étudiants et des alumni travaillant à l'étranger.

### 5.4 Conclusion générale
En définitive, UCA Connect est bien plus qu'un simple projet académique. Il représente une solution technologique viable à un problème social et institutionnel réel. En centralisant les échanges et en valorisant le parcours des anciens élèves, la plateforme a le potentiel de dynamiser considérablement le réseau professionnel de l'Université Cadi Ayyad, préparant ainsi mieux ses étudiants aux défis du monde professionnel.

---

*Note au rédacteur : N'oubliez pas d'insérer les captures d'écran des interfaces (Login, Inscription, Dashboard Admin, Dashboard Alumni) et les diagrammes UML (Classes, Séquence, Cas d'utilisation) dans les sections annotées pour atteindre le volume de pages souhaité pour le rapport final.*
