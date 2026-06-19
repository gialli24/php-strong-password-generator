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

function generatePassword(int $length = 4): string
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

    return $password;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Generator</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <main class="app-main">

        <div class="container">


            <h1>Password: <?php echo $length != 0 ? generatePassword($length) : "" ?></h1>

            <form action="">
                <div class="mb-3">
                    <label for="password_length" class="form-label">Lunghezza</label>
                    <input type="number" class="form-control" name="password_length" min=4 value="4">
                </div>

                <button type="submit" class="btn btn-primary">Genera</button>
            </form>

        </div>

    </main>
    <!-- /.app-main -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>