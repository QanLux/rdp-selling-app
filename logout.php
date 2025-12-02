<?php
require_once 'includes/functions.php';

$result = logoutUser();
redirect('login.php');
?>
