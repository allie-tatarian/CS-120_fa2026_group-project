# TabSplit

A web app for splitting group trip expenses across currencies.

## Setup

1. Create the database by running sql/schema.sql in MySQL
2. Edit includes/db_connect.php with your MySQL host/user/password.
3. Serve the project with PHP
4. Visit index.php in a browser.

## Pages

- index.php - landing page
- signup.php / login.php / logout.php - account creation and sessions
- dashboard.php - list of the logged-in user's trips
- create_trip.php - start a new trip and invite existing users by email
- trip.php - trip overview: expenses, split settings, balances, and settle-up suggestions
- set_split.php - saves each member's contribution percentage (must total 100%), or resets to an even split
- add_purchase.php - log an expense, converted to the group's home currency via the ExchangeRate-API

## Notes

- Currency conversion uses the free [ExchangeRate-API](https://www.exchangerate-api.com/) open endpoint (no key needed).
- Passwords are hashed with password_hash()/password_verify().
- calculate_balances() and simplify_debts() in includes/functions.php compute who owes who.
