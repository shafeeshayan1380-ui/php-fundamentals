
# 07 - Several Pages with GET Parameters

## What I Learned

- How to send values using GET parameters.
- How to read parameters using $_GET.
- How to check parameters using isset().
- How to validate allowed values using in_array().
- How to redirect users using header().
- Why exit is necessary after a redirect.
- How to use urlencode() for URL parameters.
- How to pass selections between multiple pages.

## What Is Not Clear Yet

Nothing at the moment.

## Page Structure

- step1.php: Select a status.
- step2.php: Select a company with that status.
- step3.php: Display a summary of both selections.

## Question

What is the problem with this method after three pages?

## Answer

HTTP is stateless. PHP does not automatically remember
the selections made on previous pages.

Therefore, every page must receive all the necessary
values through GET parameters.

As the number of pages increases, the URLs become
longer and more complicated.

The user can also see and modify the parameters
directly in the URL.

Each page must validate the parameters before
using them.

PHP sessions would be a better solution for storing
selections across multiple pages.

## Example

First page:

    step1.php

Second page:

    step2.php?status=offer

Third page:

    step3.php?status=offer&company=CHECK24

If a required parameter is missing or invalid,
the user is redirected to step1.php.
