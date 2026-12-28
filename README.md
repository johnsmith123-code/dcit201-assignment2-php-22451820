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