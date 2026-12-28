# DCIT 201 Assignment 2 – PHP

**Student Name:** Kwadwo Akore Oteng
**Student ID:** 22493022
**GitHub Repository:** [https://github.com/kwadwo-oteng/dcit201-assignment2-php-22493022](https://github.com/kwadwo-oteng/dcit201-assignment2-php-22493022)

## Project Overview

This assignment demonstrates four object-oriented programming principles in PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is stored in its own folder and has an `index.php` test program.

## Project Structure

```text
dcit201-assignment2-php-22493022/
├── q1-encapsulation/
├── q2-inheritance/
├── q3-polymorphism/
├── q4-abstraction/
└── README.md
```

## Requirements

- PHP 8.1 or later.
- PHP must be available from the command line.
- Git Bash or the VS Code terminal.

Check your PHP version:

```bash
php -v
```

## How to Run the Questions

Run each question from the main project folder:

**Question 1**

```bash
cd q1-encapsulation
php index.php
```

**Question 2**

```bash
cd ../q2-inheritance
php index.php
```

**Question 3**

```bash
cd ../q3-polymorphism
php index.php
```

**Question 4**

```bash
cd ../q4-abstraction
php index.php
```

The Q4 program creates an `output` folder containing the generated CSV and Markdown reports.

---

# QUESTION 1: ENCAPSULATION – STUDENT ACADEMIC RECORD

## Description

The `StudentRecord` class stores a student's ID, name and course scores. It validates student IDs, names, course codes and scores. It also calculates the average score and assigns grades.

The program demonstrates:

- Acceptance of valid scores.
- Rejection of scores above 100.
- Rejection of duplicate courses.
- Rejection of invalid course codes.
- Rejection of empty student names.
- Protection of private properties.
- Prevention of modification to readonly properties.

## Actual Program Output

```text
STUDENT ACADEMIC RECORD
=======================

Student ID: 22493022
Student Name: Kwadwo Akore Oteng

ADDING SCORES
DCIT 201: bool(true)
MATH 223: bool(true)
STAT 111: bool(true)

INVALID SCORE TEST
Score 105: bool(false)

DUPLICATE COURSE TEST
DCIT 201 again: bool(false)

INVALID COURSE CODE TEST
Invalid code: bool(false)

ACADEMIC RESULTS
================
DCIT 201: 85 | Grade: A
MATH 223: 76 | Grade: B+
STAT 111: 68 | Grade: C+

Total Courses: 3
Average Score: 76.33
Missing course grade: N/A

EMPTY NAME TEST
Rejected: Student name cannot be empty.

PRIVATE PROPERTY TEST
Access denied: scores is private.

READONLY PROPERTY TEST
Modification denied: student ID is readonly.

END OF TEST
```

## README Questions

### 1. Why is `scores` private while `studentId` is public readonly?

The `scores` property is private to protect the student's academic records. It can only be modified through the class's validation methods, such as `addScore()`. This prevents outside code from inserting invalid scores or changing existing records directly.

The `studentId` property is public readonly because other parts of the program need to access the ID, but it should not be changed after the object has been created. This allows safe access while protecting the ID from modification.

---

# QUESTION 2: INHERITANCE – CAMPUS SHOP PRODUCTS

## Description

The program uses a parent `Product` class and specialised child classes.

- `FoodItem` extends `Product` and adds expiry-date information.
- `ElectronicItem` extends `Product` and adds warranty information.
- `SmartPhone` extends `ElectronicItem` and adds storage capacity.

The child classes reuse properties and methods inherited from their parent classes.

## Actual Program Output

```text
CAMPUS SHOP PRODUCT SYSTEM
==========================

PRODUCT SUMMARIES
-----------------
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expiry Date: 2024-12-31
Milk Powder (FD-002) - GHS 85.00 - Expiry Date: 2030-06-30
Laptop (EL-001) - GHS 4500.00 - Warranty: 24 months
Samsung Smartphone (SP-001) - GHS 3200.00 - Warranty: 12 months - Storage: 256GB

EXPIRY CHECK
------------
Jasmine Rice expired: bool(true)
Milk Powder expired: bool(false)

SMARTPHONE DISCOUNT
-------------------
Before discount: GHS 3,200.00
After 10% discount: GHS 2,880.00
Updated summary:
Samsung Smartphone (SP-001) - GHS 2880.00 - Warranty: 12 months - Storage: 256GB

INHERITANCE TEST
----------------
Is smartphone a Product? bool(true)
Is smartphone an ElectronicItem? bool(true)
SmartPhone direct parent class: ElectronicItem
Is SmartPhone a subclass of Product? bool(true)

END OF TEST
```



## README Questions

### 1. Why can `SmartPhone` access `$this->name` but not `$this->sku`?

The `name` property is protected in the parent `Product` class. A protected property can be accessed inside the class where it is declared and inside its child classes. Therefore, `SmartPhone` can access `$this->name` through inheritance.

The `sku` property is private. A private property can only be accessed directly inside the class where it is declared. Therefore, `SmartPhone` cannot access `$this->sku` directly. It can use the public `getSku()` method provided by `Product` to retrieve the SKU.

### 2. What happens if `FoodItem` tries to override `getSku()`?

The `getSku()` method in `Product` is final. PHP does not allow a child class to override a final method. Attempting to redeclare it in `FoodItem` causes a fatal error. This protects the original implementation from being changed by subclasses.

---

# QUESTION 3: POLYMORPHISM – CHECKOUT PAYMENT METHODS

## Description

The checkout system uses the `PaymentMethod` interface. Four payment classes implement the same interface:

- `MobileMoney`
- `CardPayment`
- `CashPayment`
- `BankTransfer`

The `checkout()` function accepts any object that implements `PaymentMethod`. Each payment class provides its own implementation of the payment name and fee calculation.

## Actual Program Output

```text
CAMPUS SHOP CHECKOUT SYSTEM
===========================

PAYMENT RESULTS
---------------
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 3456 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50

Total payment fees: GHS 10.50

INVALID MOBILE MONEY TEST
-------------------------
Rejected: Phone number must contain 10 digits starting with 0.

END OF CHECKOUT TEST
```

## README Questions

### 1. How does this demonstrate polymorphism?

Polymorphism allows objects of different classes to be treated through a common interface.

In this program, all four payment classes implement `PaymentMethod`. Therefore, the same `checkout()` function can process each payment method.

Each payment class provides its own implementation of `getName()` and `getFee()`. This allows the checkout function to work with different payment methods without checking their specific classes.

### 2. How would a gift voucher payment method be added without changing `checkout()`?

A new `GiftVoucher` class could be created and made to implement `PaymentMethod`. It would provide its own `getName()` and `getFee()` methods.

Once it implements the interface correctly, an instance can be passed to the existing `checkout()` function without modifying that function.

---

# QUESTION 4: ABSTRACTION – REPORT EXPORTERS

## Description

The report export system uses an `Exportable` interface, a `Timestampable` trait and an abstract `ReportExporter` class.

Two concrete exporters are provided:

- `CsvExporter` generates CSV-formatted reports.
- `MarkdownExporter` generates Markdown tables.

The program exports three student records, displays both report formats, saves the files in the `output` folder and demonstrates that the abstract `ReportExporter` class cannot be instantiated directly.

## Actual Program Output

```text
REPORT EXPORT SYSTEM
====================

CSV REPORT
----------
"Student ID",Name,Programme,Level
22493022,"Kwadwo Akore Oteng","Computer Science",200
22493023,"Ama Mensah","Information Technology",200
22493024,"Kwame Owusu","Computer Science",300

Records: 3
Generated on 2026-12-28 22:31:08

MARKDOWN REPORT
---------------
# Student Academic Report

| Student ID | Name | Programme | Level |
| --- | --- | --- | --- |
| 22493022 | Kwadwo Akore Oteng | Computer Science | 200 |
| 22493023 | Ama Mensah | Information Technology | 200 |
| 22493024 | Kwame Owusu | Computer Science | 300 |

Records: 3
Generated on 2026-12-28 22:31:08

SAVING REPORTS
--------------
CSV saved to: C:\dcit201-assignment2-php-22493022\q4-abstraction\output\student-report.csv
Markdown saved to: C:\dcit201-assignment2-php-22493022\q4-abstraction\output\student-report.md

ABSTRACT CLASS TEST
-------------------
Cannot instantiate ReportExporter because it is abstract.

END OF REPORT TEST
```

**Note:** The timestamp and file paths will change when the program is run again or on another computer.

## README Questions

### 1. Why is `export()` final while `formatHeader()` and `formatRow()` are abstract?

The `export()` method is final so that child classes cannot change the main export process. This keeps the overall sequence consistent: prepare the header, format the rows and add the footer.

The `formatHeader()` and `formatRow()` methods are abstract because different exporters need to format the same report data differently. For example, a CSV exporter uses comma-separated values, while a Markdown exporter uses headings and table formatting.

Each concrete child class must provide its own implementation of these methods.

### 2. What is the difference between an interface, an abstract class and a trait?

**Interface:** Defines methods that a class agrees to implement. It describes what a class must provide.

**Abstract class:** Provides a common base for related classes. It can contain implemented methods and abstract methods that child classes must complete. It cannot be instantiated directly.

**Trait:** Provides reusable methods that can be included in multiple classes. In this assignment, `Timestampable` provides timestamp functionality without requiring a separate parent class.

---

# AI USE DECLARATION

AI assistance was used to explain PHP concepts and error messages encountered during development and to help organise the README documentation. The PHP implementation and testing were carried out by me in the project environment. I am responsible for understanding and being able to explain the submitted work.

---

#
