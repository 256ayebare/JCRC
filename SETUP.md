# How to run the JCRC Online Appointment System

Everything is already included in this folder: the code, the settings file (`.env`), the libraries (`vendor`), the built design files (`public/build`) and a full copy of the database (`database/backup/pas_db.sql`). You only need to install XAMPP, load the database and start the app.

## 1. Install XAMPP

1. Download XAMPP for Windows from https://www.apachefriends.org (choose the version with **PHP 8.2 or newer**).
2. Install it to `C:\xampp`.
3. Open the **XAMPP Control Panel** and click **Start** next to **MySQL**. (You do not need Apache.)

## 2. Download this project

1. On the GitHub page, click the green **Code** button, then **Download ZIP**.
2. Unzip it to your Desktop, for example `C:\Users\YOURNAME\Desktop\JCRC`.

## 3. Load the database

1. In the XAMPP Control Panel, click **Admin** next to MySQL. phpMyAdmin opens in your browser.
2. Click the **Import** tab at the top.
3. Click **Choose File** and pick `database\backup\pas_db.sql` from the project folder.
4. Click **Import** at the bottom. A database called `pas_db` appears on the left.

## 4. Point the app at XAMPP's MySQL

Open the file `.env` in the project folder with Notepad and change these lines to:

```
DB_PORT=3306
DB_USERNAME=root
DB_PASSWORD=
```

Leave everything else as it is. Save the file.

## 5. Start the app

Open **Command Prompt**, go to the project folder and start the website:

```
cd C:\Users\YOURNAME\Desktop\JCRC
C:\xampp\php\php.exe artisan serve
```

Leave that window open. Open the website at **http://127.0.0.1:8000**

Emails (booking confirmations, approvals and so on) are sent by a second program. Open a **second** Command Prompt window and run:

```
cd C:\Users\YOURNAME\Desktop\JCRC
C:\xampp\php\php.exe artisan queue:work
```

Appointment reminders need a **third** window:

```
cd C:\Users\YOURNAME\Desktop\JCRC
C:\xampp\php\php.exe artisan schedule:work
```

Keep all three windows open while using the system.

## 6. Sign in

| Who | Email | Password |
|---|---|---|
| Main administrator | ayebarepaul24@gmail.com | paul@2026 |
| Demo administrator | admin@pas.test | Password123 |
| Demo scheduler (staff) | scheduler@pas.test | Password123 |
| Demo patient | patient@pas.test | Password123 |

## If something goes wrong

* **"could not find driver" or a database error:** check that MySQL is started in XAMPP and that step 4 was done.
* **"php is not recognized":** type the full path `C:\xampp\php\php.exe` as shown above.
* **The page looks unstyled:** make sure the `public\build` folder exists in the project.
* **After changing `.env`:** run `C:\xampp\php\php.exe artisan config:clear` and start the app again.
