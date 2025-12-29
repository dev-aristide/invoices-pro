# 1. Copier le fichier d'environnement
cp .env.example .env

# 2. Installer les dépendances
composer install --no-dev

# 3. Configurer la base de données
# Éditer le fichier .env avec vos informations de connexion

# 4. Importer le schéma SQL
mysql -u root -p < database/invoicepro_mvp.sql

# 5. Configurer les permissions
chmod -R 755 storage public/uploads
chmod 644 .env

# 6. Accéder à l'application
# Ouvrir http://votre-domaine/public
