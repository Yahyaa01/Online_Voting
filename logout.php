<?php
require_once 'config/functions.php';
session_destroy();
header("Location: login.php");
exit();
?>