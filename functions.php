<?php

$length = (isset($_GET['password_length']) && is_numeric($_GET['password_length']) && $_GET['password_length'] >= 4) ? $_GET['password_length'] : 0;

$error = "";

if ($length != 0) {

    if (!isset($_GET["letters"]) && !isset($_GET["numbers"]) && !isset($_GET["specialChars"])) {
        $error = "La password deve contenere almeno una delle scelte sottostanti.";
        return;
    }

    $letters = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $numbers = "0123456789";
    $specialChars = "!£$%&/()=?^[]*.,:;-_|\<>*-+§°ç{}";

    $chars = "";

    if (isset($_GET["letters"]) && $_GET["letters"] == "on") {
        $chars .= $letters;
    }

    if (isset($_GET["numbers"]) && $_GET["numbers"] == "on") {
        $chars .= $numbers;
    }

    if (isset($_GET["specialChars"]) && $_GET["specialChars"] == "on") {
        $chars .= $specialChars;
    }

    $password = "";

    for ($i = 0; $i < $length; $i++) {
        $newChar = "";

        if (!isset($_GET['duplicates']) || $_GET["duplicates"] != "on") {
            do {
                $rand = rand(0, strlen($chars) - 1);
                $newChar = $chars[$rand];
            } while (str_contains(strtolower($password), strtolower($newChar)));
        } else {
            $rand = rand(0, strlen($chars) - 1);
            $newChar = $chars[$rand];
        }

        $password .= $newChar;
    }

    session_start();
    $_SESSION['password'] = $password;
    header("Location: ./result.php");
}
