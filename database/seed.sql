-- ============================================================
-- WanderBD Travel Agency - sample data
-- Import AFTER database/schema.sql
-- Demo accounts:
--   admin@wanderbd.test    / admin123
--   customer@wanderbd.test / customer123
-- ============================================================
USE travel_agency;

INSERT INTO users (user_id, full_name, email, password_hash, phone, role) VALUES
(1, 'Admin',    'admin@wanderbd.test',    '$2y$10$phY1CdVTKMyeq1V5a538E.HDMCosKbT9tZZwafYUBilvqUpq17KCK', '01700000001', 'admin'),
(2, 'Raihan Mahim', 'customer@wanderbd.test', '$2y$10$Ggn/H5RdVxDkxE6xFXCsCunz5aq5vr6wYGOAvIHMul7hwgEP79yiu', '01700000002', 'customer'),
(3, 'Fatima Rahman', 'fatima@example.com', '$2y$10$Ggn/H5RdVxDkxE6xFXCsCunz5aq5vr6wYGOAvIHMul7hwgEP79yiu', '01800000003', 'customer'),
(4, 'Tanvir Hasan',  'tanvir@example.com', '$2y$10$Ggn/H5RdVxDkxE6xFXCsCunz5aq5vr6wYGOAvIHMul7hwgEP79yiu', '01900000004', 'customer');

