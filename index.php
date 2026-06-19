<?php
require_once './functions.php';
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

        <div class="container mt-4">

            <?php if ($error != "") { ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $error; ?>
                </div>
            <?php  } ?>

            <h1>Genera una Password</h1>

            <form action="" class="d-flex flex-column gap-4">
                <div class="">
                    <label for="password_length" class="form-label">Lunghezza</label>
                    <input type="number" class="form-control" name="password_length" min=4 value="4">
                </div>

                <div class="row row-cols-2">

                    <div>
                        <input type="checkbox" class="btn-check" id="btncheck4" name="duplicates" checked>
                        <label class="btn btn-outline-primary" for="btncheck4">Ripetizioni</label>
                    </div>

                    <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                        <input type="checkbox" class="btn-check" id="btncheck1" name="letters" checked>
                        <label class="btn btn-outline-primary" for="btncheck1">Lettere</label>

                        <input type="checkbox" class="btn-check" id="btncheck2" name="numbers" checked>
                        <label class="btn btn-outline-primary" for="btncheck2">Numeri</label>

                        <input type="checkbox" class="btn-check" id="btncheck3" name="specialChars">
                        <label class="btn btn-outline-primary" for="btncheck3">Caratteri Speciali</label>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary py-4">Genera</button>
            </form>

        </div>

    </main>
    <!-- /.app-main -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>