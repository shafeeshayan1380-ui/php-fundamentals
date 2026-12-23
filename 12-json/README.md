
# 12. JSON and XML

## What I learned

- How to convert PHP arrays into JSON using json_encode().
- How to create a PHP file that returns JSON instead of HTML.
- How to set the Content-Type response header.
- How to retrieve database rows and return them as JSON.
- How JSON.parse() converts a JSON string into a JavaScript object.
- The differences between JSON and XML.

## What is not clear to me yet

I would like to learn how JavaScript can request JSON data
from a PHP API without reloading the page.

## How to run

Start Apache and MySQL in XAMPP.

Open:

http://localhost/php-fundamentals/12-json/api/applications.php

## Content-Type

The expected Content-Type of the response is application/json.

This can be checked in the Network tab of Chrome DevTools.

## JSON example

```json
{
    "company": "Google",
    "role": "Software Developer",
    "status": "applied",
    "appliedDate": "2026-12-01",
    "link": "https://careers.google.com",
    "salary": 3500
}
```

## XML example

```xml
<application>
    <company>Google</company>
    <role>Software Developer</role>
    <status>applied</status>
    <appliedDate>2026-12-01</appliedDate>
    <link>https://careers.google.com</link>
    <salary>3500</salary>
</application>
```

## Answer to the question

JSON uses key-value pairs, arrays and objects, while XML
uses opening and closing tags.

JSON is usually shorter because it does not require
closing tags for each value.

JSON also supports native data types such as numbers,
strings, booleans and null.
