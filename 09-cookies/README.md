
# 09 - Cookies and Sessions

## What I Learned

- How to create a cookie using setcookie().
- How to read cookies using $_COOKIE.
- How to set an expiration date for a cookie.
- How to remember a selected form value.
- The difference between cookies and sessions.
- Why cookie values cannot be trusted.
- How to validate cookie values using in_array().
- How to modify cookies using browser DevTools.

## What Is Not Clear Yet

Nothing at the moment.

## Question

Which value could you change?

What does that mean for the data that you put
in a cookie?

## Answer

I could change the cookie value from "offer"
to "hacked" using browser DevTools.

However, I could not directly change the session
value because session data is stored on the server.

The cookie is stored in the browser and can
be modified by the user.

Therefore, cookie values cannot be trusted
automatically and must be validated before use.

The PHP code rejects the value "hacked" because
it is not included in the allowed statuses.

The session value remains unchanged.

## Cookie Expiration

The cookie expires after seven days.

    time() + 7 * 24 * 60 * 60

## Conclusion

Cookies are useful for storing non-sensitive
user preferences.

Sensitive information and permission decisions
should be handled on the server.
