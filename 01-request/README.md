
# 01 - How a PHP Page Runs

## What I Learned

- The browser sends an HTTP request to the server.
- PHP code is executed on the server.
- The server sends the generated HTML to the browser.
- PHP code can be embedded inside HTML using PHP tags.
- The echo statement is used to output values.
- The date() function displays the current date and time.
- Reloading the page causes the PHP code to run again.

## What Is Not Clear Yet

Nothing at the moment.

## Question

Compare the result of "View page source" with your file.
Then double-click the file in Finder or Explorer.
What do you see, and why?

## Answer

When I view the page source, I only see the generated HTML
with the current date and time, not the original PHP code.

When I open the PHP file directly from the disk,
the PHP code is not executed because no PHP server
processes the file.

The browser cannot execute PHP code by itself.
PHP must be executed by a PHP interpreter.
