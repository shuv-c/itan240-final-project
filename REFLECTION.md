## ITAN 240 - Final Project Reflection

## Screen Recording Link

Due to the file size exceeding D2L's upload limit, the screen recording is hosted on Google Drive:

https://drive.google.com/file/d/1fRn0o942QRD0bcRARt_uYWHb4KGl8NdA/view?usp=drive_link

---

Shuvam Prasai


## 1. What was the single most useful thing you learned in this project?

The most useful thing I learned was how a real web request actually flows from
the browser, through Apache, into PHP, and finally into MariaDB. Before this
project, those layers felt abstract to me, I had only ever opened HTML files
locally. Setting up XAMPP and watching my form data move from menu.php into
update_result.php and then into the database made the whole stack click.
Understanding the role of each layer also made it easier to know where to
look when something didn't work.

## 2. What was the hardest step, and how did you get past it?

The hardest step for me was figuring out why a row I just inserted didn't
appear in phpMyAdmin. The success message showed green, but I couldn't see
the new entry in the Browse tab. I eventually realized phpMyAdmin paginates
results and was only showing the first 25 rows. Sorting by ID descending
made the new row jump to the top. The lesson was to trust the database first,
then verify with a direct query when the UI is misleading.

## 3. Why do you think DROP IF EXISTS before CREATE is a good pattern?

DROP IF EXISTS makes the script idempotent, meaning you can run it as many
times as you want without errors. Without it, the second run would fail with
"database already exists." This matters during development when you're
iterating quickly and don't want to manually clean up between runs. It also
makes setup scripts safer to share - anyone can run them on a fresh machine
without worrying about pre-existing state.

## 4. If you had a chance to redesign the database, what changes would you bring?

I would normalize the menu table by separating items from sizes. Right now,
"Iced Latte / Small / 3.75", "Iced Latte / Medium / 4.25", and
"Iced Latte / Large / 4.75" are three separate rows that all repeat the
item name. A better design would be one items table (id, name, description)
and a separate item_sizes table (item_id, size, price), linked by a foreign
key. This would prevent typos and make it easier to update an item's name
in one place. I would also use prepared statements instead of
real_escape_string for inserts, since prepared statements are the modern
standard for preventing SQL injection.