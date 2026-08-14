<?php

// Začínáme relaci, která umožňuje uchovávat a získávat data mezi stránkami
session_start();

// Kontrola, zda je uživatel přihlášen. Pokud není, přesměrujeme ho na úvodní stránku.
if (!isset($_SESSION['user_id'])) {

    // Pokud není uživatel přihlášen, přesměrujeme ho na /index.php
    header('Location: /RaveTrack/raveIndexFile.php');
    
    // Ukončíme skript, aby se neprováděl žádný další kód po přesměrování
    exit;
}

?>