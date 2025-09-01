<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Generador de Contraseñas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card p-4 shadow-sm">
        <h2 class="mb-4 text-center">Generador de Contraseñas</h2>
        <form method="post">
            <div class="mb-3">
                <input type="number" name="longitud" placeholder="Longitud de la contraseña" class="form-control" required>
            </div>
            <div class="form-check">
                <input type="checkbox" name="mayusculas" class="form-check-input" id="mayusculas">
                <label class="form-check-label" for="mayusculas">Incluir mayúsculas</label>
            </div>
            <div class="form-check">
                <input type="checkbox" name="numeros" class="form-check-input" id="numeros">
                <label class="form-check-label" for="numeros">Incluir números</label>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" name="simbolos" class="form-check-input" id="simbolos">
                <label class="form-check-label" for="simbolos">Incluir símbolos</label>
            </div>
            <button type="submit" name="generar" class="btn btn-primary w-100">Generar</button>
        </form>

        <?php
        if (isset($_POST['generar'])) {
            $longitud = $_POST['longitud'];
            $caracteres = 'abcdefghijklmnopqrstuvwxyz';
            if (isset($_POST['mayusculas'])) $caracteres .= 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            if (isset($_POST['numeros'])) $caracteres .= '0123456789';
            if (isset($_POST['simbolos'])) $caracteres .= '!@#$%^&*()_+-=[]{}|;:,.<>?';

            $password = '';
            $max = strlen($caracteres) - 1;
            for ($i = 0; $i < $longitud; $i++) {
                $password .= $caracteres[random_int(0, $max)];
            }

            echo "<div class='alert alert-success mt-3 text-center'>Contraseña generada: <strong>$password</strong></div>";
        }
        ?>
    </div>
</div>
</body>
</html>
