# Database Schema Diagram (19 tables)

GitHub renders this Mermaid ER diagram automatically.

```mermaid
erDiagram
    users ||--o{ bookings : makes
    users ||--o{ reviews : writes
    users ||--o{ wishlist : saves
    users ||--o{ inquiries : sends
    destinations ||--o{ tour_packages : has
    categories ||--o{ tour_packages : classifies
    tour_packages ||--o{ itineraries : contains
    tour_packages ||--o{ tour_schedules : departs
    tour_packages ||--o{ reviews : receives
    tour_packages ||--o{ wishlist : "saved in"
    destinations ||--o{ hotels : has
    hotels ||--o{ rooms : offers
    guides ||--o{ tour_schedules : leads
    tour_schedules ||--o{ bookings : "booked as"
    coupons ||--o{ bookings : discounts
    bookings ||--o{ booking_travelers : includes
    bookings ||--o{ hotel_bookings : "adds"
    rooms ||--o{ hotel_bookings : "booked in"
    bookings ||--o{ flight_bookings : "adds"
    flights ||--o{ flight_bookings : "booked in"
    bookings ||--o{ payments : "paid by"

    users {
        int user_id PK
        string full_name
        string email UK
        string password_hash
        string phone
        enum role
    }
    destinations {
        int destination_id PK
        string name
        string country
        string city
        string best_season
    }
    categories {
        int category_id PK
        string name UK
    }
    tour_packages {
        int package_id PK
        int destination_id FK
        int category_id FK
        string title
        int duration_days
        decimal base_price
    }
    itineraries {
        int itinerary_id PK
        int package_id FK
        int day_number
        string title
    }
    hotels {
        int hotel_id PK
        int destination_id FK
        string name
        decimal star_rating
    }
    rooms {
        int room_id PK
        int hotel_id FK
        string room_type
        int capacity
        decimal price_per_night
    }
    flights {
        int flight_id PK
        string airline
        string flight_no
        string from_city
        string to_city
        datetime departure_time
        decimal price
        int seats_available
    }
    guides {
        int guide_id PK
        string full_name
        string email UK
        string language
        int experience_years
        decimal daily_fee
    }
    tour_schedules {
        int schedule_id PK
        int package_id FK
        int guide_id FK
        date start_date
        date end_date
        int seats_total
        int seats_booked
    }
    coupons {
        int coupon_id PK
        string code UK
        decimal discount_percent
        date valid_from
        date valid_to
    }
    bookings {
        int booking_id PK
        int user_id FK
        int schedule_id FK
        int coupon_id FK
        int num_people
        decimal total_amount
        enum status
    }
    booking_travelers {
        int traveler_id PK
        int booking_id FK
        string full_name
        int age
        string passport_no
    }
    hotel_bookings {
        int hotel_booking_id PK
        int booking_id FK
        int room_id FK
        date check_in
        date check_out
        decimal total_price
    }
    flight_bookings {
        int flight_booking_id PK
        int booking_id FK
        int flight_id FK
        enum seat_class
        int passengers
        decimal total_price
    }
    payments {
        int payment_id PK
        int booking_id FK
        decimal amount
        enum payment_method
        string transaction_id UK
        enum status
    }
    reviews {
        int review_id PK
        int user_id FK
        int package_id FK
        int rating
        text comment
    }
    wishlist {
        int wishlist_id PK
        int user_id FK
        int package_id FK
    }
    inquiries {
        int inquiry_id PK
        int user_id FK
        string subject
        text message
        enum status
    }
```
