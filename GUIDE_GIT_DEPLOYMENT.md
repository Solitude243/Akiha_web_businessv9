# Guide Complet - Akiha Concept v3 | Déploiement & Git

## 📋 Table des Matières
1. [Récupération du Projet](#récupération-du-projet)
2. [Structure du Projet](#structure-du-projet)
3. [Déploiement Local](#déploiement-local)
4. [Déploiement en Production](#déploiement-en-production)
5. [Gestion des Commandes](#gestion-des-commandes)
6. [Maintenance & Mises à Jour](#maintenance--mises-à-jour)

---

## 🚀 Récupération du Projet

### Option 1 : Cloner depuis Git (Recommandé)

```bash
# Cloner le repository
git clone https://github.com/votre-username/akiha-concept.git
cd akiha-concept

# Installer les dépendances (si applicable)
npm install
# ou
pip install -r requirements.txt
```

### Option 2 : Télécharger le ZIP

1. Téléchargez `akv3_final.zip`
2. Décompressez le fichier
3. Ouvrez le dossier `v3_work`

---

## 📁 Structure du Projet

```
akiha-concept/
├── index.html                 # Page d'accueil
├── css/
│   └── style.css             # Feuille de styles principale
├── js/
│   └── main.js               # JavaScript principal
├── images/
│   ├── gallery/              # 23+ images professionnelles
│   ├── pro/                  # Images de projets
│   └── portfolio/            # Images du portfolio
├── assets/
│   └── logo-main.png         # Logo
├── pages/
│   ├── about.html            # À Propos (sans section équipe)
│   ├── services.html         # Services (sans tarification)
│   ├── portfolio.html        # Portfolio avec liens fonctionnels
│   ├── project-*.html        # 12 pages détail de projets
│   ├── gallery.html          # Galerie interactive (23+ images)
│   ├── blog.html             # Blog
│   ├── contact.html          # Contact
│   └── testimonials.html     # Témoignages
├── backend/
│   └── admin_orders.php      # Page d'administration des commandes
├── data/
│   ├── orders.json           # Stockage des commandes
│   └── contacts.json         # Stockage des contacts
└── GUIDE_GIT_DEPLOYMENT.md   # Ce fichier
```

---

## 💻 Déploiement Local

### Avec un serveur Python

```bash
# Python 3.x
python -m http.server 8000

# Accédez à http://localhost:8000
```

### Avec Node.js (Express)

```bash
# Installer Express
npm install express

# Créer un serveur simple
node server.js
```

### Avec PHP

```bash
# PHP 7.4+
php -S localhost:8000

# Accédez à http://localhost:8000
```

---

## 🌐 Déploiement en Production

### Option 1 : Vercel (Recommandé pour les sites statiques)

```bash
# Installer Vercel CLI
npm i -g vercel

# Déployer
vercel

# Suivre les instructions
```

### Option 2 : Netlify

```bash
# Installer Netlify CLI
npm install -g netlify-cli

# Déployer
netlify deploy --prod --dir=.
```

### Option 3 : GitHub Pages

```bash
# Initialiser Git
git init
git add .
git commit -m "Initial commit - Akiha Concept v3"

# Créer un repository sur GitHub
# Puis pousser le code
git remote add origin https://github.com/votre-username/akiha-concept.git
git branch -M main
git push -u origin main

# Activer GitHub Pages dans les paramètres du repository
```

### Option 4 : Hébergement Traditionnel (Hostinger, OVH, etc.)

```bash
# Via FTP/SFTP
# 1. Téléchargez tous les fichiers du dossier v3_work
# 2. Uploadez-les sur votre serveur
# 3. Assurez-vous que le serveur supporte PHP pour admin_orders.php

# Ou via SSH
scp -r v3_work/* utilisateur@votre-serveur.com:/var/www/html/
```

---

## 📊 Gestion des Commandes

### Accéder à l'Administration

1. **URL d'accès** : `https://votre-site.com/backend/admin_orders.php`
2. **Authentification** : À configurer selon votre besoin

### Fonctionnalités

- **Voir toutes les commandes** : Tableau complet avec filtrage
- **Exporter en CSV** : Télécharger les données pour Excel/Google Sheets
- **Supprimer une commande** : Nettoyer les données
- **Statistiques** : Total commandes, contacts, dernière commande

### Fichiers de Stockage

```
data/
├── orders.json      # Format: [{"id": "...", "date": "...", "name": "...", ...}]
└── contacts.json    # Format: [{"id": "...", "email": "...", "message": "...", ...}]
```

### Sauvegarder les Données

```bash
# Créer une sauvegarde
cp -r data/ data_backup_$(date +%Y-%m-%d)/

# Ou via Git
git add data/
git commit -m "Backup des commandes - $(date +%Y-%m-%d)"
git push
```

---

## 🔧 Maintenance & Mises à Jour

### Ajouter une Nouvelle Page de Projet

1. Créez un fichier `pages/project-nom.html`
2. Copiez le template d'une page existante
3. Modifiez le contenu
4. Mettez à jour le lien dans `portfolio.html`

### Ajouter des Images à la Galerie

1. Placez les images dans `images/gallery/`
2. Mettez à jour le tableau `galleryImages` dans `pages/gallery.html`
3. Testez l'affichage

### Modifier le Thème

1. Éditez les variables CSS dans `css/style.css`
2. Recherchez les sections `--accent-primary`, `--bg-primary`, etc.
3. Testez sur tous les appareils

### Mettre à Jour les Réseaux Sociaux

Recherchez et remplacez dans tous les fichiers :
- Facebook : `https://www.facebook.com/profile.php?id=61583498385003`
- Twitter/X : `https://x.com/Solitude2433361`
- WhatsApp : `https://wa.me/243972247776`

---

## 🔒 Sécurité

### Points Importants

1. **Ne pas commiter les données sensibles** : Utilisez `.gitignore`
2. **Protéger admin_orders.php** : Ajouter une authentification
3. **Valider les formulaires** : Côté client ET serveur
4. **HTTPS obligatoire** : En production
5. **Sauvegardes régulières** : Quotidiennes ou hebdomadaires

### Fichier .gitignore

```
# Données sensibles
data/orders.json
data/contacts.json

# Fichiers système
.DS_Store
Thumbs.db

# Fichiers temporaires
*.tmp
*.log

# Node modules
node_modules/
```

---

## 📱 Responsive Design

Le site est entièrement responsive et optimisé pour :
- **Desktop** : 1920px et plus
- **Tablette** : 768px à 1024px
- **Mobile** : 320px à 767px

Testez avec :
- Chrome DevTools (F12)
- Firefox Developer Tools
- Safari Developer Tools

---

## 🎯 Checklist de Déploiement

- [ ] Tous les liens fonctionnent
- [ ] Les images s'affichent correctement
- [ ] Le menu burger fonctionne sur mobile
- [ ] Les formulaires envoient les données
- [ ] La page admin est accessible
- [ ] Les réseaux sociaux sont à jour
- [ ] Le site est en HTTPS
- [ ] La performance est optimale (< 3s de chargement)
- [ ] Les tests d'accessibilité sont passés
- [ ] Les sauvegardes sont configurées

---

## 📞 Support & Assistance

### Problèmes Courants

**Le menu burger ne fonctionne pas**
- Vérifiez que `js/main.js` est chargé
- Vérifiez l'ID `#burger` dans le HTML

**Les images ne s'affichent pas**
- Vérifiez les chemins relatifs
- Assurez-vous que les fichiers existent
- Vérifiez les permissions de fichier

**Les formulaires ne fonctionnent pas**
- Vérifiez que le serveur supporte PHP
- Vérifiez que le dossier `data/` est accessible en écriture
- Vérifiez les logs du serveur

**Le site est lent**
- Compressez les images
- Minifiez CSS et JavaScript
- Activez la mise en cache
- Utilisez un CDN

---

## 📚 Ressources Utiles

- [Documentation HTML5](https://developer.mozilla.org/en-US/docs/Web/HTML)
- [CSS Moderne](https://developer.mozilla.org/en-US/docs/Web/CSS)
- [JavaScript ES6+](https://developer.mozilla.org/en-US/docs/Web/JavaScript)
- [Git Documentation](https://git-scm.com/doc)
- [Vercel Docs](https://vercel.com/docs)
- [Netlify Docs](https://docs.netlify.com/)

---

## 🎉 Conclusion

Votre site Akiha Concept v3 est maintenant prêt pour le déploiement !

**Nouvelles fonctionnalités v3 :**
✅ Menu burger fonctionnel partout
✅ Galerie interactive (23+ images)
✅ 12 pages détail de projets
✅ Page d'administration des commandes
✅ Icônes sociales dans Contact
✅ Noms adaptés (congolais)
✅ Suppression des prix et équipe
✅ Design ultra-fluide et responsive

---

**Dernière mise à jour** : 7 juin 2026
**Version** : 3.0
**Auteur** : Akiha Concept
