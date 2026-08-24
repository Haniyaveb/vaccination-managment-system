<?php

session_start();

// Saare session variables remove
session_unset();

// Session destroy
session_destroy();

// Login page par bhejo
header("Location: ../index.php");
exit();

?>