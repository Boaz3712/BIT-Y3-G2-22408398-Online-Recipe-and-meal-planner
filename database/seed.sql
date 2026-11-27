-- ============================================================
--  DEMONSTRATION DATA — run AFTER database/schema.sql
--  Passwords are bcrypt hashes (never plain text):
--    admin@gmail.com  / Admin123!
--    botest@gmail.com / Student123!
--    jane@gmail.com   / Student123!
-- ============================================================
USE online_food_recipe_planner;

SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE meal_plan_items;
TRUNCATE TABLE meal_plans;
TRUNCATE TABLE recipes;
TRUNCATE TABLE users;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO users (user_id, username, email, password_hash, role, created_at) VALUES
(1, 'Bo Admin',      'admin@gmail.com',  '$2y$12$.Fpwzq7vspVbnHHtdXsf8eVAKGnYj0F5HJHVdfVFfdfmhlxZ001m.', 'admin', '2026-11-01 09:00:00'),
(2, 'bo_nyumayibi',  'botest@gmail.com', '$2y$12$XaWX15AXmgLY0Vrk2vJAPud5IeiFnlC1qZLN9CEK15A5i4rssOvzS', 'user',  '2026-11-02 10:30:00'),
(3, 'jane_doe',      'jane@gmail.com',   '$2y$12$XaWX15AXmgLY0Vrk2vJAPud5IeiFnlC1qZLN9CEK15A5i4rssOvzS', 'user',  '2026-11-05 14:15:00');

-- ------------------------------------------------------------
-- Recipes owned by bo_nyumayibi (user 2)
-- ------------------------------------------------------------
INSERT INTO recipes (recipe_id, user_id, title, description, ingredients, instructions, category, prep_minutes, cook_minutes, servings) VALUES
(1, 2, 'Chicken & Vegetable Stir-Fry', 'A quick, colourful weeknight dinner.',
'2 chicken breasts, sliced
1 cup broccoli florets
1 red bell pepper, sliced
2 tbsp soy sauce
1 tbsp olive oil
2 cloves garlic, minced',
'Slice the chicken and vegetables.
Heat oil in a wok and cook garlic for 30 seconds.
Add chicken and stir-fry until Golden.
Add vegetables and soy sauce, cook 4 minutes.
Serve hot with rice.',
'Dinner', 15, 15, 4),

(2, 2, 'Greek Yogurt Parfait', 'No-cook breakfast with fruit and crunch.',
'2 cups Greek yogurt
1 cup mixed berries
1/2 cup granola
1 tbsp honey',
'Spoon yogurt into two glasses.
Layer berries and granola.
Drizzle with honey and serve.',
'Breakfast', 5, 0, 2),

(3, 2, 'Lentil Soup', 'Hearty, cheap and freezes well.',
'1 cup dried lentils
1 onion, chopped
2 carrots, diced
3 cups vegetable stock
1 tsp cumin
2 tbsp olive oil',
'Rinse the lentils.
Saute onion and carrots in oil until soft.
Add lentils, stock and cumin.
Simmer 30 minutes until lentils are tender.',
'Dinner', 10, 30, 6),

(6, 2, 'Veggie Wraps', 'Light lunch, ready in minutes.',
'4 tortillas
1 cup shredded lettuce
1 cucumber, sliced
2 tomatoes, sliced
1/2 cup hummus',
'Spread hummus on each tortilla.
Add vegetables.
Roll tightly and cut in half.',
'Lunch', 10, 5, 2),

(8, 2, 'Tomato Pasta', 'Simple pantry pasta for busy evenings.',
'250 g pasta
2 cups tomato sauce
2 cloves garlic
2 tbsp olive oil
1 tsp dried basil',
'Boil pasta until al dente.
Saute garlic in oil, add tomato sauce and basil.
Toss pasta with the sauce and serve.',
'Dinner', 5, 20, 4);

-- ------------------------------------------------------------
-- Recipes owned by jane_doe (user 3)
-- ------------------------------------------------------------
INSERT INTO recipes (recipe_id, user_id, title, description, ingredients, instructions, category, prep_minutes, cook_minutes, servings) VALUES
(4, 3, 'Avocado Toast', 'Creamy breakfast with a poached egg.',
'2 slices wholegrain bread
1 ripe avocado
1 tbsp lemon juice
2 eggs
Salt and pepper',
'Toast the bread.
Mash avocado with lemon juice, salt and pepper.
Poach the eggs.
Spread avocado on toast and top with eggs.',
'Breakfast', 5, 5, 2),

