# dcit201-assignment1-php--22459521-

# DCIT 201 Assignment 2: OOP Principles in PHP

- **Name: Fred Opoku-Asare**
- **Student ID: 22459521**
- **Repository: https://github.com/kojopokuasare-cmyk/dcit201-assignment2-php-22459521**


## Question 1: Encapsulation

### How to run

```
php q1-encapsulation/index.php
```

### Output

```text
Record: 12345678 - Ama Mensah
Average with no scores: 0
DCIT 201 = 85: added
MATH 223 = 72.5: added
STAT 221 = 44: added
UGRC 210 = 105: rejected
UGRC 210 = -1: rejected
DCIT 201 again: rejected
dcit201 (bad code): rejected
Score for DCIT 201: 85
Courses: 3
Average: 67.17
Grade for DCIT 201: A
Grade for MATH 223: B
Grade for STAT 221: F
Grade for UGRC 210: N/A
Bad ID: Student ID must be exactly 8 digits.
Empty name: Name cannot be empty.
Outside access: Cannot access private property StudentRecord::$scores
Change ID: Cannot modify readonly property StudentRecord::$studentId
```

### In your README

`private` controls **who can access** a property: only code inside the class can read or change it. `readonly` controls **how often it can be written**: it is set once, from inside the class, and can never be changed after that.

`$studentId` is `public readonly` because other code needs to read the ID, but nobody should change it. `$scores` is `private` because it does change (scores are added), but only through `addScore()`, which checks the course code, the range and duplicates. If `$scores` were public, any code could put invalid data in it.

## Question 2: Inheritance

### How to run

```
php q2-inheritance/index.php
```

### Output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-12-01
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2000.00 | Warranty: 24 months | Storage: 128 GB
FD-001 expired? No
FD-002 expired? Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 24 months | Storage: 128 GB
New price: 1800
SmartPhone instanceof Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
Bad discount: Discount must be from 0 to 100.
Bad date: Expiry date must be in Y-m-d format.
```

### In your README

`$name` is `protected`, so `Product` and all classes that inherit from it, including `SmartPhone`, can use `$this->name`. `$sku` is `private`, so only code written inside `Product` can use it. A child class reads it through `getSku()`.

Trying to override `getSku()` in `FoodItem` gives:

```
Fatal error: Cannot override final method Product::getSku() in q2-inheritance/FoodItem.php on line 23
```

`getSku()` is declared `final`, which means no subclass may redefine it. PHP stops when it loads the class, before the program runs.

## Question 3: Polymorphism

### How to run

```
php q3-polymorphism/index.php
```

### Output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0244123456) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total of all fees: GHS 10.50
Rejected 244123456: Phone number must be 10 digits starting with 0.
Rejected 1244123456: Phone number must be 10 digits starting with 0.
Rejected 02441234AB: Phone number must be 10 digits starting with 0.
```

### In your README

`checkout()` accepts any object that implements `PaymentMethod` and calls `getName()` and `getFee()` on it. Each class has its own version of those methods, and PHP runs the version belonging to the object passed in. So the same code gives different results.

To support a gift voucher, I would add a new class, for example `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`, then create an object of it where needed. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

### How to run

```
php q4-abstraction/index.php
```

### Output

```text
Student ID,Name,Score
11111111,Ama Mensah,85
22222222,Kofi Boateng,72
33333333,Esi Owusu,91
Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.csv

# DCIT 201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 11111111 | Ama Mensah | 85 |
| 22222222 | Kofi Boateng | 72 |
| 33333333 | Esi Owusu | 91 |

Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.md

Error: Cannot instantiate abstract class ReportExporter
Empty export: There are no rows to export.
```

### In your README

`export()` is `final` because the order of steps (header, rows, footer) must be the same for every report, so subclasses must not change it. `formatHeader()` and `formatRow()` are `abstract` because their formatting differs for CSV and Markdown, so each subclass must write its own.

- **Interface (`Exportable`)**: a contract that says what an exporter can do. `saveReport()` depends only on this.
- **Abstract class (`ReportExporter`)**: holds the shared data and steps, and leaves the formatting to subclasses. It cannot be instantiated.
- **Trait (`Timestampable`)**: a reusable method, `stamp()`, that can be added to any class without inheritance.


  *I used AI tools to review the code to make sure it has no issues.*
