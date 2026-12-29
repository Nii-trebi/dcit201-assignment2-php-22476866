# Question 1: Encapsulation

Run from this folder with `php index.php` (PHP 8.1 or newer is required for readonly properties and match expressions).

## Private and readonly

`private` controls visibility: `$scores` can only be accessed by methods inside `StudentRecord`. `readonly` allows a property to be initialized once, then prevents reassignment. The promoted `$studentId` is public so callers can read the ID directly, and readonly so it cannot be changed after creation. `$scores` is private because callers must not bypass `addScore()` validation or alter stored marks directly.

The `index.php` test intentionally attempts both forbidden operations and catches the resulting errors.
