# Travel Agency — ২৫টা Page ও প্রতিটার আলাদা Query

Schema: `travel_agency_schema.sql` (১৯টা table)। Diagram: `travel-agency-schema-diagram.png`।
`?` মানে backend থেকে আসা parameter (prepared statement দিয়ে বসাবে, সরাসরি string জোড়া দেবে না)।

---

## ১. Home Page — Featured / top-rated package
```sql
SELECT p.package_id, p.title, p.base_price, p.duration_days,
       d.name AS destination,
       ROUND(AVG(r.rating),1) AS avg_rating, COUNT(r.review_id) AS review_count
FROM tour_packages p
JOIN destinations d ON d.destination_id = p.destination_id
LEFT JOIN reviews r ON r.package_id = p.package_id
WHERE p.status = 'active'
GROUP BY p.package_id
ORDER BY avg_rating DESC, review_count DESC
LIMIT 6;
```

## ২. Destinations Page — প্রতিটা destination-এ কয়টা package
```sql
SELECT d.*, COUNT(p.package_id) AS package_count
FROM destinations d
LEFT JOIN tour_packages p
  ON p.destination_id = d.destination_id AND p.status = 'active'
GROUP BY d.destination_id
ORDER BY package_count DESC;
```

## ৩. Destination Details Page — ওই destination-এর package গুলো
```sql
SELECT p.*, c.name AS category
FROM tour_packages p
JOIN categories c ON c.category_id = p.category_id
WHERE p.destination_id = ? AND p.status = 'active'
ORDER BY p.base_price ASC;
```

## ৪. Tour Packages Page — search + filter (keyword, দাম, category)
```sql
SELECT p.*, d.name AS destination, c.name AS category
FROM tour_packages p
JOIN destinations d ON d.destination_id = p.destination_id
JOIN categories  c ON c.category_id  = p.category_id
WHERE p.status = 'active'
  AND p.title LIKE CONCAT('%', ?, '%')
  AND p.base_price BETWEEN ? AND ?
  AND p.category_id = ?
ORDER BY p.base_price ASC;
```

## ৫. Package Details Page — দিন অনুযায়ী itinerary
```sql
SELECT p.title, i.day_number, i.title AS day_title, i.description
FROM itineraries i
JOIN tour_packages p ON p.package_id = i.package_id
WHERE i.package_id = ?
ORDER BY i.day_number ASC;
```

## ৬. Hotels Page — destination অনুযায়ী hotel + সবচেয়ে কম room ভাড়া
```sql
SELECT h.*, MIN(r.price_per_night) AS min_price, COUNT(r.room_id) AS room_types
FROM hotels h
JOIN rooms r ON r.hotel_id = h.hotel_id
WHERE h.destination_id = ? AND h.star_rating >= ?
GROUP BY h.hotel_id
ORDER BY h.star_rating DESC, min_price ASC;
```

## ৭. Flights Page — route ও তারিখ অনুযায়ী flight search
```sql
SELECT * FROM flights
WHERE from_city = ? AND to_city = ?
  AND DATE(departure_time) = ?
  AND seats_available >= ?
ORDER BY price ASC;
```

## ৮. Guides Page — ভাষা অনুযায়ী guide
```sql
SELECT * FROM guides
WHERE language LIKE CONCAT('%', ?, '%')
ORDER BY experience_years DESC;
```

## ৯. Upcoming Tours Page — আসন্ন departure ও বাকি seat
```sql
SELECT s.schedule_id, p.title, s.start_date, s.end_date,
       (s.seats_total - s.seats_booked) AS seats_left,
       g.full_name AS guide_name
FROM tour_schedules s
JOIN tour_packages p ON p.package_id = s.package_id
LEFT JOIN guides g ON g.guide_id = s.guide_id
WHERE s.start_date >= CURDATE() AND s.status = 'open'
  AND (s.seats_total - s.seats_booked) >= ?
ORDER BY s.start_date ASC;
```

