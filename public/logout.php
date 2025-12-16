<?php
require_once __DIR__ . '/../src/Core/Auth.php';

\Core\Auth::logout();
header('Location: /login.php');
exit;
