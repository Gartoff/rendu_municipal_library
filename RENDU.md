# Sécurisation de l’application *« Bibliothèque »*

## Authentification 48h
  
![Authentification 48h](public/images/authentification48h.png)

---

## *Cookie* du mode affichage
 
![Cookie mode clair](public/images/light_mode.png)
![Cookie mode sombre](public/images/dark_mode.png)

---

## Protection CSRF

![Protection CSRF](public/images/token_csrf.png)
![Protection CSRF Code](public/images/csrf_activate.png)
---

## Vulnérabilités des dépendances

Commande utilisée: composer audit 

![Protection CSRF](public/images/dependencies.png)

---

## Difficultés rencontrées et solutions

J'ai eu beaucoup de problèmes à configurer symfony au tout début suite a des problèmes entre les versions de PHP que j'avais d'installer. En règle général je n'ai pas eu beaucoup de problème a part avec la protection CSP que je n'ai pas su faire.

---

## Bilan des acquis
Bilan personnel sur les compétences et notions acquises au cours de ce travail.  

Ce travail m’a permis de mieux comprendre la gestion des utilisateurs et des rôles dans Symfony. J’ai appris à sécuriser les routes, à mettre en place une hiérarchie de rôles et à protéger les formulaires avec un token CSRF.

J’ai aussi découvert comment limiter la durée de connexion avec la fonctionnalité “remember_me” et comment utiliser les cookies pour enregistrer un choix d’affichage.

Globalement, ce projet m’a aidé à renforcer mes compétences sur la sécurité et la configuration du framework Symfony.

---



