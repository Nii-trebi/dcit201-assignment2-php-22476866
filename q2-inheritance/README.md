# Question 2: Inheritance

Run from this folder with `php index.php` (PHP 8.1 or newer is required for typed properties and constructor property promotion).

`SmartPhone` can use `$this->name` because `name` is `protected` in `Product`, which makes it accessible to subclasses. It cannot use `$this->sku` because `sku` is `private`; only `Product` can access that field. Subclasses use the public `getSku()` method instead.

`Product::getSku()` is final, so a subclass cannot replace it. A representative PHP error for the intentionally invalid `InvalidSkuOverrideExample.php` is:

```text
Fatal error: Cannot override final method Product::getSku()
```

That example file is not included by `index.php`, so the normal demonstration runs successfully. `getSummary()` remains overridable so each product subclass can add its own details.
