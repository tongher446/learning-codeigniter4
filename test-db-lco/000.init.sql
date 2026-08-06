-- file: test-db-lco/001.insert.sql
--run this init file: docker exec -i lco_container mysql -u root -ptong123456 < ./test-db-lco/000.init.sql


use lcov2;
create table customers (
    id int primary key auto_increment,
    name varchar(100) not null,
    email varchar(100) not null unique,
    created_at timestamp default current_timestamp
);