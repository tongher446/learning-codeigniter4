use lcov2;

ALTER TABLE customers 
CONVERT TO CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;


-- docker exec -it mysql-container mysql -uroot -p lcov2 < /docker-entrypoint-initdb.d/000.init.sql