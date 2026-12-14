<?php
// Doc cau hinh tu bien moi truong (Docker), neu khong co thi dung gia tri mac dinh (WAMP)
define("HOST", getenv("DB_HOST") ? getenv("DB_HOST") : "localhost");
define("DATABASE", getenv("DB_NAME") ? getenv("DB_NAME") : "bookstore_vn");
define("USERNAME", getenv("DB_USER") ? getenv("DB_USER") : "root");
define("PASSWORD", getenv("DB_PASS") !== false ? getenv("DB_PASS") : "");
