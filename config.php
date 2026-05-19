<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=dmtrpuhovg;charset=utf8",
    "dmtrpuhovg",
    "Puhov422549"
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);