# Kopila: Week 4 (PDO, CRUD, secure upload, search)

## 1. Database (phpMyAdmin)
Run these in order, inside your own database:
1. `schema.sql`
2. `data.sql`
3. `week4-changes.sql` (makes `courses.image` optional)

## 2. Settings
Open `config.php` and replace `YOUR_USERNAME` and `YOUR_PASSWORD` with your own.
`config.php` is in `.gitignore`, so it is never committed. `config.example.php` is the safe copy.

## 3. Run on your laptop
Terminal 1 (keep it open):

    ssh -p 50222 -N -L 3307:127.0.0.1:3306 <username>@fullstack.fmc.edu.np

Terminal 2 (inside this folder):

    php -S localhost:8000

Open http://localhost:8000/db-test.php. You should see **Connected**. Then delete `db-test.php`.

## 4. Upload to the server

    scp -P 50222 -r . <username>@fullstack.fmc.edu.np:~/workshops/week4/

If images fail to save on the server, the `uploads/` folder may not be writable:

    ssh -p 50222 <username>@fullstack.fmc.edu.np chmod 775 ~/workshops/week4/uploads

PHP error log:

    ssh -p 50222 <username>@fullstack.fmc.edu.np tail ~/.sessions/php-error.log

## Files
| File | Job |
|---|---|
| config.php / connect.php | Settings and the one PDO connection |
| functions.php | All reusable functions (week 2 functions plus validation and upload) |
| header.php / footer.php | Shared page layout |
| course-card.php / course-form.php | Shared card and form |
| index.php | Read: list, search, filter, pagination |
| add.php / edit.php / delete.php | Create, update, delete |
| uploads/ | Uploaded images (not committed) |


NOTE:
### Why .gitkeep exists in uploads folder?
Git only tracks files, never empty folders. If uploads/ has nothing inside it, Git ignores the folder, so it wouldn't exist when someone clones your repo or when you upload the project. Putting an empty file called .gitkeep inside gives Git something to track, so the folder is kept.

NOTE: .gitignore has two lines:
- uploads/*
- !uploads/.gitkeep

The first line tells Git to ignore everything uploaded into uploads/, so user images stay out of GitHub. The second line says "but keep .gitkeep". The result is that the empty uploads/ folder is saved in your repo, and your upload code has somewhere to save images.

### What to do with it?
Nothing. Leave it in the folder and upload it with the rest of the project. It's harmless and has no content.
