<?php

$password = "iqbal"; // password asli

$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password Asli : " . $password . "<br><br>";
echo "Password Hash : <br>";
echo $hash;
