
# 10 - Database Access with MySQLi

## What I Learned

- How to create a database and a table using phpMyAdmin.
- How to connect to MySQL using MySQLi.
- How to check whether a database connection failed.
- How to set the connection charset to utf8mb4.
- How to create a helper function for the connection.
- How to execute SQL queries.
- How to retrieve database rows using mysqli_fetch_assoc().
- How to use a while loop to display database records.
- How to insert and delete records.
- How to use prepared statements with submitted values.
- How to handle database errors.

## What Is Not Clear Yet

Nothing at the moment.

## Database

Database name: tracker

Table name: applications

The table contains the following fields:

- id
- company
- role
- status
- appliedDate
- link
- salary

## Files

- db.php: Creates and returns the database connection.
- index.php: Displays, inserts and deletes applications.

## How to Run

1. Start Apache and MySQL in XAMPP.
2. Create the tracker database in phpMyAdmin.
3. Create and populate the applications table.
4. Open:

   http://localhost/php-fundamentals/10-database/index.php

## Question

What does the user see when MySQL is not available?

What should the user see?

## Answer

When MySQL is not available, PHP cannot establish
a connection to the database.

Without proper error handling, the user may see
a technical error message, a blank page or an
HTTP 500 error.

The application should display a friendly message:

    Database is unavailable. Please try again later.

Technical error details should be logged on the
server instead of being displayed to the user.

## Conclusion

MySQL allows us to store application data permanently.

SELECT retrieves records, INSERT creates records
and DELETE removes records.

Database connections and queries should always
be checked for errors.
