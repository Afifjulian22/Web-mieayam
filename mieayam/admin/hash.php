<?php
$password_admin_live = "adminku123"; 
$hash_yang_aman = password_hash($password_admin_live, PASSWORD_DEFAULT);


echo "Hash yang perlu disalin ke database: " . $hash_yang_aman;
?>