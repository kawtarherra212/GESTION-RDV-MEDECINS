# GESTION-RDV-MEDECINS

Application web de gestion des rendez-vous médicaux développée avec Laravel.

## Fonctionnalités

- **Espace Patient**
  - Recherche de médecins par spécialité
  - Prise de rendez-vous en ligne
  - Consultation de l'historique des rendez-vous
  - Annulation de rendez-vous
  - Réception automatique d'un email de confirmation lorsque le rendez-vous est confirmé par le médecin

- **Espace Médecin**
  - Gestion des disponibilités (créneaux horaires)
  - Confirmation ou refus des rendez-vous
  - Suivi des consultations

- **Espace Administrateur**
  - Gestion des spécialités médicales
  - Supervision des médecins et patients
  - Consultation de tous les rendez-vous

## Technologies utilisées

- **Backend** : Laravel 10 (PHP 8.x) avec architecture MVC et Eloquent ORM
- **Frontend** : Blade, TailwindCSS, JavaScript
- **Base de données** : MySQL
- **Authentification** : Laravel Breeze
- **Notifications email** : SMTP (Gmail) avec Mailable

## Installation

1. Cloner le dépôt :
```bash
git clone https://github.com/kawtarherra212/GESTION-RDV-MEDECINS.git
