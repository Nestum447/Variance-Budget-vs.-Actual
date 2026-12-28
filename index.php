<?php
require 'db.php';

$deptos = $pdo->query("SELECT DISTINCT departamento FROM presupuestos ORDER BY departamento")->fetchAll(PDO::FETCH_COLUMN);
$deptoSeleccionado = $_GET['depto'] ?? 'Todos';

if ($deptoSeleccionado !== 'Todos') {
    $stmt = $pdo->prepare("SELECT * FROM presupuestos WHERE departamento = ? ORDER BY periodo DESC, id DESC");
    $stmt->execute([$deptoSeleccionado]);
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $registros = $pdo->query("SELECT * FROM presupuestos ORDER BY periodo DESC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
}

$totalPresupuestado = 0;
$totalReal = 0;

foreach ($registros as $r) {
    $totalPresupuestado += $r['presupuestado'];
    $totalReal += $r['real'];
}

$variacionTotal = $totalReal - $totalPresupuestado;
$porcentajeTotal = $totalPresupuestado > 0 ? ($variacionTotal / $totalPresupuestado) * 100 : 0;

$resumenDepto = $pdo->query("
    SELECT departamento, SUM(presupuestado) as sum_pres, SUM(real) as sum_real 
    FROM presupuestos 
    GROUP BY departamento
")->fetchAll(PDO::FETCH_ASSOC);

$maxValor = 1;
foreach ($resumenDepto as $rd) {
    $maxValor = max($maxValor, floatval($rd['sum_pres']), floatval($rd['sum_real']));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor de Variaciones Presupuestarias</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f4f6f9; color: #1e293b; margin: 0; padding: 20px; }
        .container { max-width: 1150px; margin: 0 auto; }
        h1 { margin-bottom: 5px; color: #0f172a; }
        .subtitle { color: #64748b; margin-bottom: 25px; }
        .grid-kpi { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-bottom: 25px; }
        .card { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); }
        .kpi-title { font-size: 0.85rem; color: #64748b; text-transform: uppercase; font-weight: 600; }
        .kpi-value { font-size: 1.7rem; font-weight: 700; margin-top: 8px; }
        .text-danger { color: #dc2626; }
        .text-success { color: #16a34a; }
        .grid-main { display: grid; grid-template-columns: 1fr 2fr; gap: 20px; margin-bottom: 25px; }
        @media (max-width: 850px) { .grid-main { grid-template-columns: 1fr; } }
        label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px; margin-top: 10px; }
        input, select, button { width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 0.9rem; }
        button { background: #2563eb; color: #fff; border: none; font-weight: 600; cursor: pointer; margin-top: 12px; }
        button:hover { background: #1d4ed8; }
        .btn-outline { background: #fff; color: #475569; border: 1px solid #cbd5e1; }
        .btn-outline:hover { background: #f1f5f9; }
        .btn-danger { background: #fee2e2; color: #b91c1c; }
        .btn-danger:hover { background: #fecaca; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 0.9rem; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; font-weight: 600; color: #475569; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .badge { padding: 4px 8px; border-radius: 999px; font-size: 0.78rem; font-weight: 600; }
        .badge-over { background: #fee2e2; color: #b91c1c; }
        .badge-under { background: #dcfce7; color: #15803d; }
        .badge-neutral { background: #f1f5f9; color: #475569; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 15px; }
        .bar-group { margin-bottom: 16px; }
        .bar-label { display: flex; justify-content: space-between; font-size: 0.88rem; font-weight: 600; margin-bottom: 6px; }
        .bar-track { background: #f1f5f9; border-radius: 6px; height: 14px; overflow: hidden; margin-bottom: 4px; }
        .bar-fill-pres { background: #94a3b8; height: 100%; }
        .bar-fill-real { background: #2563eb; height: 100%; }
        .legend { display: flex; gap: 16px; font-size: 0.82rem; color: #475569; margin-bottom: 15px; }
        .legend span::before { content: ''; display: inline-block; width: 12px; height: 12px; border-radius: 3px; margin-right: 6px; vertical-align: middle; }
        .leg-pres::before { background: #94a3b8; }
        .leg-real::before { background: #2563eb; }
    </style>
</head>
<body>
<div class="container">
    <h1>Monitor de Variaciones Presupuestarias</h1>
    <p class="subtitle">Análisis de Presupuesto vs. Gasto Real (Budget vs. Actual)</p>

    <div class="grid-kpi">
        <div class="card">
            <div class="kpi-title">Presupuesto Total</div>
            <div class="kpi-value">$<?= number_format($totalPresupuestado, 2) ?></div>
        </div>
        <div class="card">
            <div class="kpi-title">Gasto Real Total</div>
            <div class="kpi-value">$<?= number_format($totalReal, 2) ?></div>
        </div>
        <div class="card">
            <div class="kpi-title">Variación Neta ($)</div>
            <div class="kpi-value <?= $variacionTotal > 0 ? 'text-danger' : 'text-success' ?>">
                <?= ($variacionTotal > 0 ? '+' : '') . '$' . number_format($variacionTotal, 2) ?>
            </div>
        </div>
        <div class="card">
            <div class="kpi-title">Desviación (%)</div>
            <div class="kpi-value <?= $porcentajeTotal > 0 ? 'text-danger' : 'text-success' ?>">
                <?= ($porcentajeTotal > 0 ? '+' : '') . number_format($porcentajeTotal, 2) ?>%
            </div>
        </div>
    </div>

    <div class="grid-main">
        <div class="card">
            <h3 style="margin-top:0;">Cargar Datos</h3>
            <form action="acciones.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="accion" value="subir_csv">
                <label>Importar archivo CSV</label>
                <input type="file" name="archivo_csv" accept=".csv" required>
                <button type="submit">Subir CSV</button>
            </form>
            <p style="font-size:0.8rem; color:#64748b; margin-top:8px;">
                Columnas: <code>Periodo, Departamento, Categoria, Presupuestado, Real</code><br>
                <a href="ejemplo_presupuesto.csv" download>Descargar CSV de ejemplo</a>
            </p>

            <hr style="border:0; border-top:1px solid #e2e8f0; margin:18px 0;">

            <form action="acciones.php" method="POST">
                <input type="hidden" name="accion" value="agregar_manual">
                <label>Agregar partida manual</label>
                <input type="text" name="periodo" placeholder="Periodo (ej. 2026-02)" required style="margin-bottom:6px;">
                <input type="text" name="departamento" placeholder="Departamento (ej. Logística)" required style="margin-bottom:6px;">
                <input type="text" name="categoria" placeholder="Categoría (ej. Combustible)" required style="margin-bottom:6px;">
                <input type="number" step="0.01" name="presupuestado" placeholder="Presupuestado ($)" required style="margin-bottom:6px;">
                <input type="number" step="0.01" name="real" placeholder="Real ($)" required>
                <button type="submit" class="btn-outline">Guardar Partida</button>
            </form>
        </div>

        <div class="card">
            <h3 style="margin-top:0;">Comparativa por Departamento</h3>
            <div class="legend">
                <span class="leg-pres">Presupuestado ($)</span>
                <span class="leg-real">Gasto Real ($)</span>
            </div>
            <?php if (empty($resumenDepto)): ?>
                <p style="color:#64748b; font-size:0.9rem;">No hay datos para graficar.</p>
            <?php else: ?>
                <?php foreach ($resumenDepto as $rd): 
                    $pctPres = ($rd['sum_pres'] / $maxValor) * 100;
                    $pctReal = ($rd['sum_real'] / $maxValor) * 100;
                ?>
                <div class="bar-group">
                    <div class="bar-label">
                        <span><?= htmlspecialchars($rd['departamento']) ?></span>
                        <span>Pres: $<?= number_format($rd['sum_pres'], 2) ?> | Real: $<?= number_format($rd['sum_real'], 2) ?></span>
                    </div>
                    <div class="bar-track" title="Presupuestado: $<?= number_format($rd['sum_pres'], 2) ?>">
                        <div class="bar-fill-pres" style="width: <?= $pctPres ?>%;"></div>
                    </div>
                    <div class="bar-track" title="Real: $<?= number_format($rd['sum_real'], 2) ?>">
                        <div class="bar-fill-real" style="width: <?= $pctReal ?>%;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="toolbar">
            <form method="GET" style="display:flex; gap:10px; align-items:center;">
                <label style="margin:0;">Filtrar Departamento:</label>
                <select name="depto" onchange="this.form.submit()" style="width:auto;">
                    <option value="Todos">Todos</option>
                    <?php foreach ($deptos as $d): ?>
                        <option value="<?= htmlspecialchars($d) ?>" <?= $deptoSeleccionado === $d ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>

            <div style="display:flex; gap:8px;">
                <form action="acciones.php" method="POST" style="margin:0;">
                    <input type="hidden" name="accion" value="restaurar_ejemplo">
                    <button type="submit" class="btn-outline" style="margin:0; width:auto;">Restaurar Ejemplo</button>
                </form>
                <form action="acciones.php" method="POST" style="margin:0;">
                    <input type="hidden" name="accion" value="limpiar">
                    <button type="submit" class="btn-danger" style="margin:0; width:auto;">Vaciar Tabla</button>
                </form>
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Periodo</th>
                        <th>Departamento</th>
                        <th>Categoría</th>
                        <th class="num">Presupuestado</th>
                        <th class="num">Real</th>
                        <th class="num">Variación ($)</th>
                        <th class="num">Variación (%)</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($registros)): ?>
                        <tr><td colspan="8" style="text-align:center; color:#64748b;">No hay datos cargados. Sube un CSV o restaura los ejemplos.</td></tr>
                    <?php else: ?>
                        <?php foreach ($registros as $r): 
                            $var = $r['real'] - $r['presupuestado'];
                            $pct = $r['presupuestado'] > 0 ? ($var / $r['presupuestado']) * 100 : 0;
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($r['periodo']) ?></td>
                            <td><?= htmlspecialchars($r['departamento']) ?></td>
                            <td><?= htmlspecialchars($r['categoria']) ?></td>
                            <td class="num">$<?= number_format($r['presupuestado'], 2) ?></td>
                            <td class="num">$<?= number_format($r['real'], 2) ?></td>
                            <td class="num <?= $var > 0 ? 'text-danger' : ($var < 0 ? 'text-success' : '') ?>">
                                <?= ($var > 0 ? '+' : '') . '$' . number_format($var, 2) ?>
                            </td>
                            <td class="num <?= $pct > 0 ? 'text-danger' : ($pct < 0 ? 'text-success' : '') ?>">
                                <?= ($pct > 0 ? '+' : '') . number_format($pct, 1) ?>%
                            </td>
                            <td>
                                <?php if ($var > 0): ?>
                                    <span class="badge badge-over">Sobrecosto</span>
                                <?php elseif ($var < 0): ?>
                                    <span class="badge badge-under">Ahorro</span>
                                <?php else: ?>
                                    <span class="badge badge-neutral">En meta</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
