<?php

$length = (isset($_GET['password_length']) && is_numeric($_GET['password_length']) && $_GET['password_length'] >= 4) ? $_GET['password_length'] : 0;

function getLowerCase()
{
    $lowers = "abcdefghijklmnopqrstuvwxyz";

    $random = rand(0, strlen($lowers) - 1);

    return $lowers[$random];
}

function getUpperCase()
{
    $uppers = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";

    $random = rand(0, strlen($uppers) - 1);

    return $uppers[$random];
}

function getSpecialChar()
{
    $chars = "!#$%&'()*+,-./:;<=>?@[\]^_{|}~";

    $random = rand(0, strlen($chars) - 1);

    return $chars[$random];
}

function generatePassword(int $length = 4)
{

    $password = "";

    for ($i = 0; $i < $length; $i++) {
        $random = rand(1, 4);

        switch ($random) {
            case 1: {
                    $password .= getUpperCase();
                    break;
                }
            case 2: {
                    $password .= getLowerCase();
                    break;
                }
            case 3: {
                    $password .= rand(0, 9);
                    break;
                }
            case 4: {
                    $password .= getSpecialChar();
                    break;
                }
        }
    }

    session_start();
    $_SESSION['password'] = $password;
    header("Location: ./result.php");
}

if ($length != 0) {
    generatePassword($length);
}
