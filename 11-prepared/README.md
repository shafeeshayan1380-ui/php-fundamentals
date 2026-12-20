
# 11 - SQL Injection and Prepared Statements

## What I Learned

- Why putting user input directly into SQL is dangerous.
- What SQL injection is.
- How to use prepared statements.
- How to use placeholders with prepare().
- How to bind variables using bind_param().
- The meaning of the types s, i and d.
- How to execute prepared statements using execute().
- How to retrieve SELECT results using get_result().
- How to use prepared statements for SELECT, INSERT
  and DELETE.
- The difference between htmlspecialchars() and
  prepared statements.

## What Is Not Clear Yet

Nothing at the moment.

## Question

What did the search return in step 4, and why?
What did it return in step 6?

## Answer

In step 4, the vulnerable SQL query returned all
applications because the user input changed the SQL
condition.

The condition '1'='1' was always true.

In step 6, the prepared statement returned no
applications because the input was treated as an
ordinary string rather than executable SQL.

Prepared statements separate SQL commands from
user-provided values.

## Database

The application uses the tracker database and the
applications table from Section 10.

## Security

Prepared statements help prevent SQL injection.

The htmlspecialchars() function protects output
against HTML injection and XSS in the HTML text context.

Both techniques are necessary because they solve
different security problems.
