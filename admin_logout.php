<?php
// admin_logout.php

// Mulai session
session_start();

// Hancurkan semua data session
session_destroy();

// Redirect ke halaman utama
header("Location: index.php");
exit;
?>