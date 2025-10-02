<?php
$newPassword = 'Benjamin123!';
$hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
echo $hashedPassword; // Copy this value and use it in your SQL update command.
?>