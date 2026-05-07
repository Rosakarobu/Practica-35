<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ejercicio 35 - Rosa Karina Rosas Burgueño</title>

  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: Georgia, serif;
      background-color: #fff0f5;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .tarjeta {
      background-color: #fbeaf0;
      border: 1px solid #f4c0d1;
      border-radius: 16px;
      padding: 2.5rem 2rem;
      width: 100%;
      max-width: 420px;
    }

    h1 { font-size: 22px; color: #72243e; margin-bottom: 0.25rem; }
    p.subtitulo { font-size: 13px; color: #993556; margin-bottom: 1.75rem; }

    label {
      display: block;
      font-size: 13px;
      font-weight: bold;
      color: #72243e;
      margin-bottom: 6px;
    }

    input[type="number"] {
      width: 100%;
      padding: 10px 14px;
      font-size: 16px;
      border: 1px solid #f4c0d1;
      border-radius: 8px;
      background-color: #fff6f9;
      color: #4b1528;
      outline: none;
      margin-bottom: 1.25rem;
    }

    input[type="number"]:focus { border-color: #d4537e; }

    button {
      width: 100%;
      padding: 11px;
      font-size: 15px;
      font-weight: bold;
      background-color: #f4c0d1;
      color: #4b1528;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }

    button:hover { background-color: #ed93b1; }

    .resultado {
      margin-top: 1.5rem;
      background-color: #fff0f5;
      border: 1px solid #f4c0d1;
      border-radius: 10px;
      padding: 1rem 1.25rem;
    }

    .resultado p.etiqueta { font-size: 12px; color: #993556; margin-bottom: 10px; }

    .bloques {
      display: flex;
      gap: 10px;
      margin-bottom: 10px;
    }

    .bloque {
      flex: 1;
      background-color: #fbeaf0;
      border: 1px solid #f4c0d1;
      border-radius: 8px;
      padding: 10px 6px;
      text-align: center;
    }

    .bloque span.numero {
      display: block;
      font-size: 28px;
      font-weight: bold;
      color: #72243e;
    }

    .bloque span.unidad {
      display: block;
      font-size: 11px;
      color: #993556;
      margin-top: 2px;
    }

    .resultado p.frase {
      font-size: 13px;
      font-weight: bold;
      color: #72243e;
    }
  </style>
</head>
<body>

  <div class="tarjeta">
    <h1>Convertidor de tiempo</h1>
    <p class="subtitulo">Ingresa un número de segundos y lo convierto</p>

    <form method="POST" action="">
      <label for="segundos">Total de segundos</label>
      <input type="number" id="segundos" name="segundos" placeholder="Ej: 3661" min="0"
             value="<?php echo isset($_POST['segundos']) ? htmlspecialchars($_POST['segundos']) : ''; ?>" />

      <button type="submit">Convertir</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

      $total = trim($_POST["segundos"]);

      if ($total === "" || !is_numeric($total) || (int)$total < 0) {
        echo '<div class="resultado">
                <p class="etiqueta">Error</p>
                <p class="frase">Por favor ingresa un número válido de segundos.</p>
              </div>';
      } else {
        $total = (int)$total;

        $horas   = intdiv($total, 3600);
        $minutos = intdiv($total % 3600, 60);
        $segs    = $total % 60;

        echo '
        <div class="resultado">
          <p class="etiqueta">Resultado</p>
          <div class="bloques">
            <div class="bloque">
              <span class="numero">' . $horas . '</span>
              <span class="unidad">horas</span>
            </div>
            <div class="bloque">
              <span class="numero">' . $minutos . '</span>
              <span class="unidad">minutos</span>
            </div>
            <div class="bloque">
              <span class="numero">' . $segs . '</span>
              <span class="unidad">segundos</span>
            </div>
          </div>
          <p class="frase">' . $total . ' segundos corresponden a ' . $horas . 'h, ' . $minutos . 'm y ' . $segs . 's</p>
        </div>';
      }
    }
    ?>

  </div>

</body>
</html>