(5, 3, 'Lemon Salmon', 'Oven-baked salmon with fresh lemon.',
'2 salmon fillets
1 lemon, sliced
2 tbsp olive oil
1 tsp dried dill
Salt and pepper',
'Heat oven to 200 C.
Place salmon on a tray, add lemon and oil.
Season with dill, salt and pepper.
Bake 18-20 minutes.',
'Dinner', 10, 20, 2),

(7, 3, 'Banana Oat Pancakes', 'Fluffy pancakes without refined flour.',
'1 cup rolled oats
1 ripe banana
2 eggs
1/2 cup milk
1 tsp baking powder',
'Blend oats, banana, eggs, milk and baking powder.
Rest the batter 5 minutes.
Cook small pancakes in a hot pan until golden.',
'Breakfast', 10, 15, 4),

(9, 3, 'Quinoa Salad', 'Fresh lunch bowl that travels well.',
'1 cup cooked quinoa
1 cup cherry tomatoes
1 cucumber, diced
1/2 cup chickpeas
2 tbsp olive oil
1 tbsp lemon juice',
'Cook the quinoa and let it cool.
Chop tomatoes and cucumber.
Mix everything with oil and lemon juice.',
'Lunch', 15, 15, 4);

-- Additional recipes for the seeded meal plans
INSERT INTO recipes (recipe_id, user_id, title, description, ingredients, instructions, category, prep_minutes, cook_minutes, servings) VALUES
(10, 2, 'Chickpea Curry', 'A warming curry served with rice.',
'1 can chickpeas
1 onion, diced
1 cup tomato sauce
1 tbsp curry powder
1 tbsp olive oil',
'Cook onion in oil until soft.
Stir in curry powder and tomato sauce.
Add chickpeas and simmer for 15 minutes.
Serve with rice.',
'Dinner', 10, 20, 4),

(11, 3, 'Berry Smoothie', 'A quick fruit smoothie for breakfast.',
'1 banana
1 cup mixed berries
1 cup milk
1/2 cup plain yogurt',
'Add all ingredients to a blender.
Blend until smooth and serve chilled.',
'Breakfast', 5, 0, 2),

(12, 1, 'Roasted Vegetable Bowl', 'A colourful bowl of roasted seasonal vegetables.',
'1 sweet potato, diced
1 red bell pepper, chopped
1 zucchini, sliced
1 tbsp olive oil
1/2 cup cooked quinoa',
'Heat oven to 200 C.
Toss vegetables with olive oil and roast for 25 minutes.
Serve over cooked quinoa.',
'Lunch', 10, 25, 2),

(13, 2, 'Apple Cinnamon Oatmeal', 'Warm oats with apple and cinnamon.',
'1 cup rolled oats
2 cups milk
1 apple, diced
1/2 tsp cinnamon
1 tsp honey',
'Simmer oats in milk until soft.
Stir in apple and cinnamon.
Drizzle with honey and serve.',
'Breakfast', 5, 10, 2);

-- ------------------------------------------------------------
-- Weekly meal plans and their items
-- ------------------------------------------------------------
INSERT INTO meal_plans (plan_id, user_id, week_start, notes, created_at) VALUES
(1, 2, '2026-11-23', 'Prep lunches on Sunday. Keep dinners under 30 minutes.', '2026-11-18 08:20:00'),
(2, 3, '2026-11-23', 'Light dinners and quick breakfasts this week.',           '2026-11-19 17:45:00'),
(3, 2, '2026-11-30', 'Try a new curry this week.',                              '2026-11-23 09:00:00'),
(4, 3, '2026-11-30', 'Keep breakfast quick and fresh.',                         '2026-11-23 09:05:00'),
(5, 1, '2026-11-30', 'Admin demo plan with a balanced lunch.',                   '2026-11-23 09:10:00'),
(6, 2, '2026-12-07', 'Plan ahead for next week.',                               '2026-11-23 09:15:00');

INSERT INTO meal_plan_items (plan_id, recipe_id, day_of_week, meal_type, servings) VALUES
(1, 2, 'Monday',    'Breakfast', 2),
(1, 1, 'Monday',    'Dinner',    4),
(1, 6, 'Tuesday',   'Lunch',     2),
(1, 8, 'Wednesday', 'Dinner',    4),
(1, 3, 'Friday',    'Dinner',    6),
(2, 7, 'Monday',    'Breakfast', 4),
(2, 9, 'Tuesday',   'Lunch',     4),
(2, 5, 'Thursday',  'Dinner',    2),
(3, 10, 'Monday',   'Dinner',    4),
(4, 11, 'Tuesday', 'Breakfast', 2),
(5, 12, 'Wednesday', 'Lunch',   2),
(6, 13, 'Sunday',  'Breakfast', 2);
