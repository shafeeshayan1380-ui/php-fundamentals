
# 03 - Arrays and foreach

## What I Learned

- How to create indexed arrays.
- How to append elements using empty square brackets.
- How to replace existing array elements by their index.
- How PHP handles sparse array indexes.
- How to count array elements using count().
- How to iterate over arrays using foreach.
- How to create and access associative arrays.
- How to iterate over keys and values.
- How to create an array of associative arrays.
- How to generate HTML table rows dynamically.
- How to separate PHP logic from the HTML template.

## What Is Not Clear Yet

Nothing at the moment.

## Question

Which index did "c" get?
What does count($a) return?

## Answer

The element "c" received index 6 because PHP
automatically assigns the next integer index after
the highest existing integer index in this example.

The count($a) function returns 3 because the array
contains three elements.

Missing indexes are not counted as elements.

## Example

    $a = [0 => "a", 5 => "b"];
    $a[] = "c";

The resulting array contains:

- Index 0: "a"
- Index 5: "b"
- Index 6: "c"

The number of elements is 3.
