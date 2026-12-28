**Difference between private and readonly**

Private controls access to a property. A private property can only be accessed directly inside the class where it is declared. Readonly allows a property to be accessed but prevents it from being modified after initialization.

The `$studentId` property is public and readonly because other parts of the program need to access the student's ID, but it should not be changed after the record is created.

The `$scores` property is private because scores should not be accessed or modified directly from outside the class. Instead, the program uses controlled methods such as `addScore()` and `getScore()` to manage and retrieve scores.