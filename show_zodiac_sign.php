<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('layouts/header.php');

$data_nascimento = $_POST['data_nascimento'] ?? '';
$signos = simplexml_load_file('signos.xml');
$resultado = null;

if ($data_nascimento) {
    $data = DateTime::createFromFormat('Y-m-d', $data_nascimento);
    $dia = (int)$data->format('d');
    $mes = (int)$data->format('m');

    foreach ($signos->signo as $signo) {
        list($diaInicio, $mesInicio) = explode('/', (string)$signo->dataInicio);
        list($diaFim, $mesFim) = explode('/', (string)$signo->dataFim);

        $diaInicio = (int)$diaInicio;
        $mesInicio = (int)$mesInicio;
        $diaFim = (int)$diaFim;
        $mesFim = (int)$mesFim;

        $dentroDoIntervalo = false;

        if (
            ($mes > $mesInicio || ($mes == $mesInicio && $dia >= $diaInicio)) &&
            ($mes < $mesFim || ($mes == $mesFim && $dia <= $diaFim))
        ) {
            $dentroDoIntervalo = true;
        }

        if ($mesInicio > $mesFim) {
            if (
                ($mes == $mesInicio && $dia >= $diaInicio) ||
                ($mes == $mesFim && $dia <= $diaFim) ||
                ($mes > $mesInicio || $mes < $mesFim)
            ) {
                $dentroDoIntervalo = true;
            }
        }

        if ($dentroDoIntervalo) {
            $resultado = $signo;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado do Signo</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <?php if ($resultado): ?>
                    <div class="card shadow-lg border-0 rounded-4 p-4 text-center">
                        <div class="card-body">
                            <h2 class="card-title text-primary fw-bold mb-3">
                                Seu signo é: <?= htmlspecialchars($resultado->signoNome); ?> ♈
                            </h2>
                            <p class="card-text text-secondary fs-5 mb-4">
                                <?= htmlspecialchars($resultado->descricao); ?>
                            </p>
                            <a href="index.php" class="btn btn-outline-primary px-4">🔙 Voltar</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card shadow-sm border-0 rounded-4 p-4 text-center">
                        <div class="card-body">
                            <h4 class="text-danger mb-3">😕 Não foi possível determinar o signo.</h4>
                            <a href="index.php" class="btn btn-outline-secondary px-4">Tentar novamente</a>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</body>
</html>
