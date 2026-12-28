# DCIT 201 Assignment 2: Object-Oriented Programming Principles in PHP

- **Name:** Doe Benjamin Mawuenyegah
- **Student ID:** 22439113
- **Repository:** https://github.com/benjamindoe964/dcit201-assignment2-php-22439113

## How to run

You need PHP 8.1 or later, because the code uses `readonly` properties and enums. It was tested with PHP 8.4. Start each block from the top level of the repository.

Question 1:

```
cd q1-encapsulation
php index.php
```

Question 2:

```
cd q2-inheritance
php index.php
```

Question 3:

```
cd q3-polymorphism
php index.php
```

Question 4 (this also writes the two files in `q4-abstraction/output`):

```
cd q4-abstraction
php index.php
```

## Question 1: Encapsulation

### Output

```text
--- New record ---
ID: 10987654
Name: [Ama Mensah]
Courses: 0
Average with no scores: 0.00
--- Valid scores ---
DCIT 201    82.5  expected true   got true   OK
DCIT 203    74.0  expected true   got true   OK
MATH 223    58.0  expected true   got true   OK
UGRC 210     0.0  expected true   got true   OK
STAT 221   100.0  expected true   got true   OK
--- Rejected scores ---
DCIT 205   100.5  expected false  got false  OK
DCIT 205    -1.0  expected false  got false  OK
DCIT 201    90.0  expected false  got false  OK
dcit 205    70.0  expected false  got false  OK
DCIT205     70.0  expected false  got false  OK
DCIT 2055   70.0  expected false  got false  OK
--- Results ---
Courses: 5
DCIT 201 score: 82.5
Average: 62.90
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: D+
Grade for UGRC 210: F
Grade for DCIT 205: N/A
--- Grade boundaries ---
100 = A
80 = A
79.5 = B+
79 = B+
75 = B+
74 = B
70 = B
69 = C+
65 = C+
64 = C
60 = C
59 = D+
55 = D+
54 = D
50 = D
49 = E
45 = E
44 = F
0 = F
--- Names ---
Changed to: [Ama Serwaa Mensah]
Empty name caught: Name cannot be empty
Still: [Ama Serwaa Mensah]
--- Invalid records ---
ID 1098765 caught: Student ID must be exactly 8 digits
ID 109876543 caught: Student ID must be exactly 8 digits
ID 1098765A caught: Student ID must be exactly 8 digits
--- Protected data ---
Reading scores caught: Cannot access private property StudentRecord::$scores
Changing scores caught: Cannot access private property StudentRecord::$scores
Changing ID caught: Cannot modify readonly property StudentRecord::$studentId
ID is still: 10987654
```

### The difference between `private` and `readonly`

`private` controls **who** can use a property. Only code inside the same class can read or change it, but that code can change it as many times as it likes.

`readonly` controls **how many times** a property can be set. It gets a value once, inside the class, and after that nothing can change it, not even the class itself. It does not hide the value.

### Why `$studentId` is public and readonly while `$scores` is private

Other code needs to read the student ID, and reading it does no harm. The only danger is that it might be changed, and `readonly` prevents that, so no getter is needed.

`$scores` has to change each time a course is added, so it cannot be `readonly`. If it were public, any code could write `$record->scores['DCIT 201'] = 500;` and skip the checks on the course code, the score and duplicates. Because it is private, the only way to add a score is through `addScore()`, which makes those checks.

## Question 2: Inheritance

### Output

```text
--- Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-08-31
Fresh Milk 1L (FD-002) - GHS 28.50 | Expires: 2026-12-20
Electric Kettle (EL-001) - GHS 250.00 | Warranty: 12 months
Volta X1 (EL-002) - GHS 3200.00 | Warranty: 24 months | Storage: 128 GB
--- Expiry check on 2026-12-28 ---
Rice expired: No
Milk expired: Yes
Milk expired on its expiry date: No
--- 10% discount on the phone ---
Before: GHS 3200.00
After: GHS 2880.00
Volta X1 (EL-002) - GHS 2880.00 | Warranty: 24 months | Storage: 128 GB
SKU from the inherited getSku(): EL-002
--- A SmartPhone is a Product ---
instanceof ElectronicItem: Yes
instanceof Product: Yes
instanceof FoodItem: No
SmartPhone -> ElectronicItem -> Product
--- Rejected values ---
Discount -5 caught: Discount must be from 0 to 100 percent
Discount 120 caught: Discount must be from 0 to 100 percent
Date caught: Not a valid Y-m-d date: 31-12-2026
Date caught: Not a valid Y-m-d date: 2026-02-30
```

### Class hierarchy

```text
Product
|-- FoodItem
`-- ElectronicItem
    `-- SmartPhone
```

### Why `SmartPhone` can use `$this->name` but not `$this->sku`

`$name` is `protected` in `Product`, so it can be used in `Product` and in every class below it, including `SmartPhone`, which is two levels down. `$sku` is `private`, so only code written inside `Product` can use it.

A `SmartPhone` object still has a SKU stored in it, but its own code cannot see it. When a method in a separate copy of `SmartPhone` tried to print `$this->sku`, PHP gave this warning (the folder path is left out) and printed nothing for the value:

```text
Warning: Undefined property: SmartPhone::$sku in SmartPhone.php on line 30
```

