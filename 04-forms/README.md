
# 04 - Forms, GET and POST

## What I Learned

- How to create HTML forms using action and method.
- How to send form data using GET and POST.
- How to access submitted values using $_GET and $_POST.
- How to use the $_SERVER superglobal.
- How to check the HTTP request method using REQUEST_METHOD.
- How to use isset() to prevent undefined array key warnings.
- How to process a form using a separate PHP file.
- How to display and process a form in the same PHP file.
- How to inspect submitted data in the Network tab.
- Why HTTP is a stateless protocol.
- How to escape user-provided data using htmlspecialchars().

## What Is Not Clear Yet

Nothing at the moment.

## Questions

1. Where does the Network tab show the values for GET?
2. Where does it show the values for POST?
3. When do you use GET, and when do you use POST?

## Answers

### GET

The GET values are displayed under Query String Parameters
in the Payload tab of the browser's Network panel.

They are also visible in the request URL.

### POST

The POST values are displayed under Form Data
in the Payload tab of the Network panel.

The submitted values are transmitted in the HTTP request body.

### When to Use GET and POST

GET should be used to retrieve information, for example
when searching, filtering or displaying applications.

POST should be used to submit information for processing
or to perform operations that change application data,
for example when adding a new application.

POST does not automatically encrypt submitted data.
HTTPS is required for encrypted transmission.

## Opening handler.php Directly

When handler.php is opened without submitting the form,
the expected GET parameters do not exist.

Accessing missing array keys directly can cause warnings.

Using isset() allows us to check whether the parameters
exist before accessing their values.

HTTP is stateless, so the server cannot assume that
the user previously visited the form page.
