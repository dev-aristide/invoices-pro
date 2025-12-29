# InvoicePro MVP

![InvoicePro Logo](https://img.shields.io/badge/InvoicePro-MVP-blue)
![PHP Version](https://img.shields.io/badge/PHP-%3E%3D7.4-8892BF)
![License](https://img.shields.io/badge/License-MIT-green)
![Version](https://img.shields.io/badge/Version-1.0.0-orange)

**Application web moderne de création et gestion de factures** pour particuliers, professionnels et administrations avec devise par défaut FCFA.

## 📋 Table des Matières

- [Fonctionnalités](#-fonctionnalités)
- [Prérequis](#-prérequis)
- [Installation](#-installation)
- [Configuration](#-configuration)
- [Structure du Projet](#-structure-du-projet)
- [Utilisation](#-utilisation)
- [Développement](#-développement)
- [API](#-api)
- [Sécurité](#-sécurité)
- [Licence](#-licence)

## ✨ Fonctionnalités

### 🎯 Fonctionnalités Principales
- ✅ **Authentification complète** (Inscription/Connexion)
- ✅ **Dashboard utilisateur** personnalisé
- ✅ **Gestion des clients** (CRUD complet)
- ✅ **Gestion des produits/services**
- ✅ **Création de factures** avec calculs automatiques
- ✅ **Génération de PDF** professionnels
- ✅ **Envoi par email** avec pièces jointes
- ✅ **Interface responsive** (Bootstrap 5)
- ✅ **Devise FCFA** par défaut

### 📊 Caractéristiques Techniques
- Architecture MVC modulaire
- Base de données MySQL optimisée
- Sécurité renforcée (CSRF, XSS, SQL Injection)
- Multilingue (Français/Anglais)
- Pagination et recherche avancée
- Logs d'activité détaillés

## ⚙️ Prérequis

### Serveur
- **PHP** >= 7.4.0
- **MySQL** >= 5.7.8 ou **MariaDB** >= 10.2.7
- **Apache** avec mod_rewrite ou **Nginx**
- **Composer** (pour les dépendances PHP)
- **Extensions PHP requises:**
  - PDO MySQL
  - MBString
  - GD Library
  - CURL
  - ZIP
  - JSON

### Navigateurs Supportés
- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## 🚀 Installation

### Méthode 1: Installation Automatique
```bash
# 1. Cloner le dépôt
git clone https://github.com/votre-username/invoicepro-mvp.git
cd invoicepro-mvp

# 2. Lancer l'installation automatique
php install.php
