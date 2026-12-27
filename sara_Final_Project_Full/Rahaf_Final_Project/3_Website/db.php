<?php
// db.php: connects to MySQL (WAMP default: user root, no password)
$db = new PDO("mysql:host=localhost;dbname=training_form;charset=utf8mb4", "root", "");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
