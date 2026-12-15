
# 06 - Validation

## What I Learned

- The difference between client-side and server-side validation.
- How to use isset() and empty().
- How to remove whitespace using trim().
- How to check allowed values using in_array().
- How to validate numbers using filter_input().
- How to check whether a number is positive.
- How to store and display error messages.
- How to keep submitted values in a form.

## What Is Not Clear Yet

Nothing at the moment.

## Question

What does your PHP code do with this input?

## Answer

Even if the required attribute is removed from the HTML,
PHP still checks whether the company and role are empty.

If the status is changed to "hacked", the in_array()
function rejects it because it is not an allowed status.

PHP displays an error message next to each invalid field.

The other valid submitted values remain in the form.

The application is accepted only when the errors array
is empty.

This shows why server-side validation is necessary.
HTML validation alone is not enough.
