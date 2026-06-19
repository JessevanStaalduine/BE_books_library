<?php

$password = "jesse"; // jouw test wachtwoord

$hash = password_hash($password, PASSWORD_DEFAULT);

echo $hash;

?>