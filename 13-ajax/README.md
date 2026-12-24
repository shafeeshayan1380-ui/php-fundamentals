
# 13. AJAX with XMLHttpRequest

## What I learned

- How synchronous and asynchronous requests work.
- How to send HTTP requests using XMLHttpRequest.
- How to use open(), send(), onload and responseText.
- How to check HTTP status codes.
- How to read form values using JavaScript.
- How to use encodeURIComponent() for URL parameters.
- How to parse JSON responses using JSON.parse().
- How to update a table without reloading the page.
- How to save applications using prepared statements.
- The difference between textContent and innerHTML.

## What is not clear to me yet

Nothing


## How to run

Start Apache and MySQL in XAMPP.

Open:

http://localhost/php-fundamentals/13-ajax/index.html

## Answer to the question

When I enter <b>Test</b> as the company, textContent
displays the entire string as plain text, including the tags.

innerHTML would interpret the tags as HTML and display
the word Test in bold.

Using textContent for untrusted data helps prevent
cross-site scripting (XSS).

## Note

GET is used to save applications in this exercise because
the task requires testing the API with URL parameters.

In a real application, POST should be used to create
new database records.
