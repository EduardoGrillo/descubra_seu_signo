<?php include('layouts/header.php'); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Descubra seu Signo</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="container mt-5">

    <h1 class="text-center mb-4">Descubra seu Signo</h1>

    <form id="signo-form" method="POST" action="show_zodiac_sign.php" class="text-center">
        <div class="mb-3">
            <label for="data_nascimento" class="form-label">Data de Nascimento:</label>
            <input type="date" class="form-control w-50 mx-auto" id="data_nascimento" name="data_nascimento" required>
        </div>
        <button type="submit" class="btn btn-primary">Consultar</button>
    </form>

</body>
</html>
