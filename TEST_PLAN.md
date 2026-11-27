# Test Plan

Use a clean browser session and run `database/schema.sql` followed by `database/seed.sql` before testing.

| ID | Area | Test | Steps | Expected result |
|---|---|---|---|---|
| TC01 | Registration happy | Gmail registration | Register with 3+ character username, valid Gmail and matching 8+ password | Account created; redirect to login |
| TC02 | Registration failure | Non-Gmail email | Submit `student@example.com` | Validation error; no account created |
| TC03 | Registration failure | Duplicate Gmail | Register again with `botest@gmail.com` | Duplicate-email error |
| TC04 | Login happy | Valid credentials | Log in as `botest@gmail.com` / `Student123!` | Dashboard displayed |
| TC05 | Login failure | Wrong password | Submit valid Gmail with wrong password | Incorrect credentials error |
| TC06 | Recipe CRUD | Create/update/delete recipe | Create, edit and delete a recipe owned by logged-in user | Three operations persist correctly |
| TC07 | Recipe authorization | Other user's recipe | Change recipe ID in URL of a different owner | 404/not found; no unauthorized edit |
| TC08 | Meal-plan CRUD | Create/update/delete plan | Create, edit and delete a weekly plan | Plan changes persist and items are cascaded/deleted |
| TC09 | Plan-item CRUD | Add/change/remove meal | Add recipe, change day/meal/servings, remove item | Each operation updates the plan |
| TC10 | Shopping list | Generated list | Add two meals and open plan | Shopping list is generated from ingredients |
| TC11 | JSON search | Live Fetch search | Type recipe title in recipes page live search | Matching JSON results appear without page reload |
| TC12 | CSRF | Missing token | POST a state-changing form without `csrf_token` | Request rejected with 403 |
| TC13 | XSS | Script in text field | Enter `<script>alert(1)</script>` into recipe title/description | Text is escaped and script does not execute |
| TC14 | Authorization | Guest route | Open `/recipes` while logged out | Redirect to `/login` |
| TC15 | Admin role | Regular-user admin route | Log in as member and open `/admin` | 403 access denied |
| TC16 | Admin happy | Delete recipe/user | Log in as admin and delete a non-current account or recipe | Resource deleted; confirmation shown |
| TC17 | Server validation | Invalid servings/day | Submit servings `0` or invalid day | Validation error; no database insert |
| TC18 | Database constraints | Duplicate week plan | Create two plans for the same user and week | Database/application rejects duplicate week |
| TC19 | Database constraints | Non-Gmail direct insert | Insert an account with `student@example.com` | Database CHECK constraint rejects it |
| TC20 | Password security | Seed password check | Inspect database and log in | Password column contains bcrypt hash, never plain text |
