CREATE TABLE pet_nathalye (
    id_pet              int primary key auto_increment,
    tipo                varchar(10) not null,
    nome                varchar(50) not null,
    raca                varchar(30) not null,
    pelo                varchar(10) not null,
    cor                 varchar(20) not null,
    porte               varchar(12) not null,
    peso                decimal(10,3) not null,
    sexo                char(3) not null,
    data_nasc           date,
    temperamento        varchar(10),
    sociavel            varchar(30),
    data_cadastro       TIMESTAMP DEFAULT current_timestamp,
    data_atualizacao    TIMESTAMP DEFAULT current_timestamp ON UPDATE current_timestamp
)
engine="MyISAM" default charset="utf8mb4";  