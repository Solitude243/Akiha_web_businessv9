# Guide de Déploiement - Akiha Concept

## 📦 Préparation pour GitHub

### 1. Initialiser Git (si pas déjà fait)
```bash
cd /home/ubuntu/akiha_website
git init
git add .
git commit -m "Initial commit: Akiha Concept website"
```

### 2. Créer un repository sur GitHub
- Aller sur https://github.com/new
- Créer un repository nommé `akiha-website`
- Ne pas initialiser avec README (on en a déjà un)

### 3. Ajouter le remote et pousser
```bash
git remote add origin https://github.com/yourusername/akiha-website.git
git branch -M main
git push -u origin main
```

## 🚀 Déploiement en Production

### Option 1 : Hébergement Partagé (Recommandé pour PHP)

#### Prérequis
- Accès FTP/SFTP
- Support PHP 7.4+
- Espace disque minimum : 100 MB

#### Étapes
1. **Télécharger les fichiers via FTP**
```bash
# Utiliser FileZilla ou WinSCP
# Uploader tous les fichiers vers le dossier public_html
```

2. **Configurer les permissions**
```bash
chmod 755 .
chmod 777 data/
chmod 777 backend/
```

3. **Tester le site**
- Accéder à votre domaine
- Vérifier que toutes les pages se chargent
- Tester les formulaires

### Option 2 : VPS/Serveur Dédié

#### Installation avec Apache
```bash
# Cloner le repository
git clone https://github.com/yourusername/akiha-website.git /var/www/akiha

# Configurer les permissions
sudo chown -R www-data:www-data /var/www/akiha
sudo chmod -R 755 /var/www/akiha
sudo chmod -R 777 /var/www/akiha/data

# Créer un VirtualHost
sudo nano /etc/apache2/sites-available/akiha.conf
```

**Contenu du VirtualHost :**
```apache
<VirtualHost *:80>
    ServerName akihaconcept.com
    ServerAlias www.akihaconcept.com
    DocumentRoot /var/www/akiha

    <Directory /var/www/akiha>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/akiha-error.log
    CustomLog ${APACHE_LOG_DIR}/akiha-access.log combined
</VirtualHost>
```

```bash
# Activer le site
sudo a2ensite akiha.conf
sudo systemctl reload apache2
```

#### Installation avec Nginx
```bash
# Créer le fichier de configuration
sudo nano /etc/nginx/sites-available/akiha
```

**Contenu :**
```nginx
server {
    listen 80;
    server_name akihaconcept.com www.akihaconcept.com;
    root /var/www/akiha;
    index index.html index.php;

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
    }

    location ~ /\.ht {
        deny all;
    }
}
```

```bash
# Activer le site
sudo ln -s /etc/nginx/sites-available/akiha /etc/nginx/sites-enabled/
sudo systemctl reload nginx
```

### Option 3 : Docker (Pour déploiement moderne)

**Dockerfile :**
```dockerfile
FROM php:7.4-apache

RUN docker-php-ext-install mysqli pdo pdo_mysql

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 777 /var/www/html/data

EXPOSE 80
```

**docker-compose.yml :**
```yaml
version: '3'
services:
  web:
    build: .
    ports:
      - "80:80"
    volumes:
      - ./data:/var/www/html/data
```

```bash
docker-compose up -d
```

## 🔐 Configuration de Sécurité

### 1. HTTPS/SSL
```bash
# Avec Let's Encrypt (Certbot)
sudo certbot certonly --apache -d akihaconcept.com

# Ou avec Nginx
sudo certbot certonly --nginx -d akihaconcept.com
```

### 2. Fichier .htaccess (Apache)
```apache
# Redirection HTTP vers HTTPS
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Désactiver l'accès aux fichiers sensibles
<FilesMatch "\.json$">
    Deny from all
</FilesMatch>

<FilesMatch "config\.php">
    Deny from all
</FilesMatch>
```

### 3. Configuration PHP
```php
// Dans backend/config.php
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);
```

## 📊 Monitoring et Maintenance

### Logs
```bash
# Apache
tail -f /var/log/apache2/akiha-error.log
tail -f /var/log/apache2/akiha-access.log

# Nginx
tail -f /var/log/nginx/error.log
tail -f /var/log/nginx/access.log
```

### Sauvegardes
```bash
# Sauvegarder les données
tar -czf akiha-backup-$(date +%Y%m%d).tar.gz /var/www/akiha/data

# Sauvegarder le site complet
tar -czf akiha-full-backup-$(date +%Y%m%d).tar.gz /var/www/akiha
```

### Mise à jour
```bash
# Récupérer les dernières modifications
cd /var/www/akiha
git pull origin main
```

## 🆘 Dépannage

### Problème : Les formulaires ne fonctionnent pas
- Vérifier les permissions du dossier `data/`
- S'assurer que PHP peut écrire dans `data/`
- Vérifier la configuration mail de PHP

### Problème : Les images ne s'affichent pas
- Vérifier le chemin des images
- S'assurer que les fichiers image existent
- Vérifier les permissions de lecture

### Problème : Erreur 500
- Vérifier les logs d'erreur Apache/Nginx
- Vérifier la version de PHP
- S'assurer que les extensions PHP requises sont activées

## 📞 Support

Pour toute question :
- Email : chadrackepenge@gmail.com
- Téléphone : +243 972 247 776
- WhatsApp : https://wa.me/243972247776

---

**Dernière mise à jour** : 2026-06-06
