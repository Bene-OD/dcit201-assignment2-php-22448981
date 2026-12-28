# DCIT 201 Assignment 2 - PHP

- Full name: Bene Oduro
- Student ID: 22448981
- Public repository: https://github.com/Bene-OD/dcit201-assignment2-php-22448981

## Run

From the repository root:

```text
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

Each program can also be run from its own folder with `php index.php`.

## Question 1 answers

`private` and `readonly` control different things. `private` restricts access to the declaring class (and its class scope), while `readonly` prevents a property from being assigned after initialization. A property can be `private` and readonly, but readonly concerns immutability and visibility concerns who can access it.

`$studentId` is public and readonly so a user or test program can read the identifier directly while it remains fixed after construction. `$scores` is private because it is internal student-record state and must only be changed through validated methods such as `addScore()`.

## Question 1 output

```text
Student: Bene Oduro (22448981)
DCIT 201: added
MATH 121: added
STAT 112: added
Score above 100: rejected
Duplicate DCIT 201: rejected
Bad course code: rejected
Average: 75.5
DCIT 201 grade: A
MATH 121 grade: B+
STAT 112 grade: C+
Unknown course grade: N/A
Empty name rejected: Name cannot be empty.
Private scores access rejected: Cannot access private property StudentRecord::$scores
Student ID change rejected: Cannot modify readonly property StudentRecord::$studentId
```

## Question 2 answers

A `SmartPhone` can use `$this->name` because `name` is `protected` in `Product`, so inherited classes may access it. It cannot use `$this->sku` because `sku` is `private` in `Product`; private members belong only to `Product` and are not inherited for direct access. `SmartPhone` can obtain the SKU only through `getSku()`.

An attempted override in `FoodItem`:

```php
class FoodItem extends Product
{
    public function getSku(): string
    {
        return 'override';
    }
}
```

The PHP error is:

```text
PHP Fatal error: Cannot override final method Product::getSku() in ... on line ...
```

It is an error because `getSku()` is declared `final` in `Product`, and `final` methods cannot be overridden by subclasses. This is useful for preserving a single, consistent SKU accessor.

## Question 2 output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expiry: 2025-01-01
Fresh Milk (FD-002) - GHS 25.00 - Expiry: 2027-12-31
Laptop (EL-001) - GHS 4500.00 - Warranty: 24 months
SmartPhone X (EL-002) - GHS 3000.00 - Warranty: 12 months - Storage: 256 GB
Expired rice (2026-12-28): yes
Fresh milk (2026-12-28): no
Phone after 10% discount: SmartPhone X (EL-002) - GHS 2700.00 - Warranty: 12 months - Storage: 256 GB
SmartPhone is Product: yes
SmartPhone parent: ElectronicItem
```

## Question 3 answers

`checkout()` accepts the `PaymentMethod` interface rather than a concrete payment class. Each object implements `getName()` and `getFee()` according to its own behavior. PHP dispatches those calls to the object's implementation (dynamic/polymorphic dispatch), so unchanged `checkout()` code produces different names and fees.

To support a gift voucher, add a new class that implements `PaymentMethod` and supplies `getName()` and `getFee()`. `checkout()` and its `PaymentMethod` parameter would not need to change; the new object could be placed in the existing payment array or passed directly.

## Question 3 output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid mobile money number rejected: Mobile money phone must be 10 digits starting with 0.
```

## Question 4 answers

`export()` is `final` so every exporter follows the same enforced template: header, rows, footer. Subclasses may customize only the formatting hooks. `formatHeader()` and `formatRow()` are `abstract` because their output format differs by exporter and is intentionally left for CSV and Markdown implementations.

The `Exportable` interface is the public contract both exporters satisfy. `ReportExporter` is the abstract template/base implementation that defines shared export workflow and shared footer behavior. `Timestampable` is a reusable trait that supplies the timestamp text independently of inheritance.

## Question 4 output

```text
CSV Export:
Student,DCIT201,DCIT203
Ama Mensah,82,75
Kojo Boateng,68,71
Naa Ofei,91,88
Records: 3 | Generated on 2026-12-28

Markdown Export:
# Lab Scores
| Student | DCIT201 | DCIT203 |
| --- | --- | --- |
| Ama Mensah | 82 | 75 |
| Kojo Boateng | 68 | 71 |
| Naa Ofei | 91 | 88 |
Records: 3 | Generated on 2026-12-28

Saved CSV: ...\q4-abstraction\output\lab-scores.csv
Saved Markdown: ...\q4-abstraction\output\lab-scores.md
Abstract ReportExporter cannot be instantiated: Cannot instantiate abstract class ReportExporter
```

The Markdown exporter footer is currently shown as plain text below the table. CSV values containing commas or quotes are escaped correctly.

## AI tool statement

I used Copilot SDK through VS Code to help interpret the assignment, create the PHP source and README files, and organize testing. I reviewed and validated the generated implementation for the assignment requirements.
