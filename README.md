# WanderBD — Travel Agency Website (DBMS Project)

A complete travel agency website built with **PHP + MySQL**, styled with
**Tailwind CSS + DaisyUI** (a Tailwind component library). The project has
**25 pages**, and every page runs its own distinct SQL query against a
normalized **19-table** MySQL schema.

> Note on shadcn: shadcn/ui is a React component library, so it cannot be used
> in a plain PHP project. DaisyUI provides the same kind of ready-made,
> professional components (navbar, cards, badges, steps, rating stars, tables)
> on top of Tailwind CSS, which works directly with PHP.

## Run locally with XAMPP

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**
   from the XAMPP Control Panel.
2. Copy this project folder into `C:\xampp\htdocs\` and rename it to `dbms-project`
   (so the path is `C:\xampp\htdocs\dbms-project\index.php`).
3. Open <http://localhost/phpmyadmin>, go to the **Import** tab and import these
   two files, in this order:
   - `database/schema.sql` — creates the `travel_agency` database and 19 tables
   - `database/seed.sql` — inserts sample destinations, packages, hotels,
     flights, guides, schedules, users, bookings and reviews
4. Open <http://localhost/dbms-project> in your browser. Done!

Database connection settings live in `config/db.php`
(defaults match XAMPP: host `localhost`, user `root`, empty password,
database `travel_agency`).

## Demo accounts

| Role     | Email                    | Password     |
|----------|--------------------------|--------------|
| Admin    | admin@wanderbd.test      | `admin123`   |
| Customer | customer@wanderbd.test   | `customer123`|

Try coupon code **`WELCOME10`** for 10% off during booking.

## The 25 pages and their queries

Full SQL for every page is documented in
[`docs/25-pages-queries.md`](docs/25-pages-queries.md).

| # | Page | File | Main query concept |
|---|------|------|--------------------|
| 1 | Home | `index.php` | JOIN + LEFT JOIN + GROUP BY + AVG/COUNT + LIMIT |
| 2 | Destinations | `destinations.php` | LEFT JOIN + GROUP BY + COUNT |
| 3 | Destination details | `destination.php` | JOIN + WHERE parameter |
| 4 | Tour packages | `packages.php` | JOINs + LIKE + BETWEEN + filter |
| 5 | Package details | `package.php` | JOIN + ORDER BY day_number (itinerary) |
| 6 | Hotels | `hotels.php` | JOIN + GROUP BY + MIN/COUNT |
| 7 | Flights | `flights.php` | WHERE + DATE() search |
| 8 | Guides | `guides.php` | LIKE + ORDER BY experience |
| 9 | Upcoming tours | `schedules.php` | JOIN + calculated column + CURDATE() |
| 10 | Register | `register.php` | INSERT with password hashing |
| 11 | Login | `login.php` | SELECT by unique email + verify |
| 12 | My profile | `profile.php` | UPDATE ... WHERE |
| 13 | Create booking | `book.php` | INSERT ... SELECT + transaction |
| 14 | Add travellers | `travelers.php` | Multi-row INSERT |
| 15 | Hotel add-on | `hotel-booking.php` | INSERT ... SELECT + DATEDIFF() |
| 16 | Flight add-on | `flight-booking.php` | Transaction: INSERT + UPDATE seats |
| 17 | Apply coupon | `coupon.php` | CURDATE() BETWEEN validity check |
| 18 | Payment | `payment.php` | Transaction: INSERT + UPDATE status |
| 19 | My bookings | `my-bookings.php` | 4-table JOIN |
| 20 | Invoice | `invoice.php` | JOIN + LEFT JOIN + subqueries |
| 21 | Cancel booking | `cancel-booking.php` | Transaction + UPDATE ... JOIN |
| 22 | Write review | `review.php` | INSERT ... ON DUPLICATE KEY UPDATE |
| 23 | Wishlist | `wishlist.php` | INSERT IGNORE + DELETE |
| 24 | Contact | `contact.php` | INSERT with nullable foreign key |
| 25 | Admin dashboard | `admin.php` | Aggregate statistics with subqueries |

(`logout.php` is a small utility and is not counted in the 25 pages.)

## Database schema (19 tables)

ER diagram: [`docs/schema-diagram.md`](docs/schema-diagram.md) (renders on GitHub).

`users`, `destinations`, `categories`, `tour_packages`, `itineraries`,
`hotels`, `rooms`, `flights`, `guides`, `tour_schedules`, `coupons`,
`bookings`, `booking_travelers`, `hotel_bookings`, `flight_bookings`,
`payments`, `reviews`, `wishlist`, `inquiries`

Design highlights:

- `tour_packages` and `tour_schedules` are separate: one package departs on
  many dates, each with its own guide and seat count.
- `bookings` is the centre; travellers, hotel add-ons, flight add-ons and
  payments hang off it, so optional services stay optional.
- Foreign keys use sensible `ON DELETE` rules (`CASCADE`, `RESTRICT`,
  `SET NULL`), unique keys prevent duplicate reviews/wishlist items, and
  `CHECK` constraints guard prices, ratings and seat counts.
- All queries use PDO prepared statements; passwords are stored with
  `password_hash()`; forms are protected with CSRF tokens.

## Project structure

```
dbms-project/
├── index.php ... admin.php     # the 25 pages (+ logout.php)
├── config/db.php               # PDO MySQL connection
├── includes/
│   ├── header.php              # navbar + Tailwind/DaisyUI
│   ├── footer.php
│   └── functions.php           # auth, CSRF, helpers
├── database/
│   ├── schema.sql              # 19 tables
│   └── seed.sql                # sample data + demo accounts
└── docs/25-pages-queries.md    # every page's SQL explained
```

## Tech stack

- PHP 8 (PDO, prepared statements, sessions)
- MySQL 8 / MariaDB (XAMPP)
- Tailwind CSS (CDN) + DaisyUI component library (CDN)
