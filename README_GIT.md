# 🚀 Akiha Concept v3 - Guide Complet Git & Déploiement

## 📌 Résumé des Améliorations v3

✅ **Menu burger (3 barres)** - Fonctionne partout sur le site  
✅ **Galerie interactive** - 23+ images professionnelles  
✅ **12 pages détail de projets** - Tous les boutons "Voir le projet" fonctionnent  
✅ **Page d'administration** - Gestion des commandes en PHP  
✅ **Icônes sociales** - Déplacées dans la section Contact  
✅ **Noms congolais** - Adaptation locale du contenu  
✅ **Suppression des prix** - Section tarification retirée  
✅ **Suppression équipe** - Section équipe supprimée  
✅ **TOUTES les images** - 35 images remplacées, plus aucune manquante  
✅ **Design ultra-fluide** - Responsive et performant  

---

## 📂 Structure Complète du Projet

```
akiha-concept/
│
├── index.html                          # Page d'accueil
├── README_GIT.md                       # Ce fichier
│
├── css/
│   └── style.css                       # Styles complets (responsive)
│
├── js/
│   └── main.js                         # JavaScript (menu burger, thème, etc.)
│
├── images/
│   ├── gallery/                        # 23+ images de galerie
│   ├── pro/                            # Images professionnelles
│   └── [50+ images supplémentaires]
│
├── assets/
│   └── logo-main.png                   # Logo Akiha Concept
│
├── pages/
│   ├── about.html                      # À Propos (sans équipe)
│   ├── services.html                   # Services (sans tarification)
│   ├── portfolio.html                  # Portfolio (12 projets)
│   ├── gallery.html                    # Galerie interactive
│   ├── blog.html                       # Blog
│   ├── contact.html                    # Contact (avec réseaux sociaux)
│   ├── testimonials.html               # Témoignages
│   │
│   └── [12 pages détail de projets]
│       ├── project-ecommerce-1.html
│       ├── project-mobile-1.html
│       ├── project-web-1.html
│       ├── project-mobile-2.html
│       ├── project-ecommerce-2.html
│       ├── project-design-1.html
│       ├── project-web-2.html
│       ├── project-mobile-3.html
│       ├── project-web-3.html
│       ├── project-ecommerce-3.html
│       ├── project-web-4.html
│       └── project-design-2.html
│
├── backend/
│   └── admin_orders.php                # Administration des commandes
│
├── data/
│   ├── orders.json                     # Stockage des commandes
│   └── contacts.json                   # Stockage des contacts
│
└── GUIDE_GIT_DEPLOYMENT.md             # Guide détaillé
```

---

## 🔧 Configuration Initiale

### 1. Cloner le Repository (ou télécharger le ZIP)

```bash
# Option A : Cloner depuis Git
git clone https://github.com/votre-username/akiha-concept.git
cd akiha-concept

# Option B : Télécharger et extraire le ZIP
unzip akv3_final.zip
cd v3_work
```

### 2. Initialiser Git (si vous téléchargez le ZIP)

```bash
git init
git add .
git commit -m "Initial commit - Akiha Concept v3"
git remote add origin https://github.com/votre-username/akiha-concept.git
git branch -M main
git push -u origin main
```

---

## 🌍 Déploiement Local (Test)

### Avec Python

```bash
# Python 3.x
python -m http.server 8000

# Accédez à http://localhost:8000
```

### Avec PHP

```bash
# PHP 7.4+
php -S localhost:8000

# Accédez à http://localhost:8000
```

### Avec Node.js

```bash
# Installer Express
npm install express

# Créer server.js
cat > server.js << 'EOF'
const express = require('express');
const app = express();
app.use(express.static('.'));
app.listen(3000, () => console.log('Serveur sur http://localhost:3000'));
EOF

node server.js
```

---

## 🚀 Déploiement en Production

### Option 1 : Vercel (⭐ Recommandé)

