
CREATE TABLE employee (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(100),
    specialty VARCHAR(100),
    status VARCHAR(20),
    value DECIMAL(10,2),
    PRIMARY KEY (id)
);

CREATE TABLE service (
    id INT NOT NULL AUTO_INCREMENT,
    id_employee INT,
    description TEXT,
    name_func VARCHAR(50),
    value_un DECIMAL(10,2),
    status VARCHAR(50),
    PRIMARY KEY (id),
    FOREIGN KEY (id_employee) REFERENCES employee(id)
);

CREATE TABLE address (    
    id INT NOT NULL AUTO_INCREMENT,
    address VARCHAR(100),
    address_number VARCHAR(20),
    complemento VARCHAR(100),
    district VARCHAR(100),
    city VARCHAR(100),
    state VARCHAR(50),
    cep VARCHAR(20),
    PRIMARY KEY (id)
);

CREATE TABLE customer (
    id INT NOT NULL AUTO_INCREMENT,
    id_address INT,
    name VARCHAR(100),
    phone VARCHAR(20),
    date_nasc DATE,
    nickname VARCHAR(100),
    status VARCHAR(20),
    PRIMARY KEY (id),
    FOREIGN KEY (id_address) REFERENCES address(id)
);

CREATE TABLE appointment (
    id INT NOT NULL AUTO_INCREMENT,
    id_customer INT,
    id_employee INT,
    id_service INT,
    day_appointment DATE,
    time_appointment TIME,
    value_service DECIMAL(10,2),
    status VARCHAR(20),
    PRIMARY KEY (id),
    FOREIGN KEY (id_customer) REFERENCES customer(id),
    FOREIGN KEY (id_employee) REFERENCES employee(id),
    FOREIGN KEY (id_service) REFERENCES service(id)
);

CREATE TABLE billing (
    id INT NOT NULL AUTO_INCREMENT,
    id_appointment INT NOT NULL,
    payment_method VARCHAR(20) NOT NULL,
    value DECIMAL(10,2) NOT NULL,
    amount_received DECIMAL(10,2) NOT NULL,
    change_value DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (id_appointment) REFERENCES appointment(id)
);

