<?php

declare(strict_types=1);

class Auth
{
    public static function isLoggedIn()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: sigh-in.php");
            exit;
        }
    }
}