INSERT INTO destinations (destination_id, name, country, city, description, image_url, best_season) VALUES
(1, 'Cox''s Bazar', 'Bangladesh', 'Cox''s Bazar', 'The world''s longest natural sea beach, golden sand and sunset over the Bay of Bengal.', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1200&q=80', 'November - February'),
(2, 'Saint Martin', 'Bangladesh', 'Teknaf', 'Bangladesh''s only coral island — crystal-clear water, coconut palms and fresh seafood.', 'https://images.unsplash.com/photo-1519046904884-53103b34b206?w=1200&q=80', 'November - February'),
(3, 'Sajek Valley', 'Bangladesh', 'Rangamati', 'Sea of clouds above the hills of Rangamati, famous for sunrise views.', 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=1200&q=80', 'September - February'),
(4, 'Sylhet', 'Bangladesh', 'Sylhet', 'Tea gardens, waterfalls and the emerald Ratargul swamp forest.', 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=1200&q=80', 'June - October'),
(5, 'Sundarbans', 'Bangladesh', 'Khulna', 'The largest mangrove forest on Earth and home of the Royal Bengal Tiger.', 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=1200&q=80', 'November - February'),
(6, 'Bali', 'Indonesia', 'Denpasar', 'Island of the Gods — temples, rice terraces, surf beaches and volcanoes.', 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=1200&q=80', 'April - October');

INSERT INTO categories (category_id, name, description) VALUES
(1, 'Beach', 'Sea beach and island tours'),
(2, 'Mountain', 'Hills and valley tours'),
(3, 'Nature', 'Forest, tea garden and wildlife'),
(4, 'Honeymoon', 'Romantic couple packages'),
(5, 'Adventure', 'Trekking and exploration');

INSERT INTO tour_packages (package_id, destination_id, category_id, title, description, duration_days, base_price, max_people, image_url) VALUES
(1, 1, 1, 'Cox''s Bazar Beach Escape', 'Three relaxing days on the longest sea beach in the world, with a Marine Drive trip to Himchari and Inani beach.', 3, 12500, 30, 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1200&q=80'),
(2, 2, 1, 'Saint Martin Coral Island Tour', 'Ship journey to the coral island, beach cycling, Chera Dwip visit and seafood barbecue night.', 3, 15800, 25, 'https://images.unsplash.com/photo-1519046904884-53103b34b206?w=1200&q=80'),
(3, 3, 2, 'Sajek Valley Cloud Tour', 'Jeep ride through the hills, sunrise above the clouds, Konglak hill trek and tribal village visit.', 3, 9900, 20, 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=1200&q=80'),
(4, 4, 3, 'Sylhet Tea Garden & Waterfalls', 'Ratargul swamp forest boat ride, Jaflong, Lalakhal and endless green tea gardens.', 2, 7500, 25, 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=1200&q=80'),
(5, 5, 5, 'Sundarbans Mangrove Expedition', 'Three days by boat inside the Sundarbans — Kotka, Kochikhali and a chance to spot deer and crocodiles.', 3, 18500, 20, 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=1200&q=80'),
(6, 6, 4, 'Bali Honeymoon Special', 'Five romantic days in Bali — Ubud rice terraces, Tanah Lot sunset, Nusa Penida island trip.', 5, 68500, 10, 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=1200&q=80'),
(7, 1, 4, 'Cox''s Bazar Honeymoon Suite Tour', 'Private couple tour with sea-view resort, candlelight dinner and sunset cruise.', 2, 22000, 10, 'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=1200&q=80'),
(8, 3, 5, 'Sajek & Khagrachari Adventure', 'Hilly roads, Alutila cave, Risang waterfall and a night under the stars in Sajek.', 4, 13900, 18, 'https://images.unsplash.com/photo-1493246507139-91e8fad9978e?w=1200&q=80');

INSERT INTO itineraries (package_id, day_number, title, description) VALUES
(1, 1, 'Arrive in Cox''s Bazar', 'Check in to the hotel, evening walk on Laboni beach and sunset watching.'),
(1, 2, 'Marine Drive & Himchari', 'Drive along Marine Drive to Himchari waterfall and Inani coral beach.'),
(1, 3, 'Beach morning & departure', 'Free morning for swimming and shopping at Burmese market, then departure.'),
(2, 1, 'Teknaf to Saint Martin by ship', 'Morning ship from Teknaf jetty, check in, beach walk and sunset.'),
(2, 2, 'Chera Dwip & cycling', 'Boat to Chera Dwip, cycle around the island, seafood barbecue at night.'),
(2, 3, 'Return journey', 'Morning at the beach, ship back to Teknaf and departure.'),
(3, 1, 'Khagrachari to Sajek', 'Jeep journey through the hills, check in to a hill resort, evening cloud view.'),
(3, 2, 'Sunrise & Konglak hill', 'Sunrise above the clouds, trek to Konglak hill, tribal village visit.'),
(3, 3, 'Return to Khagrachari', 'Morning tea with cloud view, jeep back down the hills.'),
(4, 1, 'Ratargul & tea gardens', 'Boat ride in Ratargul swamp forest, afternoon in Malnicherra tea garden.'),
(4, 2, 'Jaflong & Lalakhal', 'Jaflong stone collection area and blue water of Lalakhal, then departure.'),
(5, 1, 'Khulna to Kotka by boat', 'Board the tourist boat, cruise through the mangrove channels to Kotka.'),
(5, 2, 'Kochikhali & wildlife watch', 'Forest walk with armed guard, deer and crocodile spotting.'),
(5, 3, 'Return to Khulna', 'Sunrise on the river and cruise back to Khulna.'),
(6, 1, 'Arrive in Bali', 'Airport pickup, check in to Ubud resort, evening at leisure.'),
(6, 2, 'Ubud & rice terraces', 'Tegalalang rice terrace, monkey forest and Ubud palace.'),
(6, 3, 'Tanah Lot & Uluwatu', 'Sea temple at Tanah Lot and Kecak fire dance at Uluwatu cliff.'),
(6, 4, 'Nusa Penida island', 'Speedboat to Nusa Penida — Kelingking beach and Angel''s Billabong.'),
(6, 5, 'Departure', 'Souvenir shopping and airport drop.'),
(7, 1, 'Sea-view check-in & sunset cruise', 'Check in to a sea-view suite, private sunset cruise on the Bay of Bengal.'),
(7, 2, 'Candlelight morning & departure', 'Late breakfast, beach walk and departure.'),
(8, 1, 'Dhaka to Khagrachari', 'Journey to Khagrachari, Alutila cave visit.'),
(8, 2, 'Risang waterfall & Sajek', 'Risang waterfall, then jeep to Sajek valley.'),
(8, 3, 'Clouds of Sajek', 'Sunrise, Konglak trek and stargazing night.'),
(8, 4, 'Return journey', 'Jeep down to Khagrachari and return.');

INSERT INTO hotels (hotel_id, destination_id, name, address, star_rating, description, image_url) VALUES
(1, 1, 'Sea Pearl Beach Resort', 'Inani, Cox''s Bazar', 5.0, 'Luxury beachfront resort with private beach and infinity pool.', 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1200&q=80'),
(2, 1, 'Hotel Ocean Paradise', 'Kolatoli Road, Cox''s Bazar', 4.0, 'Comfortable hotel near Kolatoli beach point.', 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=1200&q=80'),
(3, 2, 'Coral Blue Resort', 'West Beach, Saint Martin', 3.5, 'Eco resort steps away from the coral beach.', 'https://images.unsplash.com/photo-1573843981267-be1999ff37cd?w=1200&q=80'),
(4, 3, 'Sajek Hill Resort', 'Ruilui Para, Sajek', 4.0, 'Hilltop resort with balcony above the clouds.', 'https://images.unsplash.com/photo-1445019980597-93fa8acb246c?w=1200&q=80'),
(5, 4, 'Grand Sylhet Hotel', 'Boroshola, Sylhet', 4.5, 'Modern hotel with pool and city view.', 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=1200&q=80'),
(6, 6, 'Ubud Jungle Resort', 'Ubud, Bali', 5.0, 'Villas surrounded by tropical jungle and rice fields.', 'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=1200&q=80');

INSERT INTO rooms (room_id, hotel_id, room_type, capacity, price_per_night, total_rooms) VALUES
(1, 1, 'Deluxe Sea View', 2, 8500, 20),
(2, 1, 'Family Suite', 4, 15000, 8),
(3, 2, 'Double', 2, 4200, 30),
(4, 2, 'Twin', 2, 3800, 25),
(5, 3, 'Cottage', 3, 3500, 12),
(6, 3, 'Double', 2, 2600, 15),
(7, 4, 'Hill View Double', 2, 4500, 10),
(8, 4, 'Group Room', 6, 7000, 5),
(9, 5, 'Deluxe King', 2, 6800, 18),
(10, 5, 'Executive Twin', 2, 6200, 14),
(11, 6, 'Pool Villa', 2, 18500, 6),
(12, 6, 'Garden Room', 2, 9200, 16);

INSERT INTO flights (flight_id, airline, flight_no, from_city, to_city, departure_time, arrival_time, price, seats_available) VALUES
(1, 'Biman Bangladesh', 'BG-433', 'Dhaka', 'Cox''s Bazar', '2027-02-10 08:00:00', '2027-02-10 09:10:00', 6500, 42),
(2, 'US-Bangla Airlines', 'BS-141', 'Dhaka', 'Cox''s Bazar', '2027-02-10 13:30:00', '2027-02-10 14:40:00', 5900, 35),
(3, 'Novoair', 'VQ-927', 'Dhaka', 'Sylhet', '2027-02-12 09:15:00', '2027-02-12 10:10:00', 4800, 28),
(4, 'Biman Bangladesh', 'BG-601', 'Dhaka', 'Sylhet', '2027-02-12 16:00:00', '2027-02-12 16:55:00', 5200, 31),
(5, 'US-Bangla Airlines', 'BS-307', 'Dhaka', 'Kuala Lumpur', '2027-03-05 22:30:00', '2027-03-06 04:45:00', 28500, 54),
(6, 'Biman Bangladesh', 'BG-086', 'Dhaka', 'Singapore', '2027-03-06 08:20:00', '2027-03-06 14:35:00', 34200, 47);

INSERT INTO guides (guide_id, full_name, email, phone, language, experience_years, daily_fee) VALUES
(1, 'Ariful Islam', 'arif@wanderbd.test', '01711111111', 'Bangla, English', 8, 3000),
(2, 'Nusrat Jahan', 'nusrat@wanderbd.test', '01822222222', 'Bangla, English, Hindi', 6, 2800),
(3, 'Bikash Chakma', 'bikash@wanderbd.test', '01933333333', 'Bangla, Chakma, English', 10, 3200),
(4, 'Rahim Uddin', 'rahim@wanderbd.test', '01644444444', 'Bangla, English', 12, 3500),
(5, 'Siti Rahayu', 'siti@wanderbd.test', '00625555555', 'English, Indonesian', 7, 6500);

INSERT INTO tour_schedules (schedule_id, package_id, guide_id, start_date, end_date, seats_total, seats_booked, status) VALUES
(1, 1, 1, '2027-02-10', '2027-02-12', 30, 4, 'open'),
(2, 2, 2, '2027-02-14', '2027-02-16', 25, 6, 'open'),
(3, 3, 3, '2027-02-18', '2027-02-20', 20, 3, 'open'),
(4, 4, 4, '2027-02-12', '2027-02-13', 25, 0, 'open'),
(5, 5, 4, '2027-02-20', '2027-02-22', 20, 2, 'open'),
(6, 6, 5, '2027-03-05', '2027-03-09', 10, 2, 'open'),
(7, 1, 2, '2027-03-01', '2027-03-03', 30, 0, 'open'),
(8, 8, 3, '2027-03-10', '2027-03-13', 18, 0, 'open');

INSERT INTO coupons (coupon_id, code, discount_percent, valid_from, valid_to, max_uses, used_count, is_active) VALUES
(1, 'WELCOME10', 10.00, '2026-01-01', '2027-12-31', 500, 3, TRUE),
(2, 'EID15', 15.00, '2027-03-01', '2027-04-15', 200, 0, TRUE),
(3, 'STUDENT5', 5.00, '2026-01-01', '2027-12-31', 1000, 12, TRUE);

-- One confirmed demo booking for the customer account
INSERT INTO bookings (booking_id, user_id, schedule_id, coupon_id, num_people, total_amount, status) VALUES
(1, 2, 1, 1, 2, 22500.00, 'confirmed'),
(2, 3, 3, NULL, 3, 29700.00, 'confirmed'),
(3, 4, 2, NULL, 2, 31600.00, 'pending');

INSERT INTO booking_travelers (booking_id, full_name, age, gender, passport_no, nationality) VALUES
(1, 'Raihan Mahim', 24, 'male', 'BX0123456', 'Bangladeshi'),
(1, 'Mahim Rahman', 22, 'male', NULL, 'Bangladeshi');

INSERT INTO hotel_bookings (booking_id, room_id, check_in, check_out, rooms_booked, total_price) VALUES
(1, 3, '2027-02-10', '2027-02-12', 1, 8400.00);

INSERT INTO payments (booking_id, amount, payment_method, transaction_id, status) VALUES
(1, 30900.00, 'bkash', 'TXNDEMO0001', 'success'),
(2, 29700.00, 'card', 'TXNDEMO0002', 'success');

INSERT INTO reviews (user_id, package_id, rating, comment) VALUES
(2, 1, 5, 'Amazing trip! The Marine Drive journey and sunset at Inani beach were unforgettable.'),
(3, 3, 5, 'Waking up above the clouds in Sajek felt like a dream. Guide was excellent.'),
(4, 2, 4, 'Saint Martin is beautiful. Ship journey was long but totally worth it.'),
(3, 1, 4, 'Great package for the price. Hotel food could be better.'),
(4, 6, 5, 'Bali honeymoon was perfectly organized, every day was special.');

INSERT INTO wishlist (user_id, package_id) VALUES
(2, 6),
(2, 3);

INSERT INTO inquiries (user_id, name, email, subject, message, status) VALUES
(NULL, 'Shakib Ahmed', 'shakib@example.com', 'Group booking discount', 'We are 15 people planning a Sajek tour. Do you offer any group discount?', 'new'),
(2, 'Raihan Mahim', 'customer@wanderbd.test', 'Bali visa help', 'Does the Bali package include visa processing support?', 'replied');
