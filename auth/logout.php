<?php
session_start();
session_destroy();
header('Location: /majerwa/auth/login.php');
exit;