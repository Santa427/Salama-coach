-- Updated Database Schema for Salama Coach
-- Version 2.0

-- Tables

CREATE TABLE IF NOT EXISTS Users (
    UserID INT PRIMARY KEY AUTO_INCREMENT,
    Username VARCHAR(50) NOT NULL,
    Email VARCHAR(100) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL,
    Created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS Seats (
    SeatID INT PRIMARY KEY AUTO_INCREMENT,
    CoachID INT NOT NULL,
    Color VARCHAR(20) NOT NULL,
    IsWomenOnly BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (CoachID) REFERENCES Coaches(CoachID)
);

CREATE TABLE IF NOT EXISTS Payments (
    PaymentID INT PRIMARY KEY AUTO_INCREMENT,
    UserID INT NOT NULL,
    SeatID INT NOT NULL,
    Amount DECIMAL(10, 2) NOT NULL,
    PaymentDate DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (UserID) REFERENCES Users(UserID),
    FOREIGN KEY (SeatID) REFERENCES Seats(SeatID)
);

CREATE TABLE IF NOT EXISTS Ratings (
    RatingID INT PRIMARY KEY AUTO_INCREMENT,
    UserID INT NOT NULL,
    SeatID INT NOT NULL,
    Rating INT CHECK(Rating >= 1 AND Rating <= 5),
    Review TEXT,
    Created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (UserID) REFERENCES Users(UserID),
    FOREIGN KEY (SeatID) REFERENCES Seats(SeatID)
);

CREATE TABLE IF NOT EXISTS Analytics (
    AnalyticsID INT PRIMARY KEY AUTO_INCREMENT,
    UserID INT,
    Date DATETIME DEFAULT CURRENT_TIMESTAMP,
    Action VARCHAR(255),
    FOREIGN KEY (UserID) REFERENCES Users(UserID)
);

CREATE TABLE IF NOT EXISTS Coaches (
    CoachID INT PRIMARY KEY AUTO_INCREMENT,
    CoachName VARCHAR(100) NOT NULL,
    Description TEXT
);

-- Additional indexes for advanced search
CREATE INDEX idx_username ON Users(Username);
CREATE INDEX idx_seat_color ON Seats(Color);
CREATE INDEX idx_payment_date ON Payments(PaymentDate);

-- Example of adding records in the Users table
-- INSERT INTO Users (Username, Email, Password) VALUES ('sampleuser', 'sampleemail@example.com', 'samplepassword');

-- Further modifications and enhancements to the schema can be made as requirements evolve.