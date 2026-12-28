# Form with Live Status Toggle

A small full-stack exercise. It saves form entries to MySQL and lets the user switch each entry's status without reloading the page.

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)

![Form with a table of saved entries](image/Screenshot1.png)

## How it works

The page sends requests with `fetch` and redraws only the table. PHP writes to MySQL using prepared statements.

| File | Purpose |
|---|---|
| `process.php` | Save a name and age |
| `fetch.php` | Return the entries as a table |
| `toggle.php` | Switch a status between 0 and 1 |
| `db.php` | Open the database connection |

## Getting started

You need PHP with MySQLi and a MySQL server; XAMPP provides both.

1. Copy this folder into your web root, such as `htdocs/task`.
2. Create the database:

```sql
CREATE DATABASE user_form;
USE user_form;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    age INT,
    status TINYINT DEFAULT 0
);
```

3. Copy `config.example.php` to `config.php` and enter your database settings.
4. Open `http://localhost/task/index.html`.

## Next steps

- Validate input on the server
- Return JSON and build the table in the browser
