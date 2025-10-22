create database rouah;
	use rouah;
	create table utilisateur(
		id INT AUTO_INCREMENT PRIMARY KEY,
		nom VARCHAR (100) NOT NULL,
		email VARCHAR(100) NOT NULL,
		passwords VARCHAR(50),
		role ENUM ('utilisateur','Admin') DEFAULT 'utilisateur'
	)ENGINE=InnoDB;