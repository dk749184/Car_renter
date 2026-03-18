-- Car Rental Agency Database
-- Run this file to setup the database

CREATE DATABASE IF NOT EXISTS car_rental;
USE car_rental;

-- Customers Table
CREATE TABLE IF NOT EXISTS customers (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100)        NOT NULL,
    email       VARCHAR(150)        NOT NULL UNIQUE,
    phone       VARCHAR(15)         NOT NULL,
    password    VARCHAR(255)        NOT NULL,
    created_at  TIMESTAMP           DEFAULT CURRENT_TIMESTAMP
);

-- Agencies Table
CREATE TABLE IF NOT EXISTS agencies (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    agency_name   VARCHAR(150)      NOT NULL,
    email         VARCHAR(150)      NOT NULL UNIQUE,
    phone         VARCHAR(15)       NOT NULL,
    address       TEXT              NOT NULL,
    password      VARCHAR(255)      NOT NULL,
    created_at    TIMESTAMP         DEFAULT CURRENT_TIMESTAMP
);

-- Cars Table
CREATE TABLE IF NOT EXISTS cars (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    agency_id        INT             NOT NULL,
    vehicle_model    VARCHAR(100)    NOT NULL,
    vehicle_number   VARCHAR(20)     NOT NULL UNIQUE,
    seating_capacity INT             NOT NULL,
    rent_per_day     DECIMAL(10,2)   NOT NULL,
    is_available     TINYINT(1)      DEFAULT 1,
    created_at       TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (agency_id) REFERENCES agencies(id) ON DELETE CASCADE
);

-- Bookings Table
CREATE TABLE IF NOT EXISTS bookings (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    car_id        INT             NOT NULL,
    customer_id   INT             NOT NULL,
    start_date    DATE            NOT NULL,
    num_days      INT             NOT NULL,
    total_amount  DECIMAL(10,2)   NOT NULL,
    booked_at     TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (car_id)      REFERENCES cars(id)      ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);