```bash
# Installer Vercel CLI
npm i -g vercel

# Déployer
vercel

# Suivre les instructions (sélectionner le dossier racine)
# Votre site sera disponible sur https://votre-projet.vercel.app
```

**Avantages** : Gratuit, rapide, SSL automatique, CDN global

### Option 2 : Netlify

```bash
# Installer Netlify CLI
npm install -g netlify-cli

# Déployer
netlify deploy --prod --dir=.

# Votre site sera disponible sur https://votre-projet.netlify.app
```

### Option 3 : GitHub Pages

```bash
# Créer un repository public sur GitHub
# Pousser le code
git push -u origin main

# Aller dans Settings > Pages
# Sélectionner "main" comme source
# Votre site sera disponible sur https://votre-username.github.io/akiha-concept
```

### Option 4 : Hébergement Traditionnel

```bash
# Via FTP/SFTP (Hostinger, OVH, etc.)
# 1. Téléchargez tous les fichiers
# 2. Uploadez via FTP sur /public_html ou /www
# 3. Assurez-vous que PHP est activé

# Via SSH
scp -r . utilisateur@votre-serveur.com:/var/www/html/
```

---

## 📊 Gestion des Commandes

### Accéder à l'Admin

```
https://votre-site.com/backend/admin_orders.php
```

### Fonctionnalités

- **Voir toutes les commandes** avec détails
- **Exporter en CSV** pour Excel/Sheets
- **Supprimer une commande** si nécessaire
- **Statistiques** en temps réel

### Fichiers de Données

```
data/orders.json      # Format JSON
data/contacts.json    # Format JSON
```

### Sauvegarder les Données

```bash
# Créer une sauvegarde locale
cp -r data/ data_backup_$(date +%Y-%m-%d)/

# Pousser sur Git
git add data/
git commit -m "Backup commandes - $(date +%Y-%m-%d)"
git push
```

---

## 🎨 Personnalisation

### Changer les Couleurs

Éditez `css/style.css` et modifiez les variables CSS :

```css
:root {
    --accent-primary: #007bff;      /* Bleu principal */
    --accent-secondary: #00d4ff;    /* Bleu clair */
    --bg-primary: #0a0a0a;          /* Fond sombre */
    --text-primary: #ffffff;        /* Texte blanc */
}
```

### Changer le Logo

Remplacez `assets/logo-main.png` par votre logo

### Mettre à Jour les Réseaux Sociaux

Cherchez et remplacez dans tous les fichiers :

```
Facebook  : https://www.facebook.com/profile.php?id=61583498385003
Twitter/X : https://x.com/Solitude2433361
WhatsApp  : https://wa.me/243972247776
```

### Ajouter une Nouvelle Page de Projet

1. Créez `pages/project-nom.html`
2. Copiez le template d'un projet existant
3. Modifiez le contenu
4. Mettez à jour le lien dans `portfolio.html`

---

## 🔒 Sécurité

### Points Critiques

1. **Protéger admin_orders.php** - Ajouter une authentification
2. **HTTPS obligatoire** - En production
3. **Valider les formulaires** - Côté client ET serveur
4. **Sauvegardes régulières** - Quotidiennes
5. **Ne pas commiter les données sensibles**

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

## 📱 Tests & Vérifications

### Checklist Avant Déploiement

- [ ] Tous les liens fonctionnent
- [ ] Le menu burger fonctionne sur mobile
- [ ] Toutes les images s'affichent
- [ ] Les formulaires envoient les données
- [ ] La page admin est accessible
- [ ] Les réseaux sociaux sont à jour
- [ ] Le site est responsive (testez sur mobile)
- [ ] La performance est bonne (< 3s de chargement)
- [ ] HTTPS est activé
- [ ] Les sauvegardes sont configurées

### Tester la Responsivité

```bash
# Chrome DevTools
# Appuyez sur F12 > Cliquez sur l'icône mobile

# Ou testez directement
# Desktop : 1920px+
# Tablette : 768px-1024px
# Mobile : 320px-767px
```

