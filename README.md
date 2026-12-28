# DCIT 201 Assignment 2: Object-Oriented Programming Principles in PHP

**Name:** Brendan Agyeman Dapaah  
**Student ID:** 22446248  
**Repository:** https://github.com/BreadyOrNot2008/dcit201-assignment2-php-22446248

## How to run

PHP 8.1 or later is required. From the top folder of the repository, run one of these:

```
cd q1-encapsulation
php index.php
```

```
cd q2-inheritance
php index.php
```

```
cd q3-polymorphism
php index.php
```

```
cd q4-abstraction
php index.php
```

## Question 1: Encapsulation

### Output

```
Name: Ama Mensah | ID: 11223344
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
Count: 2 | Avg: 78.75
DCIT 201: A | STAT 111: N/A
Empty name rejected: Name cannot be empty.
Private $scores blocked: Cannot access private property StudentRecord::$scores
Readonly $studentId blocked: Cannot modify readonly property StudentRecord::$studentId
```

### In your README

`private` controls who can access a property: only code inside the class. `readonly` controls how often it can change: it is set once and cannot be changed afterwards.

`$studentId` is public so other code can read it, and readonly so it cannot be changed. `$scores` is private so outside code cannot bypass the checks in `addScore()`. It is not readonly because scores are added after the object is created.

## Question 2: Inheritance

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2025-01-01 | Expired today? yes
Fresh Milk (FD-002) - GHS 25.00 | Expires: 2027-06-01 | Expired today? no
Desk Lamp (EL-010) - GHS 180.00 | Warranty: 12 months
Galaxy A17 (SP-101) - GHS 2400.00 | Warranty: 24 months | Storage: 256GB
After 10% discount: Galaxy A17 (SP-101) - GHS 2160.00 | Warranty: 24 months | Storage: 256GB
bool(true)
Parent of SmartPhone: ElectronicItem
```

### In your README

`$name` is protected, so subclasses, including SmartPhone, can use `$this->name`. `$sku` is private, so only code written inside Product can use it. SmartPhone has to call `getSku()` instead.

When I tried to override `getSku()` in FoodItem, PHP showed:

```
PHP Fatal error: Cannot override final method Product::getSku()
```

This happens because `getSku()` is declared `final` in Product, so no subclass is allowed to override it.

## Question 3: Polymorphism

### Output

```
Amount: GHS 200.00 | Method: Mobile Money (MTN - 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 4444 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (CalBank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid MoMo rejected: Phone must be 10 digits starting with 0.
```

### In your README

`checkout()` accepts any `PaymentMethod` and calls `getName()` and `getFee()`. PHP runs the version of those methods that belongs to the object passed in, so each object gives a different result.

To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod` and create an object of it where needed. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

### Output

```
Student,Score
Ama,88
Kwame,76
Esi,94
Records: 3 | Generated on 2026-12-28

# Lab 1 Scores

| Student | Score |
| --- | --- |
| Ama | 88 |
| Kwame | 76 |
| Esi | 94 |
Records: 3 | Generated on 2026-12-28

Saved CSV: q4-abstraction/output/lab1.csv
Saved MD:  q4-abstraction/output/lab1.md
Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter
```

### In your README

`export()` is final so that every report follows the same steps: header, rows and footer. `formatHeader()` and `formatRow()` are abstract because each format does these differently, so each subclass must write its own.

The interface `Exportable` says what an exporter must be able to do. The abstract class `ReportExporter` holds the shared data and steps. The trait `Timestampable` provides reusable code for the date stamp without giving the class a new type.

No AI was used in this work.