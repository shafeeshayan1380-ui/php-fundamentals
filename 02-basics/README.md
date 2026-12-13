
# 02 - Variables, Strings and Comparisons

## What I Learned

- How to declare and assign values to variables.
- The basic PHP types: int, float, string and bool.
- The difference between single and double quotes.
- How to use variables inside strings.
- How to concatenate strings using the dot operator.
- How to use escape characters.
- How to inspect values using var_dump().
- The difference between loose and strict comparisons.
- How PHP and JavaScript handle type conversion differently.

## What Is Not Clear Yet

I need more practice with automatic type conversion
in loose comparisons.

## Question

Which predictions were wrong?
Which comparisons give a different result in JavaScript?

## Answer

My predictions for comparisons 3, 4 and 5 were wrong.

| Comparison | Prediction | PHP | JavaScript |
|------------|------------|-----|------------|
| `0 == "0"` | true | true | true |
| `"1" === 1` | false | false | false |
| `"10" == "010"` | false | true | false |
| `0 == ""` | true | false | true |
| `true == "false"` | false | true | false |
| `5 === 5` | true | true | true |

Comparisons 3, 4 and 5 give different results
in PHP 8 and JavaScript.

PHP and JavaScript have different rules for
automatic type conversion when using ==.

Strict comparisons using === do not perform
automatic type conversion.
