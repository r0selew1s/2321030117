
create database if not exists dausachdientu;

-- nguoi_dung
create table if not exists nguoi_dung_sach_dt (
    id int auto_increment primary key,
    ten_dang_nhap varchar(50) not null,
    mat_khau varchar(30) not null,
    email varchar(50) not null,
    so_dien_thoai varchar(10) not null
);

-- sach
create table if not exists sach(
    id int auto_increment primary key,
    ten_phim varchar(100),
    thoi_luong int,
    nam int,
    gioi_thieu varchar(255),
    dao_dien_id int
);

-- sach_tac_gia
create table if not exists sach_tac_gia (
    id int auto_increment primary key,
    phim_id int not null,
    dien_vien_id int not null
);

-- tac_gia
create table if not exists tac_gia (
    id int auto_increment primary key,
    ten_dao_dien varchar(50),
);

-- quoc_gia
create table if not exists quoc_gia (
    id int auto_increment primary key,
    ten_quoc_gia varchar(50)
);