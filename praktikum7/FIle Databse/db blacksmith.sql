CREATE DATABASE blacksmith
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE blacksmith;

CREATE TABLE senjata (
    id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama   VARCHAR(150) NOT NULL,
    pembuat VARCHAR(100) NOT NULL,
    dibeli   SMALLINT UNSIGNED NOT NULL,
    stok    INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
);

INSERT INTO senjata (nama, pembuat, dibeli, stok)
VALUES ('katana Honjō Masamune', 'Gorō Nyūdō Masamune', 7, 3),
	('Keris Mpu Gandring', 'Mpu Gandring', 15, 7),
	('Pedang Ulfberht', 'Ulfberht', 25, 12),
	('Pedang Andrea Ferrara', 'Andrea Ferrara', 2, 14),
	('pedang Shamshir Assadullah', 'Assadullah Isfahani', 18, 2);

SELECT * FROM senjata;

INSERT INTO senjata (nama, pembuat, dibeli, stok)
VALUES ('Keris Kanjeng Kyai Sengkelat', 'Mpu Supa Mandrangi', '12', '0')