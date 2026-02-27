<?php
session_start();
unset($_SESSION['login_change_message']);
error_log("Login message cleared from session");
?> 