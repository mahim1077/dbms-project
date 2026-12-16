-- ============================================================
-- Travel Agency Website - MySQL Database Schema
-- 19 tables, designed for 25 pages (each page = its own query)
-- MySQL 8.0+ / MariaDB 10.4+
-- ============================================================

CREATE DATABASE IF NOT EXISTS travel_agency
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE travel_agency;

-- ---------- 1. Users ----------
CREATE TABLE users (
  user_id       INT AUTO_INCREMENT PRIMARY KEY,
  full_name     VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  phone         VARCHAR(20),
  role          ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- 2. Tour catalogue ----------
CREATE TABLE destinations (
  destination_id INT AUTO_INCREMENT PRIMARY KEY,
  name           VARCHAR(100) NOT NULL,
  country        VARCHAR(100) NOT NULL,
  city           VARCHAR(100),
  description    TEXT,
  image_url      VARCHAR(255),
  best_season    VARCHAR(100)
) ENGINE=InnoDB;

CREATE TABLE categories (
  category_id INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(80) NOT NULL UNIQUE,   -- e.g. Beach, Mountain, Honeymoon, Adventure
  description VARCHAR(255)
) ENGINE=InnoDB;

CREATE TABLE tour_packages (
  package_id     INT AUTO_INCREMENT PRIMARY KEY,
  destination_id INT NOT NULL,
  category_id    INT NOT NULL,
  title          VARCHAR(150) NOT NULL,
  description    TEXT,
  duration_days  INT NOT NULL CHECK (duration_days > 0),
  base_price     DECIMAL(10,2) NOT NULL CHECK (base_price >= 0),  -- per person
  max_people     INT NOT NULL DEFAULT 20,
  image_url      VARCHAR(255),
  status         ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pkg_destination FOREIGN KEY (destination_id)
    REFERENCES destinations(destination_id) ON DELETE RESTRICT,
  CONSTRAINT fk_pkg_category FOREIGN KEY (category_id)
    REFERENCES categories(category_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE itineraries (
  itinerary_id INT AUTO_INCREMENT PRIMARY KEY,
  package_id   INT NOT NULL,
  day_number   INT NOT NULL CHECK (day_number > 0),
  title        VARCHAR(150) NOT NULL,
  description  TEXT,
  UNIQUE KEY uq_itinerary_day (package_id, day_number),
  CONSTRAINT fk_itinerary_package FOREIGN KEY (package_id)
    REFERENCES tour_packages(package_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- 3. Hotels & rooms ----------
CREATE TABLE hotels (
  hotel_id       INT AUTO_INCREMENT PRIMARY KEY,
  destination_id INT NOT NULL,
  name           VARCHAR(150) NOT NULL,
  address        VARCHAR(255),
  star_rating    DECIMAL(2,1) CHECK (star_rating BETWEEN 1 AND 5),
  description    TEXT,
  image_url      VARCHAR(255),
  CONSTRAINT fk_hotel_destination FOREIGN KEY (destination_id)
    REFERENCES destinations(destination_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE rooms (
  room_id         INT AUTO_INCREMENT PRIMARY KEY,
  hotel_id        INT NOT NULL,
  room_type       VARCHAR(50) NOT NULL,      -- Single, Double, Deluxe, Suite
  capacity        INT NOT NULL CHECK (capacity > 0),
  price_per_night DECIMAL(10,2) NOT NULL CHECK (price_per_night >= 0),
  total_rooms     INT NOT NULL DEFAULT 1,
  CONSTRAINT fk_room_hotel FOREIGN KEY (hotel_id)
    REFERENCES hotels(hotel_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- 4. Flights & guides ----------
CREATE TABLE flights (
  flight_id       INT AUTO_INCREMENT PRIMARY KEY,
  airline         VARCHAR(100) NOT NULL,
  flight_no       VARCHAR(20) NOT NULL,
  from_city       VARCHAR(100) NOT NULL,
  to_city         VARCHAR(100) NOT NULL,
  departure_time  DATETIME NOT NULL,
  arrival_time    DATETIME NOT NULL,
  price           DECIMAL(10,2) NOT NULL CHECK (price >= 0),
  seats_available INT NOT NULL DEFAULT 0 CHECK (seats_available >= 0),
  UNIQUE KEY uq_flight_departure (flight_no, departure_time),
  CHECK (arrival_time > departure_time)
) ENGINE=InnoDB;

CREATE TABLE guides (
  guide_id         INT AUTO_INCREMENT PRIMARY KEY,
  full_name        VARCHAR(100) NOT NULL,
  email            VARCHAR(150) NOT NULL UNIQUE,
  phone            VARCHAR(20),
  language         VARCHAR(100),             -- e.g. 'Bangla, English'
  experience_years INT NOT NULL DEFAULT 0,
  daily_fee        DECIMAL(10,2) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- ---------- 5. Tour schedules (departures) ----------
CREATE TABLE tour_schedules (
  schedule_id  INT AUTO_INCREMENT PRIMARY KEY,
  package_id   INT NOT NULL,
  guide_id     INT NULL,
  start_date   DATE NOT NULL,
  end_date     DATE NOT NULL,
  seats_total  INT NOT NULL CHECK (seats_total > 0),
  seats_booked INT NOT NULL DEFAULT 0 CHECK (seats_booked >= 0),
  status       ENUM('open','full','completed','cancelled') NOT NULL DEFAULT 'open',
  CHECK (end_date >= start_date),
  CHECK (seats_booked <= seats_total),
  CONSTRAINT fk_schedule_package FOREIGN KEY (package_id)
    REFERENCES tour_packages(package_id) ON DELETE RESTRICT,
  CONSTRAINT fk_schedule_guide FOREIGN KEY (guide_id)
    REFERENCES guides(guide_id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- 6. Coupons ----------
CREATE TABLE coupons (
  coupon_id        INT AUTO_INCREMENT PRIMARY KEY,
  code             VARCHAR(30) NOT NULL UNIQUE,
  discount_percent DECIMAL(5,2) NOT NULL CHECK (discount_percent BETWEEN 0 AND 100),
  valid_from       DATE NOT NULL,
  valid_to         DATE NOT NULL,
  max_uses         INT NOT NULL DEFAULT 100,
  used_count       INT NOT NULL DEFAULT 0,
  is_active        BOOLEAN NOT NULL DEFAULT TRUE,
  CHECK (valid_to >= valid_from)
) ENGINE=InnoDB;

-- ---------- 7. Bookings ----------
CREATE TABLE bookings (
  booking_id   INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  schedule_id  INT NOT NULL,
  coupon_id    INT NULL,
  booking_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  num_people   INT NOT NULL CHECK (num_people > 0),
  total_amount DECIMAL(12,2) NOT NULL CHECK (total_amount >= 0),
  status       ENUM('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  CONSTRAINT fk_booking_user FOREIGN KEY (user_id)
    REFERENCES users(user_id) ON DELETE RESTRICT,
  CONSTRAINT fk_booking_schedule FOREIGN KEY (schedule_id)
    REFERENCES tour_schedules(schedule_id) ON DELETE RESTRICT,
  CONSTRAINT fk_booking_coupon FOREIGN KEY (coupon_id)
    REFERENCES coupons(coupon_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE booking_travelers (
  traveler_id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id  INT NOT NULL,
  full_name   VARCHAR(100) NOT NULL,
  age         INT CHECK (age BETWEEN 0 AND 120),
  gender      ENUM('male','female','other'),
  passport_no VARCHAR(50),
  nationality VARCHAR(80),
  CONSTRAINT fk_traveler_booking FOREIGN KEY (booking_id)
    REFERENCES bookings(booking_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE hotel_bookings (
  hotel_booking_id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id       INT NOT NULL,
  room_id          INT NOT NULL,
  check_in         DATE NOT NULL,
  check_out        DATE NOT NULL,
  rooms_booked     INT NOT NULL DEFAULT 1 CHECK (rooms_booked > 0),
  total_price      DECIMAL(12,2) NOT NULL CHECK (total_price >= 0),
  CHECK (check_out > check_in),
  CONSTRAINT fk_hb_booking FOREIGN KEY (booking_id)
    REFERENCES bookings(booking_id) ON DELETE CASCADE,
  CONSTRAINT fk_hb_room FOREIGN KEY (room_id)
    REFERENCES rooms(room_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE flight_bookings (
  flight_booking_id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id        INT NOT NULL,
  flight_id         INT NOT NULL,
  seat_class        ENUM('economy','business') NOT NULL DEFAULT 'economy',
  passengers        INT NOT NULL CHECK (passengers > 0),
  total_price       DECIMAL(12,2) NOT NULL CHECK (total_price >= 0),
  UNIQUE KEY uq_booking_flight (booking_id, flight_id),
  CONSTRAINT fk_fb_booking FOREIGN KEY (booking_id)
    REFERENCES bookings(booking_id) ON DELETE CASCADE,
  CONSTRAINT fk_fb_flight FOREIGN KEY (flight_id)
    REFERENCES flights(flight_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------- 8. Payments ----------
CREATE TABLE payments (
  payment_id     INT AUTO_INCREMENT PRIMARY KEY,
  booking_id     INT NOT NULL,
  amount         DECIMAL(12,2) NOT NULL CHECK (amount > 0),
  payment_method ENUM('card','bkash','nagad','bank','cash') NOT NULL,
  transaction_id VARCHAR(100) NOT NULL UNIQUE,
  payment_date   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status         ENUM('pending','success','failed','refunded') NOT NULL DEFAULT 'pending',
  CONSTRAINT fk_payment_booking FOREIGN KEY (booking_id)
    REFERENCES bookings(booking_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------- 9. Reviews, wishlist, inquiries ----------
CREATE TABLE reviews (
  review_id  INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NOT NULL,
  package_id INT NOT NULL,
  rating     INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
  comment    TEXT,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_review_user_package (user_id, package_id),
  CONSTRAINT fk_review_user FOREIGN KEY (user_id)
    REFERENCES users(user_id) ON DELETE CASCADE,
  CONSTRAINT fk_review_package FOREIGN KEY (package_id)
    REFERENCES tour_packages(package_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE wishlist (
  wishlist_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  package_id  INT NOT NULL,
  added_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_wishlist_user_package (user_id, package_id),
  CONSTRAINT fk_wishlist_user FOREIGN KEY (user_id)
    REFERENCES users(user_id) ON DELETE CASCADE,
  CONSTRAINT fk_wishlist_package FOREIGN KEY (package_id)
    REFERENCES tour_packages(package_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE inquiries (
  inquiry_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT NULL,                        -- NULL = guest visitor
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL,
  subject    VARCHAR(150) NOT NULL,
  message    TEXT NOT NULL,
  status     ENUM('new','replied','closed') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_inquiry_user FOREIGN KEY (user_id)
    REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;
