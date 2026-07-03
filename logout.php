<?php

require_once __DIR__ . '/lib/auth.php';

startSession();
logout();

header('Location: ' . url('index.php'));
exit;
