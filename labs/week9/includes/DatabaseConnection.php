<?php
$connection = new PDO('mysql:host=127.0.0.1;port=3306;dbname=mrnam;charset=utf8mb4', 'root', '');
$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
