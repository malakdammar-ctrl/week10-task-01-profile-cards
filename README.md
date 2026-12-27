# Week 10 — Task 01: Profile Card Generator

A PHP web assignment that generates profile cards dynamically from a predefined associative array, supports role-based card colors, displays summary statistics, and filters profiles by name via `$_GET`.

## Features

- **Associative Array Data:** Stores 5 profile records (`Ahmad Hassan`, `Sara Ali`, `Omar Khaled`, `Lina Mahmoud`, and `Youssef Nasser`) with roles (`Developer`, `Designer`, `Manager`, `Analyst`, `Tester`), skills, and profile images.
- **Dynamic Role Colors:** Assigns colors per role using PHP's `match()` expression.
- **Card Rendering (`renderCard()`):** Escapes output safely with `htmlspecialchars()` and renders each card via a `foreach` loop.
- **Summary Statistics:** Displays the total count (`count()`) and the current formatted date (`date()`).
- **Search & Filter:** Filters profiles case-insensitively (`stripos()`) using `$_GET['search']` with a reset option.

## Project Structure

- `task-01-cards.php` — Main PHP script containing the data, helper functions, filtering logic, and HTML/CSS layout.

## How to Run Locally (XAMPP)

1. Place `task-01-cards.php` inside your `htdocs` directory (e.g., `C:\xampp\htdocs\task-01-cards.php`).
2. Open **XAMPP Control Panel** and start **Apache**.
3. Visit `http://localhost/task-01-cards.php` in your browser.

## Notes

- Run the file through a PHP/Apache server rather than opening it directly from disk so server-side rendering and `$_GET` filtering work properly.
