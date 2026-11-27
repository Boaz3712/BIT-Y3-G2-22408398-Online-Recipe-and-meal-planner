# Online Food Recipe & Meal Planner

A vanilla HTML5, CSS3, JavaScript, PHP and MySQL application for planning weekly meals, saving recipes and generating shopping lists.

## Requirements

- Windows/XAMPP
- Apache 2.4 with `mod_rewrite`
- PHP 8.1 or newer
- MySQL 8 or MariaDB 10.5 or newer

## Setup

1. Copy this folder to `C:\xampp\htdocs\Online_food_recipe_meal_planner`.
2. Start Apache and MySQL in the XAMPP control panel.
3. Open phpMyAdmin and import:
   - `database/schema.sql`
   - `database/seed.sql`
4. Confirm database credentials in `src/Config/Database.php`:
   - Host: `127.0.0.1`
   - Database: `online_food_recipe_planner`
   - Username: `root`
   - Password: empty (change both database/user and this file for a production environment)
5. Open `http://localhost/Online_food_recipe_meal_planner/public/`.

Apache must allow `.htaccess` overrides. The public folder is the only web root exposed.

## Demo accounts

All email addresses use `@gmail.com`:

| Role | Email | Password |
|---|---|---|
| Member | `botest@gmail.com` | `Student123!` |
| Admin | `admin@gmail.com` | `Admin123!` |

## Main routes

| Method | Route | Purpose |
|---|---|---|
| GET/POST | `/login`, `/register`, `/logout` | Authentication |
| GET | `/dashboard` | User summary |
| GET/POST | `/profile` | View/update profile and password |
| GET/POST | `/recipes`, `/recipes/create`, `/recipes/{id}`, `/recipes/{id}/edit`, `/recipes/{id}/update`, `/recipes/{id}/delete` | Recipe CRUD |
| GET/POST | `/meal-plans`, `/meal-plans/create`, `/meal-plans/{id}`, `/meal-plans/{id}/edit`, `/meal-plans/{id}/update`, `/meal-plans/{id}/delete` | Meal-plan CRUD |
| POST | `/meal-plans/{id}/items`, `/meal-plans/{id}/items/{item}/update`, `/meal-plans/{id}/items/{item}/delete` | Planned-meal CRUD |
| GET | `/api/recipes/search?q=term` | Authenticated JSON recipe live search |
| GET/POST | `/admin`, `/admin/users/{id}/delete`, `/admin/recipes/{id}/delete` | Admin management |

## Database

The four required entities are linked with primary and foreign keys:

- `users` 1-to-many `recipes`
- `users` 1-to-many `meal_plans`
- `meal_plans` 1-to-many `meal_plan_items`
- `recipes` 1-to-many `meal_plan_items`

The design is in 3NF. Recipe details are not copied into junction rows. Uniqueness constraints prevent duplicate user-week plans and duplicate recipe slots.

## Security

- BCrypt `password_hash()` and `password_verify()`
- PDO native prepared statements
- Server-side validation
- Session-based authentication and role checks
- Per-session CSRF tokens on every POST
- `htmlspecialchars()`/`View::e()` for output
- Ownership checks for recipes and meal plans
- HTTP-only, SameSite session cookies

## JSON/API and responsive UI

Live recipe search uses the Fetch API and a protected JSON endpoint. CSS uses responsive breakpoints, no Bootstrap or JavaScript framework is used.

## Test evidence

Run the cases in `TEST_PLAN.md`. Database evidence can be captured with these queries:

```sql
USE online_food_recipe_planner;
SHOW TABLES;
SELECT u.username, u.email, u.role FROM users u;
SELECT COUNT(*) AS recipes FROM recipes;
SELECT COUNT(*) AS meal_plans FROM meal_plans;
SELECT COUNT(*) AS meal_items FROM meal_plan_items;
SELECT * FROM meal_plans WHERE week_start = '2026-11-23';
```
