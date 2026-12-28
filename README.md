<p align="center"><img src="assets/banner.svg" width="100%" alt="Form with Live Status. Saves entries to MySQL and flips their status without reloading the page."></p>

A small full-stack exercise. It saves form entries to MySQL and lets the user switch each entry's status without reloading the page.

<p align="center">
  <a href="#demo"><img src="assets/nav/demo.svg" width="32%" alt="Demo: Add entries, flip a status"></a>
  <a href="#how-it-works"><img src="assets/nav/how-it-works.svg" width="32%" alt="How it works: Three PHP endpoints"></a>
  <a href="#getting-started"><img src="assets/nav/run-it.svg" width="32%" alt="Run it: PHP and MySQL"></a>
</p>

<p align="center"><img src="https://img.shields.io/badge/PHP-777BB4?logo=php&amp;logoColor=white&amp;style=for-the-badge" alt="PHP"> <img src="https://img.shields.io/badge/MySQL-4479A1?logo=mysql&amp;logoColor=white&amp;style=for-the-badge" alt="MySQL"> <img src="https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&amp;logoColor=black&amp;style=for-the-badge" alt="JavaScript"></p>

## Demo

<p align="center"><img src="assets/demo.gif" width="100%" alt="Three people are added to the table, then their status buttons are switched"></p>

<sub>Recorded from the page running on PHP with a local database. The names are sample data.</sub>

## How it works

The page sends requests with `fetch` and redraws only the table. PHP writes to MySQL using prepared statements.

| File | Purpose |
|---|---|
| `api/create_user.php` | Save a name and age |
| `api/list_users.php` | Return the entries as a table |
| `api/toggle_status.php` | Switch a status between 0 and 1 |
| `includes/database.php` | Open the database connection |

## Getting started

You need PHP with MySQLi and a MySQL server; XAMPP provides both.

1. Copy this folder into your web root, such as `htdocs/task`.
2. Create the database by importing [`database/schema.sql`](database/schema.sql) in phpMyAdmin, or from a terminal:

```bash
mysql -u root -p < database/schema.sql
```

3. Copy `config.example.php` to `config.php` and enter your database settings.
4. Open `http://localhost/task/index.html`.

## Next steps

- Validate input on the server
- Return JSON and build the table in the browser
