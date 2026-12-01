# COMP1842
Coursework
# How to Run This Submission (FilmList & JokesDatabase)

This submission contains two PHP websites, each with its own database. Follow the steps below in order to run both.

## 1. Requirements

- XAMPP installed (Apache + MySQL/MariaDB).
- **Apache** and **MySQL** started in the XAMPP Control Panel.

## 2. Copy the code into htdocs

Copy the `FilmList` and `JokesDatabase` folders into:

```
C:\xampp\htdocs\
```

After copying, you should have:

```
C:\xampp\htdocs\FilmList\...
C:\xampp\htdocs\JokesDatabase\...
```

(If they are placed inside a subfolder, e.g. `C:\xampp\htdocs\COMP1842\FilmList`, adjust the URLs in step 5 accordingly.)

## 3. Create the database for FilmList

1. Open a browser and go to `http://localhost/phpmyadmin`.
2. Click the **SQL** tab at the top (no need to create a database first — the file does this for you).
3. Open `FilmList\database\cw.sql` in Notepad, copy the entire content, and paste it into the SQL box.
4. Click **Go**.
5. Once it finishes, a database called **cw** should appear in the left sidebar with 4 tables: `contact`, `film`, `review`, `users`.

## 4. Create the database for JokesDatabase

Repeat step 3, using `JokesDatabase\database\ijdb.sql` instead. This creates the **ijdb** database with the tables `contact`, `jokes`, `category`, `users`.

## 5. Open the websites

- FilmList: `http://localhost/FilmList/`
- JokesDatabase: `http://localhost/JokesDatabase/`

## 6. Login accounts

| Site | Role | Username | Password |
|---|---|---|---|
| FilmList | Admin | `admin` | ___________ |
| FilmList | User | `cat` | ___________ |
| JokesDatabase | Admin | `admin` | ___________ |
| JokesDatabase | User | `cat` | ___________ |

Log in with the **Admin** account to see the management pages (manage users, ban/unban, manage films/jokes, manage contact messages).

## 7. If the SQL import fails

- **"Table ... already exists"**: the database already has tables from a previous import. In phpMyAdmin, drop the `cw` (or `ijdb`) database first, then import again from scratch.
- **"No database selected"**: the `USE` statement is missing at the top of the SQL file. Let the student know so they can resend the corrected file.
- **Foreign key related errors**: let the student know — the SQL file may be missing the line that disables foreign key checks during import.

## 8. Notes

- Both sites share an `images/` folder for film posters / meme images; if images don't show up, check that the `images` folder was copied in full.
- Whenever someone changes a password or other data through the website, the submitted `.sql` file does **not** update automatically — it is a snapshot of the data at the time of submission.
