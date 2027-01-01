<?php
include __DIR__ . '/../config.php';
start_secure_session();
session_unset();
session_destroy();
header("Location: ../login/");
exit;
