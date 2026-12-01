# Student Records Manager

A CRUD web app (PHP 8 + MySQL + JS frontend) built by our team for the
Git & GitHub collaboration laboratory activity.

## Members & roles

| Member | Role | Feature | Branch |
|---|---|---|---|
| Alvarado, Benjamin III Gallardo | Team Leader / Repo Maintainer | Setup, database, docs | feature/setup-docs |
| Agase, Chyna Escultura | Full-stack developer | Create: add a student | feature/create |
| Adona, Hartley Orcine | Full-stack developer | Read: list + search | feature/read |
| Alcaria, Lady Gabrielle Robles | Full-stack developer | Update: edit a student | feature/update |
| Abiad, Loriel Casaol | Full-stack developer / UI | Delete + styling | feature/delete |

## Setup (Docker)

1. Install Docker Desktop and start it.
2. Extract the instructor's `docker-php83.zip` to `C:\` so you have `C:\docker-php83\`.
3. Clone this repository inside `C:\docker-php83\src` (the web root is mounted live into the container).
4. From `C:\docker-php83`, run:

   ```
   docker compose up -d --build
   ```

   This starts three containers: `php-app` (PHP 8.3 + Apache on port **8083**), `mysql-db` (MySQL 8.0 on port **3307**), and `pma` (phpMyAdmin on port **8081**).

5. Import the database: open <http://localhost:8081>, log in as `root` / `rootpassword`, choose **Import**, and select `database/database.sql`. This creates the `student_records` database.
6. (Optional, for testing) import `database/seed.sql` the same way to add 5 sample students.
7. Open the app: <http://localhost:8083/student-records-crud/>

## API contract

All endpoints accept and return JSON. Every response includes `success`; errors also include `message`.

| Endpoint | Method | Request | Success response | Errors |
|---|---|---|---|---|
| `api/create.php` | POST | `{name, course, year_level}` | `201 {success, id}` | 400 blank field or year not 1-5 |
| `api/read.php` | GET | optional `?search=text` | `200 {success, data: [...]}` sorted by name | 500 database error |
| `api/update.php` | PUT | `{id, name, course, year_level}` | `200 {success}` | 400 invalid input, 404 id not found |
| `api/delete.php` | DELETE | `{id}` | `200 {success}` | 404 id not found |

## Project structure

```
student-records-crud/
├── index.html          (Leader)
├── README.md           (Leader)
├── database/
│   ├── database.sql    (Leader)
│   └── seed.sql        (Leader)
├── config/
│   └── db.php          (Leader)
├── api/                backend (PHP)
│   ├── create.php      (Member 2)
│   ├── read.php        (Member 3)
│   ├── update.php      (Member 4)
│   └── delete.php      (Member 5)
├── js/                 frontend (JavaScript)
│   ├── api.js          (Leader)
│   ├── create.js       (Member 2)
│   ├── read.js         (Member 3)
│   ├── update.js       (Member 4)
│   └── delete.js       (Member 5)
└── css/
    └── style.css       (Member 5)
```

## Team motto

- Many minds, one repository. Connected by Git, united by goals.
- Shared code, Shared success
- First, solve the problem. Then, write the code.
- No direct pushes to main, no regrets.
- Technology with purpose.
