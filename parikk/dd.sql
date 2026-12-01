CREATE DATABASE IF NOT EXISTS parikk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE parikk;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    tel VARCHAR(30) NOT NULL,
    fio VARCHAR(150) NOT NULL
);

CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    price INT NOT NULL
);

CREATE TABLE IF NOT EXISTS masters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialty VARCHAR(150) NOT NULL
);

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    service_title VARCHAR(100) NOT NULL,
    master_name VARCHAR(100) NOT NULL,
    booking_date VARCHAR(20) NOT NULL,
    booking_time VARCHAR(10) NOT NULL,
    status VARCHAR(50) DEFAULT 'Подтверждена',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO services (title, description, price) VALUES
('Мужская стрижка', 'Классическая или модельная стрижка с мытьем головы и укладкой', 1000),
('Женская стрижка', 'Стрижка любой сложности, мытье головы и сушка по форме', 1500),
('Оформление бороды', 'Моделирование формы бороды машинкой и опасной бритвой', 700),
('Окрашивание волос', 'Стойкое окрашивание профессиональными красителями', 3000),
('Укладка и спа-уход', 'Вечерняя или повседневная укладка с восстанавливающей маской', 1200);

INSERT INTO masters (name, specialty) VALUES
('Иван Березов', 'Барбер, опыт 5 лет'),
('Анна Бревнова', 'Стилист-колорист, опыт 7 лет'),
('Олег Петрович', 'Мастер-универсал, опыт 3 года'),
('Елена Смирнова', 'Мастер по укладкам и уходу, опыт 4 года'),
('Дмитрий Козлов', 'Топ-барбер, опыт 6 лет');
