# 🚀 Déploiement CEMS sur Vercel

## 📋 Prérequis

- Compte Vercel (gratuit)
- Compte GitHub/GitLab/Bitbucket
- Base de données (MySQL/PostgreSQL)

## 🔧 Étapes de Déploiement

### 1. Préparation du Projet

```bash
# Installer les dépendances
composer install --optimize-autoloader --no-dev

# Optimiser pour la production
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 2. Configuration Base de Données

Options pour Vercel :
- **PlanetScale** (recommandé pour Laravel)
- **Supabase**
- **Neon**
- **Railway**

### 3. Variables d'Environnement Vercel

Dans le dashboard Vercel → Settings → Environment Variables :

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.vercel.app
APP_KEY=base64:votre-cle-ici
DB_CONNECTION=mysql
DB_HOST=votre-db-host
DB_PORT=3306
DB_DATABASE=votre-db-name
DB_USERNAME=votre-db-user
DB_PASSWORD=votre-db-password
```

### 4. Déploiement

#### Option A : Via GitHub (Recommandé)

1. **Push sur GitHub** :
```bash
git add .
git commit -m "Ready for Vercel deployment"
git push origin main
```

2. **Importer sur Vercel** :
   - Allez sur [vercel.com](https://vercel.com)
   - "Import Project" → Connectez GitHub
   - Sélectionnez votre repo
   - Configurez les variables d'environnement
   - Deploy

#### Option B : Via CLI Vercel

```bash
# Installer Vercel CLI
npm i -g vercel

# Se connecter
vercel login

# Déployer
vercel --prod
```

## 🗄️ Configuration Base de Données

### PlanetScale (Recommandé)

1. Créez un compte PlanetScale
2. Créez une base de données
3. Obtenez les credentials
4. Ajoutez les variables d'environnement Vercel

### Alternative : SQLite (Pour tester)

Pour un déploiement simple sans base externe :

```php
// .env
DB_CONNECTION=sqlite
DB_DATABASE=/tmp/database.sqlite
```

## 📁 Structure des Fichiers Importants

```
├── vercel.json          # Configuration Vercel
├── api/index.php        # Point d'entrée API
├── public/              # Fichiers publics
├── resources/views/     # Vues Blade
├── routes/web.php       # Routes
└── .env.example         # Variables d'environnement
```

## 🔍 Dépannage

### Images ne s'affichent pas

1. Vérifiez que les images sont dans `public/img/`
2. Utilisez `asset()` dans les vues : `{{ asset('img/logo.png') }}`

### Erreur 500

1. Vérifiez les logs Vercel
2. Validez les variables d'environnement
3. Assurez-vous que la base de données est accessible

### Performance

1. Activez le cache : `php artisan config:cache`
2. Optimisez les images
3. Utilisez CDN Vercel automatique

## 🎉 Après Déploiement

1. **Testez toutes les fonctionnalités**
2. **Configurez un domaine personnalisé** (optionnel)
3. **Activez les analytics Vercel**
4. **Configurez les backups de la base de données**

## 📞 Support

- Documentation Vercel : [vercel.com/docs](https://vercel.com/docs)
- Documentation Laravel : [laravel.com/docs](https://laravel.com/docs)
- Support CEMS : contact@cems.sn
