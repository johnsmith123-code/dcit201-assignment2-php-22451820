# DCIT201 Assignment 2 – PHP

**Full Name:** Theophilus Yalley

**Student ID:** 22451820

**GitHub Repository:** https://github.com/johnsmith123-code/dcit201-assignment2-php-22451820

## Questions

- Question 1: Encapsulation
- Question 2: Inheritance
- Question 3: Polymorphism
- Question 4: Abstraction


**Difference between private and readonly**

Private controls access to a property. A private property can only be accessed directly inside the class where it is declared. Readonly allows a property to be accessed but prevents it from being modified after initialization.

The `$studentId` property is public and readonly because other parts of the program need to access the student's ID, but it should not be changed after the record is created.

The `$scores` property is private because scores should not be accessed or modified directly from outside the class. Instead, the program uses controlled methods such as `addScore()` and `getScore()` to manage and retrieve scores.
## Question 2: Inheritance – Campus Shop Products

This question demonstrates inheritance in PHP using a campus shop product system.

The `Product` class is the parent class. `FoodItem` and `ElectronicItem` inherit from it, while `SmartPhone` inherits from `ElectronicItem`.

### Testing
- Created two food items and tested their expiry dates.
- Created an electronic item and a smartphone.
- Applied a 10% discount to the smartphone.
- Used `instanceof` to confirm that a smartphone is a Product.
- Used `get_parent_class()` to identify ElectronicItem as the smartphone's direct parent.

### Why can SmartPhone access `$this->name` but not `$this->sku`?

The `$name` property is protected, so it can be accessed inside the class and its child classes. The `$sku` property is private, so it can only be accessed directly inside the Product class. Child classes can retrieve it through the public `getSku()` method.

### Final method test

The `getSku()` method is declared final in Product. Attempting to override it in a child class causes a fatal error because PHP does not allow final methods to be overridden.

**Note:** The assignment also asks for `getSummary()` to be final while requiring child classes to extend it. These requirements conflict in PHP. I kept `getSummary()` non-final so the required child-class summaries can work.
## Question 3: Polymorphism – Checkout Payment Methods

This question demonstrates polymorphism using four payment methods: Mobile Money, Card Payment, Cash Payment and Bank Transfer.

### How does checkout() produce different results?

The `checkout()` function accepts any object that implements the `PaymentMethod` interface. Each payment class provides its own implementation of `getName()` and `getFee()`.

Although the checkout function's code never changes, it produces different results because each object responds to these method calls differently. This demonstrates polymorphism.

### Supporting a new payment method

To support a new payment type, such as a gift voucher, I would create a new class that implements the `PaymentMethod` interface and defines its own `getName()` and `getFee()` methods.

I would not need to change the existing `checkout()` function because it already accepts any object implementing the interface.

## Question 4: Abstraction – Report Exporters

This question demonstrates abstraction by creating CSV and Markdown report exporters.

### Why is export() final while formatHeader() and formatRow() are abstract?

The `export()` method is final because the overall export process should remain the same for every exporter. It builds the header, processes each row and adds the footer.

The `formatHeader()` and `formatRow()` methods are abstract because different exporters need different formatting rules. Each child class must provide its own implementation.

### Interface, Abstract Class and Trait

- **Interface:** `Exportable` defines the methods that every report exporter must implement.
- **Abstract Class:** `ReportExporter` provides shared properties and methods while requiring child classes to implement specific formatting methods.
- **Trait:** `Timestampable` provides reusable timestamp functionality through the `stamp()` method.

The CSV and Markdown exporters inherit the common export process while providing their own formatting.