<?php
include(__DIR__ . "/../config/db.php");


session_unset();
session_destroy();


header("Location: /stock_SMAS/stock.php?page=dashboard");
exit();