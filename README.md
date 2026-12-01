# COMP1842
Coursework
# How to Run This Submission (FilmList & JokesDatabase)

This submission contains two PHP websites, each with its own database. The database for each site is set up by running a few `.sql` files **in order**. Follow the steps below exactly.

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

## 3. Set up the database for FilmList (3 files, run in this order)

Open `http://localhost/phpmyadmin`, click the **SQL** tab, and run each file below one at a time — open the file in Notepad, copy all its content, paste into the SQL box, click **Go**, then move to the next file.

1. **`FilmList\database\cw.sql`** — creates the database `cw` and its original 4 tables (`contact`, `film`, `review`, `users`) with sample data.
2. **`FilmList\database\migration_permissions.sql`** — updates the `review` table to link reviews to users by ID instead of by name (needed for the permissions feature).
3. **`FilmList\database\migration_enhancement.sql`** — adds the `banned` column to `users` (needed for the ban/unban feature).

After all 3 have run, the `users` table should have a `banned` column and the `review` table should have a `userid` column (no more `reviewername` column).

## 4. Set up the database for JokesDatabase (2 files, run in this order)

Same process as above, in phpMyAdmin:

1. **`JokesDatabase\database\ijdb.sql`** — creates the database `ijdb` and its original tables (`contact`, `jokes`, `category`, `users`) with sample data.
2. **`JokesDatabase\database\migration_enhancement.sql`** — adds the `banned` column to `users` (needed for the ban/unban feature).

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

## 7. If an import step fails

- **"Table ... already exists"**: you ran `cw.sql` (or `ijdb.sql`) more than once. Drop the `cw` (or `ijdb`) database in phpMyAdmin and start again from step 3/4, file 1.
- **"Duplicate column name"**: a migration file was run twice (e.g. `migration_enhancement.sql` ran before and the `banned` column already exists). This is safe to ignore if the column is already there — just continue to the next file.
- **"Unknown column ... banned"** when opening the Manage Users page: `migration_enhancement.sql` for that site hasn't been run yet. Go back and run it.
- Make sure the 3 (or 2) files are run **in the order listed above** — running a migration before the base file will fail because the table it changes doesn't exist yet.

## 8. Notes

- Both sites share an `images/` folder for film posters / meme images; if images don't show up, check that the `images` folder was copied in full.
- Whenever someone changes a password or other data through the website, the submitted `.sql` files do **not** update automatically — they are a snapshot of the data at the time of submission.

## 8. Notes

- Both sites share an `images/` folder for film posters / meme images; if images don't show up, check that the `images` folder was copied in full.
- Whenever someone changes a password or other data through the website, the submitted `.sql` file does **not** update automatically — it is a snapshot of the data at the time of submission.
