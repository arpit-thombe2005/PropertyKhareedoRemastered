-- Migration script to create tables in Neon PostgreSQL
-- Run this script on your Neon database to create the required tables

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    Fname VARCHAR(100),
    Mname VARCHAR(100),
    Lname VARCHAR(100),
    email VARCHAR(255) UNIQUE NOT NULL,
    username VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    gender VARCHAR(20),
    phone VARCHAR(20),
    altPhone VARCHAR(20),
    reset_token VARCHAR(255),
    reset_expiry TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Properties table
CREATE TABLE IF NOT EXISTS Properties (
    id SERIAL PRIMARY KEY,
    city VARCHAR(100),
    p_type VARCHAR(100),
    p_name VARCHAR(255),
    price_lakhs INTEGER,
    image_url TEXT,
    p_address TEXT,
    p_status VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_users_email ON users(email);
CREATE INDEX IF NOT EXISTS idx_users_username ON users(username);
CREATE INDEX IF NOT EXISTS idx_users_reset_token ON users(reset_token);
CREATE INDEX IF NOT EXISTS idx_properties_city ON Properties(city);
CREATE INDEX IF NOT EXISTS idx_properties_type ON Properties(p_type);
CREATE INDEX IF NOT EXISTS idx_properties_price ON Properties(price_lakhs);
CREATE INDEX IF NOT EXISTS idx_properties_status ON Properties(p_status);

-- Add comments for documentation
COMMENT ON TABLE users IS 'User accounts table';
COMMENT ON TABLE Properties IS 'Property listings table';

