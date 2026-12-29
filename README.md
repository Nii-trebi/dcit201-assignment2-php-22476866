# DCIT 201 Assignment 2: PHP OOP

**Name:** Abraham Ashitei  
**Student ID:** 22476866  
**Public repository:** https://github.com/Nii-trebi/dcit201-assignment2-php--22476866-.git

Each question runs from its own folder. Use PHP 8.1 or newer.

## Run each question

```powershell
cd q1-encapsulation
php index.php
cd ..\q2-inheritance
php index.php
cd ..\q3-polymorphism
php index.php
cd ..\q4-abstraction
php index.php
```

Run each command from the assignment repository's root folder. Question 4 also saves `lab-scores.csv` and `lab-scores.md` under `q4-abstraction/output/`.

## Question 1 output

```text
Student: Abraham Ashitei (22476866)
Add DCIT 201 (82): true
Add DCIT 202 (76): true
Reject score above 100: false
Reject duplicate course: false
Reject bad course code: false
Course count: 2
Average: 79.00
DCIT 201 grade: A
DCIT 202 grade: B+
Missing course grade: N/A
Empty name rejected: Name cannot be empty.
Private scores access rejected: Cannot access private property StudentRecord::$scores
Readonly student ID change rejected: Cannot modify readonly property StudentRecord::$studentId
```

`private` controls access to a property: only methods inside `StudentRecord` can access `$scores`. `readonly` allows a property to be initialized once and then prevents reassignment. `$studentId` is public so callers can read it, and readonly so it cannot change. `$scores` is private so callers cannot bypass validation when adding marks.

## Question 2 output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2025-10-01
Fresh Milk 1L (FD-002) - GHS 18.50 | Expires: 2027-04-15
Campus Laptop (EL-010) - GHS 4500.00 | Warranty: 24 months
Student Smartphone (EL-021) - GHS 3200.00 | Warranty: 12 months | Storage: 256 GB
Rice expired on 2026-12-28: Yes
Milk expired on 2026-12-28: No
Phone after 10% discount: Student Smartphone (EL-021) - GHS 2880.00 | Warranty: 12 months | Storage: 256 GB
SmartPhone is a Product: Yes
SmartPhone parent class: ElectronicItem
```

`SmartPhone` can use `$this->name` because `Product::$name` is protected, which allows subclass access. It cannot access `$this->sku` because that property is private to `Product`; subclasses can call the public `getSku()` method instead.

`Product::getSku()` is final. Trying to override it produces an error similar to:

```text
Fatal error: Cannot override final method Product::getSku()
```

The exact error wording may vary by PHP version. `getSummary()` is not final because the child classes must extend the summary with their own details.

## Question 3 output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid mobile money number rejected: Phone number must be 10 digits starting with 0.
```

`checkout()` receives the `PaymentMethod` interface and calls `getName()` and `getFee()`. Each payment object supplies its own implementation, so checkout produces different names and fees without changing its code. To add a gift voucher, create a class implementing `PaymentMethod` and add it to the methods array. The existing `checkout()` function would not need changes.

## Question 4 output

```text
--- csv export ---
DCIT 201 Lab Scores
Student,Student ID,Score
Ama Mensah,22476866,84
Kojo Boateng,22476867,73
Esi Owusu,22476868,91
Records: 3 | Generated on 2026-12-28
Saved to: .../q4-abstraction/output/lab-scores.csv
--- md export ---
# DCIT 201 Lab Scores
| Student | Student ID | Score |
| --- | --- | --- |
| Ama Mensah | 22476866 | 84 |
| Kojo Boateng | 22476867 | 73 |
| Esi Owusu | 22476868 | 91 |
Records: 3 | Generated on 2026-12-28
Saved to: .../q4-abstraction/output/lab-scores.md
Abstract class instantiation rejected: Cannot instantiate abstract class ReportExporter
```

The saved paths begin with the local project location, so their full text differs by computer.

`export()` is final so every report follows the same steps: build a header, format each row, and add a footer. `formatHeader()` and `formatRow()` are abstract so each concrete exporter supplies its own CSV or Markdown formatting.

The `Exportable` interface defines what an exporter must do. The abstract `ReportExporter` shares the title, date, timestamp behavior, and export sequence while requiring subclasses to format the report. The `Timestampable` trait provides a reusable timestamp method without adding another parent class.

## AI use

I used ChatGPT to help draft and explain parts of this assignment, create example test programs, and prepare this README. I reviewed the code and used the explanations and command-line demos to understand how the classes and methods work.
