# ta24blog

A blog application built with Laravel 13, Tailwind CSS 4, daisyUI and Alpine.js.
It uses an SQLite database, so no separate database server is needed.

This guide takes you from a clean Windows computer to a running project.
Run every command in a terminal (PowerShell or the VS Code terminal) unless stated otherwise.

---

## 1. Install the required programs

You need: **VS Code**, **Git**, **PHP 8.3+**, **Composer** and **Bun**.

### VS Code, Git and PHP (with winget)

```powershell
winget install Microsoft.VisualStudioCode
winget install Git.Git
winget install PHP.PHP.NTS.8.4
```

### Bun

```powershell
powershell -c "irm bun.sh/install.ps1 | iex"
```

(Source: <https://bun.sh>)

### Composer

Download and run the Windows installer: <https://getcomposer.org/Composer-Setup.exe>.
When it asks for the PHP executable, pick the `php.exe` installed by winget
(the installer usually finds it automatically).

### Restart the terminal and check

Close **all** terminal windows (and VS Code) and open a new one, so the new programs are on your `PATH`. Then check:

```powershell
code --version
git --version
php -v
composer --version
bun --version
```

Every command should print a version number. If one says "not recognized", restart the computer and try again.

---

## 2. Enable the PHP extensions (php.ini)

Laravel needs some PHP extensions that are switched off by default.

1. Find where PHP is installed:

   ```powershell
   php --ini
   ```

   Look at the `Loaded Configuration File` line. If it says `(none)`, there is no `php.ini` yet.
   Go to the PHP folder (for winget it is something like
   `C:\Users\<you>\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.NTS.8.4_...`), copy
   `php.ini-development` and rename the copy to `php.ini`.

2. Open `php.ini` in VS Code:

   ```powershell
   code "<path to php.ini>"
   ```

3. Find the line `;extension_dir = "ext"` (the Windows one) and remove the `;` in front of it:

   ```ini
   extension_dir = "ext"
   ```

4. Find these lines and remove the `;` at the start of each one:

   ```ini
   extension=curl
   extension=fileinfo
   extension=intl
   extension=mbstring
   extension=openssl
   extension=pdo_sqlite
   extension=sqlite3
   extension=zip
   ```

5. Save the file, open a new terminal and check that they are loaded:

   ```powershell
   php -m
   ```

   The list must contain `curl`, `fileinfo`, `intl`, `mbstring`, `openssl`, `pdo_sqlite`, `sqlite3` and `zip`.

---

## 3. Clone the project

Go to the folder where you keep your projects and clone the repository:

```powershell
git clone https://github.com/D3brix/ta24blog.git
cd ta24blog
code .
```

All the following commands are run **inside the `ta24blog` folder** (for example in the VS Code terminal: `` Ctrl+` ``).

---

## 4. Install the dependencies

PHP packages (creates the `vendor` folder):

```powershell
composer install
```

JavaScript packages (creates the `node_modules` folder):

```powershell
bun install
```

---

## 5. Create the `.env` file and the app key

The `.env` file holds the local settings and is not stored in Git. Create it from the example file:

```powershell
copy .env.example .env
```

(On macOS / Linux / Git Bash: `cp .env.example .env`)

Generate the application key (fills in `APP_KEY` in `.env`):

```powershell
php artisan key:generate
```

---

## 6. Create the database

The project uses SQLite (`DB_CONNECTION=sqlite` in `.env`). Run the migrations:

```powershell
php artisan migrate
```

When it asks whether to create the `database/database.sqlite` file, answer **yes**.

**Optional:** fill the database with test data (users, posts, comments, tags):

```powershell
php artisan db:seed
```

This also creates a default user you can log in with:
email `user@user.user`, password `password`.

---

## 7. Link the storage folder

Uploaded post images are saved in `storage/app/public`. Make them reachable from the browser:

```powershell
php artisan storage:link
```

---

## 8. Run the project

```powershell
composer run dev
```

This starts the Laravel server and the Vite dev server (for CSS/JS) together. Keep this terminal open.

Open the site in your browser: **<http://localhost:8000>**

To stop the project, press `Ctrl+C` in the terminal.

---

## Quick reference

After the programs and PHP extensions are set up (steps 1 and 2), the whole setup is:

```powershell
git clone https://github.com/D3brix/ta24blog.git
cd ta24blog
composer install
bun install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
composer run dev
```

## Troubleshooting

| Problem | Fix |
| --- | --- |
| `php`, `composer` or `bun` is "not recognized" | Close and reopen the terminal / VS Code, or restart the computer. |
| `could not find driver` when migrating | `pdo_sqlite` / `sqlite3` are not enabled in `php.ini` (step 2). |
| Composer error about `fileinfo`, `zip` or `openssl` | Enable that extension in `php.ini` (step 2). |
| `No application encryption key has been specified` | Run `php artisan key:generate`. |
| Page has no styles | `composer run dev` must be running (it runs Vite). |
| Uploaded images do not show | Run `php artisan storage:link`. |
