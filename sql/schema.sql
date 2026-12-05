-- TabSplit database schema
--   1. trip_members.contribution changed from DECIMAL(0,10) (invalid: scale > precision)
--      to DECIMAL(5,2), e.g. 33.33 for 33.33%.
--   2. users.password widened from VARCHAR(50) to VARCHAR(255)

CREATE DATABASE IF NOT EXISTS tabsplit;
USE tabsplit;

CREATE TABLE users (
    user_id        INT AUTO_INCREMENT PRIMARY KEY,
    given_name     VARCHAR(25)  NOT NULL,
    family_name    VARCHAR(25)  NOT NULL,
    email          VARCHAR(50)  NOT NULL UNIQUE,
    password       VARCHAR(255) NOT NULL,
    home_currency  VARCHAR(3)   NOT NULL DEFAULT 'USD'
);

CREATE TABLE trips (
    trip_id        INT AUTO_INCREMENT PRIMARY KEY,
    trip_nickname  VARCHAR(100) NOT NULL
);

CREATE TABLE trip_members (
    user_id      INT NOT NULL,
    trip_id      INT NOT NULL,
    contribution DECIMAL(5,2) NULL,
    PRIMARY KEY (user_id, trip_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (trip_id) REFERENCES trips(trip_id)
);

CREATE TABLE purchases (
    purchase_id        INT AUTO_INCREMENT PRIMARY KEY,
    user_id             INT NOT NULL,
    trip_id             INT NOT NULL,
    purchase_nickname   VARCHAR(100) NOT NULL,
    purchase_currency   VARCHAR(3) NOT NULL,
    purchase_date       DATE NOT NULL,
    exchange_rate       DECIMAL(18,8) NOT NULL,
    trip_cost           DECIMAL(10,2) NOT NULL,
    home_cost           DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (trip_id) REFERENCES trips(trip_id)
);
