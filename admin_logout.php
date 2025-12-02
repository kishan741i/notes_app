<?php
include "auth.php";
logout();
header("Location: admin_login.php?message=Logged out successfully");
exit();

