<?php
session_start();

// zrušení všech session proměnných
session_unset();

// zničení session
session_destroy();

// přesměrování na login / homepage
header("Location: ../raveIndexFile.php");
exit;