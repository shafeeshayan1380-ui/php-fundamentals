
# 08 - Sessions

## What I Learned

- How to start a PHP session using session_start().
- How to store values in $_SESSION.
- How to read values from $_SESSION.
- How to share data between multiple pages.
- What a session ID is.
- What the PHPSESSID cookie is.
- Where session data is stored.
- How to use session_unset() and session_destroy().
- How to inspect and delete cookies in DevTools.

## What Is Not Clear Yet

Nothing at the moment.

## Page Structure

- step1.php: Select a status.
- step2.php: Store the status and select a company.
- step3.php: Store the company and display the summary.
- reset.php: Clear the session and redirect to step1.php.

## Question

What happened, and why?

## Answer

After deleting the PHPSESSID cookie and reloading
step3.php, the browser could no longer send the
original session ID to the server.

PHP created a new empty session.

The status and company were no longer available
in the current session.

Therefore, the isset() condition failed and the
user was redirected to step1.php.

The previous session data may still exist on the
server, but the browser no longer has the session
ID needed to access it.

## Conclusion

Sessions allow PHP to remember data between
multiple requests.

The session data is stored on the server.

The browser normally stores only the session ID
in the PHPSESSID cookie.

Unlike GET parameters, session values do not
need to be passed through the URL.
