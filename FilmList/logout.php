<?php
include 'includes/init.php';

$auth->logout();

header('location: login.php');
exit;
