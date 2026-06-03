<?php
require_once __DIR__ . '/includes/auth.php';
destruirSessao();
header('Location: login.php');
exit;
