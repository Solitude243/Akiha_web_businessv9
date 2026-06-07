# Akiha Concept - Agence Web & Mobile

Bienvenue sur le site officiel d'**Akiha Concept**, une agence spécialisée dans le développement web, les applications mobiles et le design UX/UI.

## 🎯 À Propos

**Akiha Concept** a été fondée par **Epenge Chadrack**, étudiant en Polytechnique à l'Université de Kinshasa. Nous transformons les idées innovantes en solutions digitales exceptionnelles.

### Fondateur & Directeur Général
- **Nom** : Epenge Chadrack
- **Email** : [chadrackepenge@gmail.com](mailto:chadrackepenge@gmail.com)
- **Téléphone** : +243 972 247 776
- **Localisation** : Kinshasa, Tshangu, République Démocratique du Congo
- **Formation** : Polytechnique, Université de Kinshasa

### Réseaux Sociaux
- **Facebook** : [Akiha Concept](https://www.facebook.com/profile.php?id=61583498385003)
- **Twitter/X** : [@Solitude2433361](https://x.com/Solitude2433361)
- **WhatsApp** : [+243 972 247 776](https://wa.me/243972247776)

## ✨ Nos Services

### 1. Développement Web
Sites web modernes, responsives et hautement performants avec les technologies les plus récentes.

### 2. Applications Mobiles
Applications natives et cross-platform pour iOS et Android avec interfaces intuitives et performances optimales.

### 3. Design UX/UI
Conception d'interfaces modernes et ergonomiques pour une expérience utilisateur exceptionnelle.

### 4. Consulting Digitale
Stratégie digitale, audit de présence en ligne et accompagnement dans la transformation digitale.

## 🚀 Caractéristiques du Site

- **Design Premium** : Interface moderne et élégante avec animations fluides
- **Navigation Intuitive** : Menu responsive avec support mobile complet
- **Thème Clair/Sombre** : Sélecteur de thème pour une meilleure expérience utilisateur
- **Système de Commandes** : Gestion des commandes via PHP avec enregistrement en JSON
- **Formulaires de Contact** : Traitement des messages avec notifications email
- **Portfolio Riche** : Galerie de projets réalisés avec descriptions détaillées
- **Performance Optimisée** : Lazy loading, animations au scroll, optimisations CSS/JS
- **SEO Friendly** : Métadonnées, structure sémantique, sitemap

## 📁 Structure du Projet

```
akiha_website/
├── index.html                 # Page d'accueil
├── pages/
│   ├── about.html            # À propos de nous
│   ├── services.html         # Nos services
│   ├── portfolio.html        # Portfolio
│   ├── testimonials.html     # Témoignages
│   ├── blog.html             # Blog
│   └── contact.html          # Contact
├── css/
│   └── style.css             # Styles principaux (variables CSS, responsive)
├── js/
│   └── main.js               # JavaScript (navigation, animations, thème)
├── images/
│   ├── pro/                  # Images professionnelles
│   └── assets/               # Logo et assets
├── backend/
│   ├── config.php            # Configuration et classes
│   ├── add_order.php         # API pour les commandes
│   └── process_form.php      # API pour les formulaires
├── data/
│   ├── orders.json           # Stockage des commandes
│   ├── contacts.json         # Stockage des contacts
│   └── settings.json         # Paramètres du site
└── README.md                 # Ce fichier
```

## 🛠️ Installation

### Prérequis
- PHP 7.4 ou supérieur
- Serveur web (Apache, Nginx, etc.)
- Git

### Étapes d'installation

1. **Cloner le repository**
```bash
git clone https://github.com/akihaconcept/akiha-website.git
cd akiha-website
```

2. **Configurer les permissions**
```bash
chmod -R 755 .
chmod -R 777 data/
chmod -R 777 backend/
```

3. **Configurer le serveur web**
- Pointer le document root vers le dossier `akiha_website`
- S'assurer que PHP est activé

4. **Accéder au site**
```
http://localhost/akiha_website/
```

## 📝 Configuration

### Modifier les paramètres du site

Éditer le fichier `backend/config.php` :

```php
define('ADMIN_EMAIL', 'votre-email@exemple.com');
define('SITE_EMAIL', 'contact@akihaconcept.com');
define('SITE_NAME', 'Akiha Concept');
```

### Configurer les emails

Pour que les emails fonctionnent correctement :
1. S'assurer que PHP est configuré avec un serveur SMTP
2. Vérifier les paramètres mail dans `php.ini`

## 🔧 API Endpoints

### Ajouter une commande
**POST** `/backend/add_order.php`

```json
{
  "name": "Nom du client",
  "email": "email@exemple.com",
  "phone": "+243 972 247 776",
  "product": "Nom du produit",
  "message": "Message du client"
}
```

**Réponse** :
```json
{
  "success": true,
  "message": "Commande enregistrée avec succès",
  "data": {
    "order_id": "ORDER_xxxxx"
  }
}
```

### Traiter un formulaire de contact
**POST** `/backend/process_form.php`

```
name=Nom&email=email@exemple.com&phone=+243972247776&subject=Sujet&message=Message
```

**Réponse** :
```json
{
  "success": true,
  "message": "Votre message a été envoyé avec succès",
  "data": {
    "contact_id": "CONTACT_xxxxx"
  }
}
```

## 🎨 Personnalisation

### Modifier les couleurs

Éditer les variables CSS dans `css/style.css` :

```css
:root {
    --accent-primary: #007bff;
    --accent-secondary: #00d4ff;
    --bg-primary: #0a0a0a;
    /* ... autres variables ... */
}
```

### Ajouter des pages

1. Créer un fichier HTML dans le dossier `pages/`
2. Copier la structure du header/footer depuis une page existante
3. Ajouter le lien dans la navigation

## 📊 Gestion des données

### Accéder aux commandes

Les commandes sont stockées en JSON dans `data/orders.json` :

```php
<?php
require_once 'backend/config.php';

$orders = OrderManager::getAllOrders();
foreach ($orders as $order) {
    echo $order['id'] . ' - ' . $order['customer_name'];
}
?>
```

### Accéder aux contacts

```php
<?php
require_once 'backend/config.php';

$contacts = ContactManager::getAllContacts();
foreach ($contacts as $contact) {
    echo $contact['name'] . ' - ' . $contact['email'];
}
?>
```

## 🔒 Sécurité

- ✅ Validation des données d'entrée
- ✅ Sanitisation des données
- ✅ Protection contre les injections XSS
- ✅ Stockage sécurisé des données
- ✅ Gestion des erreurs appropriée

## 📱 Responsive Design

Le site est entièrement responsive et fonctionne parfaitement sur :
- 📱 Appareils mobiles (320px+)
- 📱 Tablettes (768px+)
- 💻 Ordinateurs de bureau (1024px+)
- 🖥️ Grands écrans (1440px+)

## 🌙 Thème Clair/Sombre

Le site inclut un sélecteur de thème qui :
- Sauvegarde la préférence de l'utilisateur dans le localStorage
- Applique des transitions fluides
- Respecte les préférences système

## ⚡ Performance

- Lazy loading des images
- Animations optimisées
- CSS minifié
- JavaScript modulaire
- Compression des assets

## 🚀 Déploiement

### Sur un serveur web

1. Uploader les fichiers via FTP/SFTP
2. Configurer les permissions des dossiers `data/` et `backend/`
3. Tester l'accès au site

### Sur GitHub Pages

Note : GitHub Pages ne supporte pas PHP. Pour déployer :
1. Utiliser un service d'hébergement compatible PHP
2. Ou convertir en site statique

## 📞 Support

Pour toute question ou assistance :
- **Email** : [chadrackepenge@gmail.com](mailto:chadrackepenge@gmail.com)
- **Téléphone** : +243 972 247 776
- **WhatsApp** : [+243 972 247 776](https://wa.me/243972247776)

## 📄 Licence

Ce projet est propriétaire d'Akiha Concept. Tous droits réservés © 2026.

## 🙏 Remerciements

Merci d'utiliser Akiha Concept pour vos besoins digitaux !

---

**Développé avec passion pour votre succès digital** ❤️

Akiha Concept - Transforming Ideas into Digital Reality
