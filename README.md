# Stringer

A lightweight and versatile PHP string manipulation library designed to simplify common text transformations and formatting operations. It provides a clean and intuitive API for working with strings, including capitalization, title casing, word formatting, case conversion, and other useful string utilities. Built with simplicity, consistency, and reusability in mind, it offers a collection of practical helpers that make everyday string operations easier across PHP applications.

> **Note:** The library currently supports English. Support for additional languages is planned and will be introduced in future releases.

## Installation

```
composer require agashe/stringer
```

## Documentation

The following section provides an overview of all available methods, including their descriptions, parameters, return values, and usage examples, to help you understand and make the most of the library's capabilities.

### capitalize()

Converts the first character of the text to uppercase while preserving
the remaining characters.

**Parameters**

-   `$text` (`string`): The text to capitalize.

**Returns**

-   `string`: The capitalized text.

**Example**

``` php
$result = $stringer->capitalize('hello world');

// Hello world
```

### lowerize()

Converts all characters in the text to lowercase.

**Parameters**

-   `$text` (`string`): The text to convert.

**Returns**

-   `string`: The lowercase text.

**Example**

``` php
$result = $stringer->lowerize('Hello WORLD');

// hello world
```

### titleize()

Converts the text into title case, capitalizing the first character of
each word.

**Parameters**

-   `$text` (`string`): The text to convert.

**Returns**

-   `string`: The title-cased text.

**Example**

``` php
$result = $stringer->titleize('hello world from php');

// Hello World From Php
```

### snakeize()

Converts the text into snake case, separating words with underscores and
using lowercase characters.

**Parameters**

-   `$text` (`string`): The text to convert.

**Returns**

-   `string`: The snake-cased text.

**Example**

``` php
$result = $stringer->snakeize('HelloWorld Example');

// hello_world_example
```

### kebabize()

Converts the text into kebab case, separating words with hyphens and
using lowercase characters.

**Parameters**

-   `$text` (`string`): The text to convert.

**Returns**

-   `string`: The kebab-cased text.

**Example**

``` php
$result = $stringer->kebabize('HelloWorld Example');

// hello-world-example
```

### camelize()

Converts the text into camel case, capitalizing the first character of
each word except the first one, which remains lowercase.

**Parameters**

-   `$text` (`string`): The text to convert.

**Returns**

-   `string`: The camel-cased text.

**Example**

``` php
$result = $stringer->camelize('hello_world example');

// helloWorldExample
```

### pascalize()

Converts the text into Pascal case, capitalizing the first character of
every word and removing word separators.

**Parameters**

-   `$text` (`string`): The text to convert.

**Returns**

-   `string`: The Pascal-cased text.

**Example**

``` php
$result = $stringer->pascalize('hello_world example');

// HelloWorldExample
```

### unpascalize()

Converts Pascal-cased text into a regular word-separated format,
inserting spaces between words.

**Parameters**

-   `$text` (`string`): The text to convert.

**Returns**

-   `string`: The converted text.

**Example**

``` php
$result = $stringer->unpascalize('HelloWorldExample');

// Hello World Example
```

### classilize()

Converts the text into a class-name format using Pascal case and
removing word separators.

**Parameters**

-   `$text` (`string`): The text to convert.

**Returns**

-   `string`: The class-formatted text.

**Example**

``` php
$result = $stringer->classilize('user_controller');

// UserController
```

### urlize()

Converts the text into a URL-friendly format by normalizing characters
and replacing word separators with hyphens.

**Parameters**

-   `$text` (`string`): The text to convert.

**Returns**

-   `string`: The URL-friendly text.

**Example**

``` php
$result = $stringer->urlize('Hello World! Welcome to PHP');

// hello-world-welcome-to-php
```

### tableize()

Converts the text into a SQL table-name format, typically using
lowercase snake case.

**Parameters**

-   `$text` (`string`): The text to convert.

**Returns**

-   `string`: The table-formatted text.

**Example**

``` php
$result = $stringer->tableize('UserProfile');

// user_profile
```

### singularize()

Converts a plural word into its singular form using English inflection
rules, including irregular word mappings.

**Parameters**

-   `$text` (`string`): The word to convert.

**Returns**

-   `string`: The singular form of the word.

**Example**

``` php
$result = $stringer->singularize('users');

// user
```

Additional examples:

``` php
$stringer->singularize('categories'); // category
$stringer->singularize('children');   // child
$stringer->singularize('mice');       // mouse
```

### pluralize()

Converts a singular word into its plural form using English inflection
rules, including irregular word mappings.

**Parameters**

-   `$text` (`string`): The word to convert.

**Returns**

-   `string`: The plural form of the word.

**Example**

``` php
$result = $stringer->pluralize('user');

// users
```

Additional examples:

``` php
$stringer->pluralize('category'); // categories
$stringer->pluralize('child');    // children
$stringer->pluralize('mouse');    // mice
```
### Custom Separators

By default, the library recognizes the following characters as word separators: spaces, tabs, newlines, form feeds, vertical tabs, underscores, and hyphens.

You can customize the separators to suit your needs by extending the library and overriding the $separators property with your own set of characters.

```php
protected string $separators = " \t\r\n\f\v_-";
```

## License
(Stringer) released under the terms of the MIT license.
