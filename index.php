<?php
require_once __DIR__ . '/config/init.php';

redirect(Auth::cekLogin() ? 'dashboard.php' : 'login.php');
