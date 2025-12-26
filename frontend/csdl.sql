
CREATE TABLE loaisp(
	id_loai INT AUTO_INCREMENT PRIMARY KEY,
    ten_loai VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE hang(
	id_hang INT AUTO_INCREMENT PRIMARY KEY,
    ten_hang VARCHAR(100) NOT NULL UNIQUE
);
CREATE TABLE sanpham(
	id_sp INT AUTO_INCREMENT PRIMARY KEY,
    id_loai INT,
    id_hang INT,
    ten_sp VARCHAR(100) NOT NULL,
    ten_hang INT,
    dia_chi VARCHAR(100) NOT NULL,
    gia INT NOT NULL,
    nam_sx varchar(10,)
    FOREIGN KEY (id_hang) REFERENCES hang(id_hang),
    FOREIGN KEY (id_loai) REFERENCES loaisp(id_loai)
    
);

CREATE TABLE giohang(
	id INT AUTO_INCREMENT PRIMARY KEY,
    id_sp INT NOT NULL UNIQUE,
    ten_sp VARCHAR(100) NOT NULL,
    ten_hang INT,
    dia_chi VARCHAR(100) NOT NULL,
    gia INT NOT NULL,
    FOREIGN KEY (id_sp) REFERENCES sanpham(id_sp)
    
);
CREATE TABLE users(
	id_users INT AUTO_INCREMENT PRIMARY KEY,
	userId VARCHAR(100) NOT NULL UNIQUE,
	password VARCHAR(100) NOT NULL,
	level INT NOT NULL
);