## ১০. Register Page
```sql
INSERT INTO users (full_name, email, password_hash, phone)
VALUES (?, ?, ?, ?);
```
Password কখনো plain text রাখবে না — backend-এ hash (bcrypt) করে `password_hash`-এ রাখবে।

## ১১. Login Page
```sql
SELECT user_id, full_name, role, password_hash
FROM users
WHERE email = ?;
```
এরপর backend-এ hash মিলিয়ে দেখবে।

## ১২. My Profile Page — তথ্য update
```sql
UPDATE users
SET full_name = ?, phone = ?
WHERE user_id = ?;
```

## ১৩. Create Booking Page — মোট দাম database-ই হিসাব করবে
```sql
INSERT INTO bookings (user_id, schedule_id, num_people, total_amount)
SELECT ?, s.schedule_id, ?, p.base_price * ?
FROM tour_schedules s
JOIN tour_packages p ON p.package_id = s.package_id
WHERE s.schedule_id = ?
  AND (s.seats_total - s.seats_booked) >= ?;

-- seat সংখ্যা বাড়ানো (একই transaction-এ)
UPDATE tour_schedules SET seats_booked = seats_booked + ? WHERE schedule_id = ?;
```

## ১৪. Add Travelers Page — একসাথে একাধিক traveler
```sql
INSERT INTO booking_travelers (booking_id, full_name, age, gender, passport_no, nationality)
VALUES (?, ?, ?, ?, ?, ?),
       (?, ?, ?, ?, ?, ?);
```

## ১৫. Hotel Booking (add-on) Page — রাত হিসাব করে দাম
```sql
INSERT INTO hotel_bookings (booking_id, room_id, check_in, check_out, rooms_booked, total_price)
SELECT ?, r.room_id, ?, ?, ?,
       r.price_per_night * DATEDIFF(?, ?) * ?
FROM rooms r
WHERE r.room_id = ?;
```

## ১৬. Flight Booking (add-on) Page — booking + seat কমানো (transaction)
```sql
START TRANSACTION;
INSERT INTO flight_bookings (booking_id, flight_id, seat_class, passengers, total_price)
SELECT ?, f.flight_id, ?, ?, f.price * ?
FROM flights f
WHERE f.flight_id = ? AND f.seats_available >= ?;

UPDATE flights SET seats_available = seats_available - ? WHERE flight_id = ?;
COMMIT;
```

## ১৭. Apply Coupon Page — coupon valid কিনা যাচাই
```sql
SELECT coupon_id, discount_percent
FROM coupons
WHERE code = ?
  AND is_active = TRUE
  AND CURDATE() BETWEEN valid_from AND valid_to
  AND used_count < max_uses;
```

## ১৮. Payment Page — payment + booking confirm (transaction)
```sql
START TRANSACTION;
INSERT INTO payments (booking_id, amount, payment_method, transaction_id, status)
VALUES (?, ?, ?, ?, 'success');

UPDATE bookings SET status = 'confirmed'
WHERE booking_id = ? AND status = 'pending';
COMMIT;
```

## ১৯. My Bookings Page
```sql
SELECT b.booking_id, b.booking_date, b.num_people, b.total_amount, b.status,
       p.title, d.name AS destination, s.start_date, s.end_date
FROM bookings b
JOIN tour_schedules s ON s.schedule_id = b.schedule_id
JOIN tour_packages  p ON p.package_id  = s.package_id
JOIN destinations   d ON d.destination_id = p.destination_id
WHERE b.user_id = ?
ORDER BY b.booking_date DESC;
```

