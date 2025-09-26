# SortedLinkedList

A PHP library providing a **sorted singly linked list** implementation that can hold either `int` or `string` values, but not both.  
Values are always kept **sorted on insertion**, so you never need to call `sort()` manually.

---

## 🚀 Features

- ✅ Supports `int` **or** `string` values (type-safe).
- ✅ Always sorted on insertion.
- ✅ Implements `IteratorAggregate` → usable in `foreach`.
- ✅ Implements `Countable` → `count($list)`.
- ✅ Methods for `add()`, `remove()`, `contains()`.
- ✅ Strict typing (`declare(strict_types=1)`).
- ✅ PHPStan & PHPUnit ready.
- ✅ PSR-12 coding standards (PHPCS).

---

## 📦 Installation

```bash
composer require serhiivasko/sorted-linked-list
```

For development/testing, clone and install dependencies
```bash
git clone https://github.com/serhiivasko/sorted-linked-list.git
cd sorted-linked-list
composer install
```

---

## 🛠️ Usage

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use App\Collections\SortedLinkedList;

$list = new SortedLinkedList('int');

$list->add(5);
$list->add(2);
$list->add(8);
$list->add(3);

echo $list; // [2, 3, 5, 8]

var_dump($list->contains(5)); // true
var_dump($list->contains(7)); // false

$list->remove(3);
echo $list; // [2, 5, 8]

foreach ($list as $val) {
    echo $val . PHP_EOL;
}

echo count($list); // 3
```

---

## 🛠 Development
- Run tests: `vendor/bin/phpunit`
- Run PHPStan: `vendor/bin/phpstan analyse src tests`
- Run PHPCS: `vendor/bin/phpcs --standard=PSR12 src tests`
- Auto-fix style with PHPCBF: `vendor/bin/phpcbf --standard=PSR12 src tests`

---
## Requirements

- PHP `^8.2`
- Composer

---

## 📄 License
MIT © Serhii Vasko
