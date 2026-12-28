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