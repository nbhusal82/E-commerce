<?php
$plainPassword = "Myadmin383";
$hash = password_hash($plainPassword, PASSWORD_DEFAULT);
echo $hash;
?>