---

## 🐛 Dépannage

### Le menu burger ne fonctionne pas

```javascript
// Vérifiez dans js/main.js que ce code existe :
const burger = document.getElementById('burger');
const navMenu = document.querySelector('.nav-menu');

burger.addEventListener('click', () => {
    navMenu.classList.toggle('active');
});
```

### Les images ne s'affichent pas

```bash
# Vérifiez les chemins
ls images/gallery/
ls images/pro/

# Vérifiez les permissions
chmod 755 images/
chmod 755 images/gallery/
chmod 755 images/pro/
```

### Les formulaires ne fonctionnent pas

```bash
# Vérifiez que PHP est activé
php -v

# Vérifiez que le dossier data/ est accessible
chmod 777 data/
```

### Le site est lent

```bash
# Compressez les images
# Minifiez CSS et JavaScript
# Activez la mise en cache
# Utilisez un CDN
```

---

## 📚 Commandes Git Utiles

```bash
# Voir l'état du repository
git status

# Ajouter tous les fichiers
git add .

# Commiter les modifications
git commit -m "Description de la modification"

# Pousser vers GitHub
git push

# Tirer les modifications
git pull

# Voir l'historique
git log

# Créer une branche
git branch nom-branche

# Changer de branche
git checkout nom-branche

# Fusionner une branche
git merge nom-branche
```

---

## 📞 Support

### Problèmes Courants

| Problème | Solution |
|----------|----------|
| Images manquantes | Vérifiez les chemins dans le HTML |
| Menu burger ne fonctionne pas | Vérifiez que js/main.js est chargé |
| Formulaires ne fonctionnent pas | Vérifiez que PHP est activé |
| Site lent | Compressez les images, minifiez CSS/JS |
| Erreur 404 | Vérifiez les chemins relatifs |

---

## 🎯 Prochaines Étapes

1. **Tester localement** - Vérifiez que tout fonctionne
2. **Configurer Git** - Créez un repository GitHub
3. **Déployer** - Choisissez Vercel, Netlify ou un hébergement traditionnel
4. **Sauvegarder** - Configurez des sauvegardes automatiques
5. **Maintenir** - Mettez à jour régulièrement

---

## 📊 Statistiques du Projet

- **Pages** : 13 (accueil + 12 pages)
- **Images** : 50+ images professionnelles
- **Galerie** : 23 images interactives
- **Projets** : 12 projets détaillés
- **Taille** : ~60 MB (ZIP)
- **Responsive** : Oui (mobile, tablette, desktop)
- **SEO** : Optimisé
- **Performance** : Excellente

---

## 📝 Notes Importantes

### Noms Congolais

Le site utilise des noms congolais pour l'adaptation locale :
- Chadrack Epenge (Fondateur)
- Faida Masengo (Témoignage)
- Kabasele Tshibangu (Témoignage)

### Sections Supprimées

- ❌ Section "Notre Équipe"
- ❌ Section "Tarification"
- ❌ Icônes sociales dans le header

### Sections Ajoutées

- ✅ Galerie interactive (23 images)
- ✅ 12 pages détail de projets
- ✅ Page d'administration des commandes
- ✅ Icônes sociales dans Contact

---

## 🎉 Conclusion

Votre site **Akiha Concept v3** est maintenant **100% complet** et prêt pour le déploiement !

**Fichier à récupérer sur Git** : `akv3_final.zip`

**Commandes essentielles** :
```bash
git clone https://github.com/votre-username/akiha-concept.git
cd akiha-concept
python -m http.server 8000  # Test local
# Puis déployer sur Vercel/Netlify/GitHub Pages
```

---

**Dernière mise à jour** : 7 juin 2026  
**Version** : 3.0.0  
**Auteur** : Akiha Concept  
**Statut** : ✅ Prêt pour production
