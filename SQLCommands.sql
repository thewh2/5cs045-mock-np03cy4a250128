# to create a table
CREATE TABLE exam_snacks (
    snackID INT AUTO_INCREMENT PRIMARY KEY,
    snackName VARCHAR(100) NOT NULL,
    price DECIMAL(6, 2) NOT NULL
);


# to insert dummy data
INSERT INTO exam_snacks (snackName, price)
VALUES ('Apple', 0.99),
('Banana', 0.59),
('Cherry', 1.29),
('Date', 0.79),
('Elderberry', 1.99);


