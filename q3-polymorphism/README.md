# Question 3: Polymorphism

Run from this folder with `php index.php` (PHP 8.1 or newer is required for the backed enum).

`checkout()` works through the `PaymentMethod` interface. Each object implements `getName()` and `getFee()`, so the same checkout code receives the right name and fee from the actual payment object at run time. `checkout()` does not need to identify the object's class.

To add a gift voucher, add a `GiftVoucher` class that implements `PaymentMethod` and defines `getName()` and `getFee()`, then put an instance in the methods array. The existing `checkout()` function would not need to change.
