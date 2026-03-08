# Digitalearn Solution (SkillGro)

This repository contains the codebase for the **Digitalearn** website, an online learning platform powered by Laravel.

## What Is This Website?

Digitalearn is an **LMS + course marketplace** where:
- Students can browse, purchase, and learn courses.
- Instructors can create and manage courses, lessons, quizzes, and live classes.
- Admin can manage platform settings, users, payments, content, and modules.

Based on project configuration:
- App name: `SkillGro`
- Production URL: `https://digitalearn.info`
- Framework: Laravel 10 (PHP 8.1+)
- Frontend tooling: Vite + TailwindCSS + Alpine.js
- Auth/API: Laravel Sanctum
- Modular architecture: `nwidart/laravel-modules`

## Core Features

- Multi-role authentication: Student, Instructor, Admin
- Course catalog with categories, filters, language/level
- Course details, reviews, wishlist, and cart
- Checkout and multiple payment integrations
- Student learning area: lesson progress, quiz attempts, certificates
- Instructor dashboard: course creation, chapter/lesson/quiz management, announcements, payouts
- Blog, FAQ, contact form, newsletter subscription
- Localization and multi-currency support
- REST APIs for mobile/app integrations

## How It Works (High-Level Flow)

## 1. Visitor Journey

1. User opens homepage and browses courses.
2. User views course details, instructor info, reviews, blog pages, and static pages.
3. User can sign up/sign in and become a student.

## 2. Student Journey

1. Student adds courses to cart and applies coupon if available.
2. Student checks out and completes payment.
3. Purchased course appears in enrolled courses.
4. Student studies lessons (video/document/live), marks progress, and attempts quizzes.
5. Student can ask lesson Q&A, leave reviews, and download certificate after completion.

## 3. Instructor Journey

1. Logged-in user requests instructor role.
2. Approved instructor gets instructor dashboard access.
3. Instructor creates courses in steps and adds curriculum:
   - chapters
   - lessons/documents
   - quizzes/questions
   - live sessions (Zoom/Jitsi)
4. Instructor publishes courses, tracks sales, responds to Q&A, and requests payouts.

## 4. Admin Journey

1. Admin logs in at `/admin`.
2. Admin manages users, instructor requests, roles/permissions, and content modules.
3. Admin controls settings (payment, language, currency, appearance, etc.).
4. Admin monitors orders, platform activity, and module sync.

## 5. API and Integrations

- API routes are under `routes/api.php`.
- Token-based auth uses Laravel Sanctum.
- API supports registration/login, course browsing, cart, learning progress, orders, reviews, and profile updates.

## Project Structure (Important Folders)

- `app/` - Main application logic (models, controllers, services)
- `routes/` - Web, admin, and API routes
- `Modules/` - Feature modules (Course, Installer, Newsletter, ContactMessage, etc.)
- `resources/` - Blade templates, frontend assets
- `database/` - Migrations, seeders, backup SQL files
- `public/` - Public entry assets
- `config/` - Application and service configuration

## Installation and Local Setup

## 1. Clone and enter project

```powershell
git clone https://github.com/devacademix/Digitalearn_solution.git
cd _public_html
```

## 2. Install dependencies

```powershell
composer install
npm install
```

## 3. Environment setup

```powershell
copy .env.example .env
php artisan key:generate
```

Then set your database and mail credentials in `.env`.

## 4. Database setup

```powershell
php artisan migrate --seed
```

## 5. Build assets and run

```powershell
npm run dev
php artisan serve
```

## Upload Project Code to GitHub (Detailed Guide)

Follow these steps from the project root folder where `.git` should exist.

## 1. Open terminal in project folder

```powershell
cd e:\Digitalearn_solution\_public_html
```

## 2. Initialize Git (only if not already initialized)

```powershell
git init
```

## 3. Configure Git identity (first time only)

```powershell
git config --global user.name "Your Name"
git config --global user.email "you@example.com"
```

Check values:

```powershell
git config --global --list
```

## 4. Create or verify `.gitignore`

Make sure sensitive and generated files are not committed.

Recommended entries:

```gitignore
.env
.env.*
node_modules/
vendor/
*.log
.DS_Store
Thumbs.db
```

## 5. Check current status

```powershell
git status
```

## 6. Stage all project files

```powershell
git add .
```

## 7. Create first commit

```powershell
git commit -m "Initial project commit"
```

If commit fails due to identity, run step 3 again.

## 8. Create a new GitHub repository

1. Go to: https://github.com/new
2. Set repository name (for example: `digitalearn-solution`)
3. Choose Public or Private
4. Do **not** initialize with README, `.gitignore`, or license (if code already exists locally)
5. Click **Create repository**

## 9. Add GitHub remote

Replace `USERNAME` and `REPO_NAME` with your values:

```powershell
git remote add origin https://github.com/USERNAME/REPO_NAME.git
```

If remote already exists:

```powershell
git remote -v
```

Update existing remote URL if needed:

```powershell
git remote set-url origin https://github.com/USERNAME/REPO_NAME.git
```

## 10. Set main branch and push code

```powershell
git branch -M main
git push -u origin main
```

After this, future pushes can be done with:

```powershell
git push
```

## 11. Daily update workflow

Whenever you make changes:

```powershell
git status
git add .
git commit -m "Describe your changes"
git push
```

## Common Issues

## Authentication failed

Use a Personal Access Token (PAT) instead of password for HTTPS pushes.

## Remote origin already exists

Use:

```powershell
git remote set-url origin https://github.com/USERNAME/REPO_NAME.git
```

## Rejected push (non-fast-forward)

```powershell
git pull --rebase origin main
git push
```
