# dcit201-assignment2-php-22480234

Q1
private vs readonly: private controls visibility—only code inside StudentRecord can read or write the property. readonly controls mutability after initialization—once a readonly property is assigned during construction, it cannot be reassigned (and in PHP, readonly properties must be typed and cannot have a default value).

Why $studentId is public readonly while $scores is private: External callers (like index.php or registrar scripts) need to read a student's ID without going through a getter, while readonly guarantees it can never be altered after construction. $scores, on the other hand, must stay private because every entry needs validation (course code format, 0–100 bounds, no duplicates) and aggregate calculations (getAverage(), getGrade()) would break if outside code pushed arbitrary keys or values directly into the array.

Q2
Why SmartPhone can use $this->name but not $this->sku: $name is protected, so subclasses (ElectronicItem and SmartPhone) can access it. $sku is private, so its visibility is strictly scoped to Product; subclasses must use getSku() instead.

Overriding getSku() in FoodItem: In PHP, marking a method final forbids subclasses from redefining it. Temporarily adding public function getSku(): string to FoodItem triggers a Fatal error: Cannot override final method Product::getSku() (paste your exact CLI output from php q2-inheritance/index.php after testing that override, then revert FoodItem so the committed code runs cleanly).
