<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Descubra o Seu Signo</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="text-center my-4">Descubra o Seu Signo</h2>
                <form action="show_zodiac_sign.php" method="GET">
                    <div class="mb-3">
                        <label for="birthdate" class="form-label">Data de Nascimento</label>
                        <input type="date" class="form-control" id="birthdate" name="birthdate" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Descobrir Signo</button>
                </form>
            </div>
        </div>
    </div>
</body>

<?php include 'footer.php'; ?>
</html>
