# MySQL 8 co san du lieu bookstore, cau hinh tuong thich PHP 5.6
FROM mysql:8.0

ENV MYSQL_DATABASE=bookstore_vn

# File SQL tu dong nap o lan chay dau tien
COPY database/bookstore.sql /docker-entrypoint-initdb.d/bookstore.sql

# PHP 5.6 khong ho tro caching_sha2_password va utf8mb4; sql-mode rong cho ngay '0000-00-00'
CMD ["mysqld", "--default-authentication-plugin=mysql_native_password", "--character-set-server=utf8", "--collation-server=utf8_unicode_ci", "--sql-mode="]
