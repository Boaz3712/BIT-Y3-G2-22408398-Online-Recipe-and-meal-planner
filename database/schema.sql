-- ============================================================
--  ONLINE FOOD RECIPE & MEAL PLANNER  —  DATABASE SCHEMA
--  MySQL / InnoDB / utf8mb4
--  Run this file first, then database/seed.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS online_food_recipe_planner
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE online_food_recipe_planner;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS meal_plan_items;
DROP TABLE IF EXISTS meal_plans;
DROP TABLE IF EXISTS recipes;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- 1) users
-- Purpose: stores registered accounts (customers and the one
-- seeded administrator). One user owns many recipes and many
-- meal plans. Passwords are bcrypt hashes only.
-- ------------------------------------------------------------
CREATE TABLE users (
  user_id       INT AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL,
  email         VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_users_email (email),
  CONSTRAINT chk_users_gmail CHECK (email LIKE '%@gmail.com')
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2) recipes
-- Purpose: recipes saved by a user. Ingredients and instructions
-- are one item/step per line (plain text, always escaped on output).
-- ------------------------------------------------------------
CREATE TABLE recipes (
  recipe_id    INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  title        VARCHAR(150) NOT NULL,
  description  TEXT NOT NULL,
  ingredients  TEXT NOT NULL,
  instructions TEXT NOT NULL,
  category     VARCHAR(50)  NOT NULL DEFAULT 'Other',
  prep_minutes INT NOT NULL DEFAULT 0,
  cook_minutes INT NOT NULL DEFAULT 0,
  servings     INT NOT NULL DEFAULT 1,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_recipes_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  KEY idx_recipes_user (user_id),
  KEY idx_recipes_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3) meal_plans
-- Purpose: one weekly plan per user per week_start. Notes are
-- free text. One user may keep many weekly plans over time.
-- ------------------------------------------------------------
CREATE TABLE meal_plans (
  plan_id    INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  week_start DATE NOT NULL,
  notes      TEXT,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_plans_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  UNIQUE KEY uq_plans_user_week (user_id, week_start),
  KEY idx_plans_user_week (user_id, week_start)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4) meal_plan_items
-- Purpose: junction table between plans and recipes. A plan has
-- many items; a recipe can appear in many plans. day_of_week and
-- meal_type describe ONLY this row, so no recipe data is copied
-- here (Third Normal Form).
-- ------------------------------------------------------------
CREATE TABLE meal_plan_items (
  item_id     INT AUTO_INCREMENT PRIMARY KEY,
  plan_id     INT NOT NULL,
  recipe_id   INT NOT NULL,
  day_of_week ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  meal_type   ENUM('Breakfast','Lunch','Dinner','Snack') NOT NULL,
  servings    INT NOT NULL DEFAULT 1,
  CONSTRAINT fk_items_plan FOREIGN KEY (plan_id) REFERENCES meal_plans(plan_id) ON DELETE CASCADE,
  CONSTRAINT fk_items_recipe FOREIGN KEY (recipe_id) REFERENCES recipes(recipe_id) ON DELETE CASCADE,
  KEY idx_items_plan_day (plan_id, day_of_week),
  KEY idx_items_recipe (recipe_id),
  UNIQUE KEY uq_plan_meal_slot (plan_id, recipe_id, day_of_week, meal_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Relationships summary:
--   users 1 --- * recipes        (ON DELETE CASCADE)
--   users 1 --- * meal_plans     (ON DELETE CASCADE)
--   meal_plans 1 --- * meal_plan_items (ON DELETE CASCADE)
--   recipes 1 --- * meal_plan_items    (ON DELETE CASCADE)
