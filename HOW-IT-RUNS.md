# How This Folder Runs

## In one sentence

This folder is a **Laravel website** (written in PHP) called **Student Management System**.
People register or log in, then add, view, edit, and delete student records.
The records are saved in a **MySQL database** named `ashley_missy_student_management`.

---

## 1. What you need installed

| Thing | Why | Laragon includes it? |
|---|---|---|
| PHP 8.3 or newer | Runs the website | Yes |
| Composer | Installs PHP packages | Yes |
| Node.js + npm | Builds CSS/JS | Yes |
| MySQL | Stores the student data | Yes |

On this PC the folder sits inside **Laragon**: `C:\laragon\www\paran`.

---

## 2. How to run it (first time only)

Open a terminal **inside this folder**, then run these commands one by one:

```bash
# 1. Install PHP packages (creates the vendor/ folder)
composer install

# 2. Create your local settings file (skip if .env already exists)
copy .env.example .env

# 3. Create the secret app key
php artisan key:generate

# 4. Make the database (in Laragon: Menu > MySQL > Create database)
#    Name it: ashley_missy_student_management

# 5. Create the tables inside that database
php artisan migrate

# 6. Install and build the CSS/JS
npm install
npm run build
```

Shortcut: `composer run setup` does steps 1, 3, 5, 6 and more automatically.

---

## 3. How to run it every day

You need two things running: **the website** and **the database**.

### Step 1 – Start the database

Open **Laragon** and click **Start All**.
This turns on MySQL (and Apache, if you use it).

### Step 2 – Start the website

Pick **one** of these:

**Option A – Laragon (no terminal needed)**
Laragon serves it automatically. Open your browser to:

```
http://paran.test
```

(If that does not load, Laragon's "pretty URLs" may be off. In that case use Option B.)

**Option B – Laravel's own server**

```bash
php artisan serve
```

Then open:

```
http://localhost:8000
```

### Step 3 – (Optional) Live CSS/JS changes

Only needed if you are editing styles or JavaScript:

```bash
npm run dev
```

Keep it running while you work. If you are not editing front-end files, skip this.

Another shortcut: `composer run dev` starts the Laravel server, the Vite dev server, and the queue worker together.

---

## 4. How to use the site

1. Open the site.
2. Click **Register** and create an account (or log in).
3. You land on the **Students** page.
4. From there you can:
   - **Add Student**
   - **View** a student
   - **Edit** a student
   - **Delete** a student
   - **Logout**

Student fields: Student ID, Full Name, Course, Year, Section, Status (Active/Inactive).

Want a ready-made test account? Run `php artisan db:seed`.
It creates `test@example.com` with password `password`.

---

## 5. Folder structure (simple map)

```
paran/
├── app/                      ← The app's own PHP code
│   ├── Http/Controllers/
│   │   ├── StudentController.php      ← Add/view/edit/delete students
│   │   └── Auth/
│   │       ├── LoginController.php    ← Login + logout
│   │       └── RegisterController.php ← Create account
│   ├── Models/
│   │   ├── Student.php       ← The student table, as PHP
│   │   └── User.php          ← The users table, as PHP
│   └── Providers/            ← Framework startup helpers
│
├── bootstrap/                ← Starts Laravel
├── config/                   ← Settings (app, database, session, mail…)
├── database/
│   ├── migrations/           ← Instructions that create the tables
│   ├── seeders/              ← Sample data
│   └── database.sqlite       ← Unused backup DB file
│
├── public/                   ← The only folder the web server exposes
│   └── index.php             ← Every request enters here
│
├── resources/
│   ├── views/                ← The HTML pages (Blade templates)
│   │   ├── layouts/app.blade.php      ← Shared header, nav, footer, CSS
│   │   ├── auth/                     ← login + register pages
│   │   └── students/                 ← student pages
│   ├── css/app.css           ← Tailwind stylesheet source
│   └── js/app.js             ← JavaScript source
│
├── routes/web.php            ← The list of every URL in the site
├── storage/                  ← Logs, caches, compiled views (auto-made)
├── tests/                    ← Automated tests
│
├── vendor/                   ← PHP packages (made by composer install)
├── node_modules/             ← JS packages (made by npm install)
│
├── .env                      ← Your local settings (DB, app key)
├── .env.example              ← Copy of settings, safe to share
├── artisan                   ← Laravel command tool
├── composer.json             ← PHP package list
├── package.json              ← JS package list
├── vite.config.js            ← CSS/JS build settings
└── HOW-IT-RUNS.md            ← This document
```

---

## 6. How a page actually works

Every click follows the same path:

```
Browser
   │  asks for a URL, e.g. /students
   ▼
public/index.php            (front door)
   ▼
routes/web.php              (which controller handles it?)
   ▼
StudentController.php       (the logic)
   ▼
Student.php (Model)         (talks to the table)
   ▼
MySQL: students table       (the saved data)
   ▼
resources/views/students/…  (the HTML page)
   ▼
Browser sees the page
```

The route decides everything. Open `routes/web.php` to see the whole site in 25 lines.

### All the URLs

| URL | What it does |
|---|---|
| `/` | Sends you to login, or to students if already logged in |
| `/register` | Show/create an account |
| `/login` | Show/log in |
| `POST /logout` | Log out |
| `/students` | List students |
| `/students/create` | Add-student form |
| `/students/{id}` | View one student |
| `/students/{id}/edit` | Edit form |
| `DELETE /students/{id}` | Delete a student |

All `/students` pages require login.

---

## 7. Everyday commands

| Command | What it does |
|---|---|
| `php artisan serve` | Start the website on port 8000 |
| `npm run dev` | Live-reload CSS/JS while editing |
| `npm run build` | Build CSS/JS once (for real use) |
| `php artisan migrate` | Create/update database tables |
| `php artisan migrate:fresh --seed` | Wipe the DB and reload sample data |
| `php artisan db:seed` | Add sample data (test user) |
| `php artisan tinker` | Poke at the app from a terminal |
| `php artisan test` | Run the automated tests |
| `php artisan route:list` | Show every URL the app knows |
| `composer run dev` | Start server + Vite + queue together |
| `composer run setup` | Full first-time setup in one command |

---

## 8. Where the settings live

`.env` is the control panel for this computer. It is **not** shared with others.

Important lines:

- `APP_URL=http://localhost:8000` – the address the app expects
- `DB_CONNECTION=mysql` – use MySQL
- `DB_DATABASE=ashley_missy_student_management` – the database name
- `DB_USERNAME=root` / `DB_PASSWORD=` – MySQL login (empty password)
- `SESSION_DRIVER=database` – login sessions are stored in the DB
- `APP_KEY=...` – secret key; never share it

If you change `.env`, run `php artisan config:clear`.

---

## 9. Quick fixes

| Problem | Fix |
|---|---|
| Blank page or "No application encryption key" | `php artisan key:generate` |
| "Unknown database" | Create `ashley_missy_student_management` in Laragon's MySQL |
| "Connection refused" | Start MySQL (Laragon > Start All) |
| Page has no styling | Run `npm run build`, or keep `npm run dev` open |
| "419 Page Expired" | `php artisan config:clear` and reload |
| Changes to code do not show | Hard-refresh (Ctrl+F5), or `php artisan optimize:clear` |
| Table missing | `php artisan migrate` |

---

## 10. What this project is not

- No API. Only normal web pages.
- No admin panel. Registration is open to anyone.
- No npm framework (React/Vue). The pages are Blade + plain CSS.
- No git repository in this folder.

That's the whole app: **routes → controllers → model → MySQL → Blade pages.**
