
# 05 - Escape Output

## What I Learned

- What raw user input is.
- How browsers interpret HTML tags.
- What Cross-site Scripting (XSS) is.
- Why displaying untrusted input can be dangerous.
- How htmlspecialchars() converts special HTML
  characters into HTML entities.
- How to prevent XSS when displaying user input
  in an HTML text context.
- Why every user-provided output value should be escaped.
- The difference between raw input and escaped output.

## What Is Not Clear Yet

Nothing at the moment.

## Question

What does "View page source" show before the change,
and what does it show after the change?

## Answer

Before escaping, the page source contains the original
user input as raw HTML.

The browser interprets HTML tags as markup and may
execute JavaScript inside script tags.

After using htmlspecialchars(), special HTML characters
are converted into HTML entities.

The browser displays the input as ordinary text instead
of interpreting it as HTML or executing JavaScript.

## Test 1 - HTML Input

Input:

    <b>Google</b>

Page source before escaping:

    <p>Company: <b>Google</b></p>

Page source after escaping:

    <p>Company: &lt;b&gt;Google&lt;/b&gt;</p>

Before escaping, Google appears in bold.

After escaping, the HTML tags are displayed as text.

## Test 2 - JavaScript Input

Input:

    <script>alert("hi")</script>

Page source before escaping:

    <p>Company: <script>alert("hi")</script></p>

Page source after escaping:

    <p>Company: &lt;script&gt;alert(&quot;hi&quot;)&lt;/script&gt;</p>

Before escaping, the browser executes the JavaScript
and displays an alert.

After escaping, the script is displayed as ordinary
text and is not executed.

## Conclusion

User-provided values should be escaped before they
are displayed in HTML.

The htmlspecialchars() function helps prevent XSS
in HTML text output by converting special characters
into HTML entities.
