<?php
require 'config.php';
$_SESSION = []; session_destroy(); go('admin_login.php');
