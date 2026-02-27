<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica formularios - Santiago Software</title>
    <style>
        :root {
            --primary: #2c3e50;
            --accent: #3498db;
            --success: #27ae60;
            --danger: #e74c3c;
            --light: #ecf0f1;
        }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #bdc3c7; margin: 0; padding: 20px; }
        .main-wrapper { max-width: 900px; margin: auto; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        h1 { text-align: center; color: var(--primary); text-transform: uppercase; letter-spacing: 2px; border-bottom: 4px solid var(--accent); padding-bottom: 10px; }
        h2 { background: var(--primary); color: white; padding: 10px; border-radius: 5px; font-size: 1.2rem; margin-top: 30px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; padding: 20px; border: 1px solid #ddd; border-radius: 10px; }
        .full-width { grid-column: span 2; }
        input { padding: 12px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem; }
        input[type="submit"] { background: var(--accent); color: white; border: none; cursor: pointer; font-weight: bold; transition: 0.3s; }
        input[type="submit"]:hover { background: var(--primary); }
        .res-container { background: #dff9fb; border-left: 6px solid var(--accent); padding: 15px; margin-top: 10px; font-size: 1.1rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: var(--primary); color: white; padding: 12px; }
        td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        tr:nth-child(even) { background: #f9f9f9; }
    </style>
</head>
<body>

<div class="main-wrapper">
    <h1>Panel de Desarrollo PHP - Santiago</h1>

    <?php
    /**
     * EJERCICIO 1: CALIFICACIONES
     */
    echo "<h2>Ejercicio 1: Control de Notas</h2>";
    ?>
    <form method="POST" class="form-grid">
        <input type="number" step="0.1" name="p1" placeholder="Parcial 1 (35% total)" required>
        <input type="number" step="0.1" name="p2" placeholder="Parcial 2" required>
        <input type="number" step="0.1" name="p3" placeholder="Parcial 3" required>
        <input type="number" step="0.1" name="ef" placeholder="Examen Final (35%)" required>
        <input type="number" step="0.1" name="tf" placeholder="Trabajo Final (30%)" required>
        <input type="submit" name="run_ej1" value="Calcular Promedios">
    </form>
    <?php
    if(isset($_POST['run_ej1'])){
        $prom_p = ($_POST['p1'] + $_POST['p2'] + $_POST['p3']) / 3;
        $definitiva = ($prom_p * 0.35) + ($_POST['ef'] * 0.35) + ($_POST['tf'] * 0.30);
        $estado = ($definitiva >= 3) ? "<b style='color:green'>Aprobó</b>" : "<b style='color:red'>No aprobó</b>";
        echo "<div class='res-container'>Resultado Final: ".round($definitiva, 2)." - Estado: $estado</div>";
    }

    /**
     * EJERCICIO 2: NÓMINA AUTOMOTRIZ
     */
    echo "<h2>Ejercicio 2: Salario de Ventas</h2>";
    ?>
    <form method="POST" class="form-grid">
        <input type="text" name="nom_ven" placeholder="Nombre del Personal" class="full-width" required>
        <input type="number" name="cant_autos" placeholder="Autos Vendidos" required>
        <input type="number" name="monto_ventas" placeholder="Valor Total Ventas ($)" required>
        <input type="submit" name="run_ej2" value="Liquidar Salario">
    </form>
    <?php
    if(isset($_POST['run_ej2'])){
        $sueldo_base = 737000;
        $comision_fija = $_POST['cant_autos'] * 50000;
        $comision_variable = $_POST['monto_ventas'] * 0.05;
        $total_mes = $sueldo_base + $comision_fija + $comision_variable;
        echo "<div class='res-container'>Empleado: ".$_POST['nom_ven']."<br>Total devengado: $".number_format($total_mes, 0, ',', '.')."</div>";
    }

    /**
     * EJERCICIO 3: SALUD - IMC
     */
    echo "<h2>Ejercicio 3: Índice de Masa Corporal</h2>";
    ?>
    <form method="POST" class="form-grid">
        <input type="number" step="0.1" name="p_kg" placeholder="Peso (Kilogramos)" required>
        <input type="number" step="0.01" name="t_mt" placeholder="Talla (Metros)" required>
        <input type="submit" name="run_ej3" value="Analizar IMC">
    </form>
    <?php
    if(isset($_POST['run_ej3'])){
        $imc = $_POST['p_kg'] / ($_POST['t_mt'] * $_POST['t_mt']);
        if($imc < 18.5) $msg = "Por debajo del peso";
        elseif($imc <= 24.9) $msg = "Saludable";
        elseif($imc <= 29.9) $msg = "Con sobrepeso";
        elseif($imc <= 39.9) $msg = "Obeso";
        else $msg = "Obesidad mórbida";
        echo "<div class='res-container'>IMC calculado: ".round($imc, 2)."<br>Clasificación: $msg</div>";
    }

    /**
     * EJERCICIO 4: AMORTIZACIÓN CRÉDITO
     */
    echo "<h2>Ejercicio 4: Tabla de Amortización (Cuota Fija)</h2>";
    ?>
    <form method="POST" class="form-grid">
        <input type="text" name="ced" placeholder="Cédula" required>
        <input type="text" name="cli" placeholder="Nombre Cliente" required>
        <input type="number" name="m" placeholder="Monto del Crédito" required>
        <input type="number" step="0.01" name="t_i" placeholder="Tasa Mensual (%)" required>
        <input type="number" name="pl" placeholder="Plazo (Meses)" required>
        <input type="submit" name="run_ej4" value="Generar Tabla de Pagos">
    </form>
    <?php
    if(isset($_POST['run_ej4'])){
        $monto = $_POST['m'];
        $interes = $_POST['t_i'] / 100;
        $plazo = $_POST['pl'];
        
        // Fórmula Cuota Fija (Método Francés)
        $cuota = $monto * ($interes * pow(1 + $interes, $plazo)) / (pow(1 + $interes, $plazo) - 1);
        
        echo "<table>
                <tr><th>Mes</th><th>Saldo Inicial</th><th>Cuota</th><th>Interés</th><th>Abono</th><th>Saldo Final</th></tr>";
        $saldo = $monto;
        for($i=1; $i<=$plazo; $i++){
            $int_mes = $saldo * $interes;
            $abo_cap = $cuota - $int_mes;
            $nuevo_s = $saldo - $abo_cap;
            echo "<tr>
                    <td>$i</td>
                    <td>$".number_format($saldo, 2)."</td>
                    <td>$".number_format($cuota, 2)."</td>
                    <td>$".number_format($int_mes, 2)."</td>
                    <td>$".number_format($abo_cap, 2)."</td>
                    <td>$".number_format(abs($nuevo_s), 2)."</td>
                  </tr>";
            $saldo = $nuevo_s;
        }
        echo "</table>";
    }
    ?>
</div>

</body>
</html>