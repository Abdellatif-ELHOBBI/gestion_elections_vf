# 🗳️ Gestion des élections universitaires

Application web de gestion des **élections aux instances universitaires** : chef de département, commission scientifique, conseil d'établissement et conseil d'université.

Ce projet a été réalisé dans le cadre de mon stage de **chef de projet applicatif à l'EST Béni Mellal** (2023 – 2024). Je l'ai piloté de bout en bout : recueil des besoins, conception, développement, documentation et guide d'hébergement.

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?style=flat-square&logo=laravel&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat-square&logo=vite&logoColor=white)

---

## ✨ Fonctionnalités

- 🔐 **Authentification et gestion des rôles** : un middleware dédié (`CheckRole`) contrôle l'accès selon le profil de l'utilisateur.
- 👥 **Gestion du personnel** : ajout du personnel avec département, grade, spécialité et diplômes.
- 📝 **Candidatures** : dépôt des demandes de candidature, liste des demandes et liste d'attente à valider.
- 🏛️ **Une élection par instance** : chef de département, commission scientifique, conseil d'établissement et conseil d'université.
- 📄 **Export PDF** : génération des documents officiels (listes de candidats) pour chaque instance.
- 👤 **Espace profil** de l'utilisateur.

---

## 🏗️ Architecture

Le projet suit l'architecture **MVC** de Laravel :

```
app/
├── Http/Controllers/   # Une logique par instance + export PDF
├── Http/Middleware/    # CheckRole : contrôle d'accès par rôle
└── Models/             # Personnel, Candidat, Instance, Dep, Grade, Specialite, Diplome
database/migrations/    # Schéma de la base MySQL
resources/views/        # Vues Blade
```

**Modèle de données principal :** `Personnel` → `Candidat` → `Instance`, avec les référentiels `Dep` (département), `Grade`, `Specialite` et `Diplome`.

---

## 🚀 Installation

```bash
git clone https://github.com/Abdellatif-ELHOBBI/gestion_elections_vf.git
cd gestion_elections_vf

composer install
npm install

# Créer un fichier .env (DB_DATABASE, DB_USERNAME, DB_PASSWORD…)
php artisan key:generate
php artisan migrate

npm run dev
php artisan serve
```

L'application est ensuite accessible sur `http://localhost:8000`.

---

## 👤 Auteur

**Abdellatif EL HOBBI**, élève ingénieur MGSI à l'ENSIASD
[LinkedIn](https://linkedin.com/in/abdellatif-el-hobbi) · [GitHub](https://github.com/Abdellatif-ELHOBBI)