`SmartPhone` gets the SKU by calling the public method `getSku()`, which it inherits from `Product`.

### Overriding `getSku()` in `FoodItem`

This method was added to `FoodItem` in a separate copy of the code:

```php
public function getSku(): string
{
    return 'FOOD';
}
```

PHP gave this error (the folder path is left out):

```text
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 43
```

`getSku()` is declared `final` in `Product`, so no subclass can replace it. PHP finds the problem when it loads the `FoodItem` class, before any line of `index.php` prints, so `try`/`catch` cannot catch it. `FoodItem` still inherits `getSku()` and can call it. This makes sense for a shop, because a product should not be able to report a false stock code.

## Question 3: Polymorphism

### Output

```text
--- Checkout ---
Amount: GHS 200.00 | MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending in 3456 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank Transfer (Campus Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
--- Networks ---
MTN Mobile Money (0201234567)
Telecel Mobile Money (0201234567)
AirtelTigo Mobile Money (0201234567)
--- Invalid mobile money numbers ---
024123456 caught: Phone number must be 10 digits starting with 0
02412345678 caught: Phone number must be 10 digits starting with 0
1241234567 caught: Phone number must be 10 digits starting with 0
02412E4567 caught: Phone number must be 10 digits starting with 0
```

### How `checkout()` gives a different result for each object

`checkout()` only knows that it has been given a `PaymentMethod`, so it knows the object has `getName()` and `getFee()`. It does not know or check the class. When it calls `$method->getFee($amount)`, PHP looks at the actual object while the program is running and uses that object's own version. For GHS 200, `MobileMoney` returns 1%, `CardPayment` returns 2.5%, `CashPayment` returns 0 and `BankTransfer` returns 3.50. The same lines of code therefore give four different results.

### Supporting a gift voucher

**To add:** one new class, `GiftVoucher`, that implements `PaymentMethod` with its own `getName()` and `getFee()`. Then create a `GiftVoucher` object where it is needed, for example in the array in `index.php`.

**No need to change:** `checkout()`, the `PaymentMethod` interface, or any of the four existing payment classes. If `checkout()` used `if` or `instanceof` to check the type, it would have to be edited for every new payment type.

## Question 4: Abstraction

### Output

```text
--- CSV ---
ID,Name,Lab 1,Lab 2
10987654,Ama Mensah,18,15.5
10987655,Kofi Boateng,12,17
10987656,"Asante, Yaw",20,19
10987657,Efua Owusu,9.5,14
Records: 4 | Generated on 2026-12-28
--- Markdown ---
# DCIT 201 Lab Scores

| ID | Name | Lab 1 | Lab 2 |
| --- | --- | --- | --- |
| 10987654 | Ama Mensah | 18 | 15.5 |
| 10987655 | Kofi Boateng | 12 | 17 |
| 10987656 | Asante, Yaw | 20 | 19 |
| 10987657 | Efua Owusu | 9.5 | 14 |

Records: 4 | Generated on 2026-12-28
--- Saved files ---
output/lab-scores.csv: OK
output/lab-scores.md: OK
--- Special characters ---
Name,Note
"Ama ""AJ"" Mensah",Late | excused
Records: 1 | Generated on 2026-12-28
# DCIT 201 Lab Scores

| Name | Note |
| --- | --- |
| Ama "AJ" Mensah | Late \| excused |

Records: 1 | Generated on 2026-12-28
--- Cases that should fail ---
ReportExporter caught: Cannot instantiate abstract class ReportExporter
Empty report caught: There are no rows to export
```

The saved files are [lab-scores.csv](q4-abstraction/output/lab-scores.csv) and [lab-scores.md](q4-abstraction/output/lab-scores.md).

### Why `export()` is final while `formatHeader()` and `formatRow()` are abstract

`export()` holds the steps that are the same for every report: header, then rows, then footer. It is `final` so that no subclass can change the order or leave out a step.

`formatHeader()` and `formatRow()` are the parts that differ. `ReportExporter` cannot know what a row looks like in CSV or Markdown, so it declares the methods without any code. Because they are `abstract`, every subclass that we want to create objects from must write them.

`formatFooter()` is in between. It has a normal version that `CsvExporter` uses as it is, and `MarkdownExporter` overrides it only to add a blank line after the table.

### The interface, the abstract class and the trait

| | Role in this solution | Has code? | Can objects be made from it? |
| --- | --- | --- | --- |
| Interface `Exportable` | Says **what** an exporter can do: `export()` and `getFileExtension()`. `saveReport()` depends only on this, so it works with any exporter. | No | No |
| Abstract class `ReportExporter` | Holds what all reports **share**: the title, the date, `export()` and the footer. It leaves the formatting to its subclasses. | Some | No |
| Trait `Timestampable` | A small piece of **reusable code**, `stamp()`, that is copied into the class that uses it. It is not a type, so it cannot be used as a parameter type. | Yes | No |

A class can extend only one class, but it can implement many interfaces and use many traits. An unrelated class, such as an invoice, could use `Timestampable` without being a report.

## AI use statement

I used an AI tool, Claude Code by Anthropic.I wrote the PHP classes and forwarded it together with the assignment sheet, i wrote the test programs and it helped with this README, including the answers above. It also ran the programs to get the output and the PHP errors shown here.
