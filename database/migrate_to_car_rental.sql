-- Migration: Add car rental fields to existing equipment table
-- Run: mysql -u root equipment_rental < migrate_to_car_rental.sql

ALTER TABLE equipment
    ADD COLUMN daily_rate DECIMAL(10,2) DEFAULT 50.00 AFTER available_qty,
    ADD COLUMN image VARCHAR(500) DEFAULT NULL AFTER daily_rate,
    ADD COLUMN passengers INT DEFAULT 5 AFTER image,
    ADD COLUMN fuel_type VARCHAR(50) DEFAULT 'Petrol' AFTER passengers,
    ADD COLUMN transmission VARCHAR(50) DEFAULT 'Automatic' AFTER fuel_type;