## ২০. Booking Details / Invoice Page
```sql
SELECT b.*, p.title, s.start_date, s.end_date,
       pay.amount AS paid_amount, pay.payment_method, pay.transaction_id,
       (SELECT COUNT(*) FROM booking_travelers t WHERE t.booking_id = b.booking_id) AS traveler_count,
       (SELECT COALESCE(SUM(total_price),0) FROM hotel_bookings  WHERE booking_id = b.booking_id) AS hotel_cost,
       (SELECT COALESCE(SUM(total_price),0) FROM flight_bookings WHERE booking_id = b.booking_id) AS flight_cost
FROM bookings b
JOIN tour_schedules s ON s.schedule_id = b.schedule_id
JOIN tour_packages  p ON p.package_id  = s.package_id
LEFT JOIN payments pay ON pay.booking_id = b.booking_id AND pay.status = 'success'
WHERE b.booking_id = ? AND b.user_id = ?;
```

## ২১. Cancel Booking Page — status বদল + seat ফেরত (transaction)
```sql
START TRANSACTION;
UPDATE bookings SET status = 'cancelled'
WHERE booking_id = ? AND user_id = ? AND status IN ('pending','confirmed');

UPDATE tour_schedules s
JOIN bookings b ON b.schedule_id = s.schedule_id
SET s.seats_booked = s.seats_booked - b.num_people
WHERE b.booking_id = ?;
COMMIT;
```

## ২২. Write Review Page — নতুন হলে insert, আগের থাকলে update
```sql
INSERT INTO reviews (user_id, package_id, rating, comment)
VALUES (?, ?, ?, ?)
ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment);
```

## ২৩. Wishlist Page — যোগ করা, দেখা, মুছে ফেলা
```sql
INSERT IGNORE INTO wishlist (user_id, package_id) VALUES (?, ?);

SELECT p.package_id, p.title, p.base_price, d.name AS destination
FROM wishlist w
JOIN tour_packages p ON p.package_id = w.package_id
JOIN destinations  d ON d.destination_id = p.destination_id
WHERE w.user_id = ?
ORDER BY w.added_at DESC;

DELETE FROM wishlist WHERE user_id = ? AND package_id = ?;
```

## ২৪. Contact / Inquiry Page
```sql
INSERT INTO inquiries (user_id, name, email, subject, message)
VALUES (?, ?, ?, ?, ?);   -- guest হলে user_id = NULL
```

## ২৫. Admin Dashboard Page — মোট booking, revenue, customer
```sql
SELECT
  (SELECT COUNT(*) FROM bookings) AS total_bookings,
  (SELECT COUNT(*) FROM bookings WHERE status = 'pending') AS pending_bookings,
  (SELECT COALESCE(SUM(amount),0) FROM payments WHERE status = 'success') AS total_revenue,
  (SELECT COUNT(*) FROM users WHERE role = 'customer') AS total_customers,
  (SELECT COUNT(*) FROM tour_packages WHERE status = 'active') AS active_packages;
```

---

## কোন query কোন ধারণা দেখায় (viva-র জন্য)
- **JOIN (INNER/LEFT):** page ১, ৩, ৪, ৫, ৬, ৯, ১৯, ২০, ২৩
- **GROUP BY + aggregate (COUNT/AVG/MIN/SUM):** page ১, ২, ৬
- **WHERE filter, LIKE, BETWEEN, DATE():** page ৪, ৭, ৮, ৯, ১৭
- **INSERT / INSERT...SELECT:** page ১০, ১৩, ১৪, ১৫, ১৬, ২৪
- **UPDATE:** page ১২, ১৩, ১৬, ১৮, ২১
- **DELETE:** page ২৩
- **Subquery:** page ২০, ২৫
- **Transaction (START TRANSACTION / COMMIT):** page ১৬, ১৮, ২১
- **ON DUPLICATE KEY UPDATE / INSERT IGNORE:** page ২২, ২৩
- **Calculated column:** page ৯ (seats_left), ১৫ (DATEDIFF দিয়ে দাম)

Admin-এর package/hotel/flight যোগ-বদল-মোছা (CRUD) চাইলে dashboard-এর ভেতরে
`INSERT/UPDATE/DELETE INTO tour_packages ...` ধরনের query দিয়ে আরও page বাড়ানো যাবে —
তবে উপরের ২৫টাতেই সব table ব্যবহার হয়ে গেছে।
