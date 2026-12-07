<?php

require_once __DIR__ . "/bootstrap.php";

session_destroy();

db_commit();

header("Location: login.php");

exit;

?>