<?php

$baseUrl = defined('APP_URL')
    ? rtrim(APP_URL, '/')
    : rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

$caja = $caja ?? null;
$resumen = $resumen ?? null;
$mensaje = $mensaje ?? null;
$error = $error ?? null;
$activos = (int)($activos ?? 0);
$ultimoCierre = $ultimoCierre ?? null;
$resumenDia = $resumenDia ?? null;

$billetes = [2000, 5000, 10000, 20000, 50000, 100000];

$coloresBillete = [
    2000   => '#0369a1',
    5000   => '#92400e',
    10000  => '#b42318',
    20000  => '#c2410c',
    50000  => '#6d28d9',
    100000 => '#15803d',
];

if (!function_exists('e')) {
    function e($valor): string
    {
        if (is_array($valor) || is_object($valor)) {
            return '';
        }

        return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

function cop($valor): string
{
    return '$' . number_format((float)$valor, 0, ',', '.');
}

require_once dirname(__DIR__) . '/layouts/header.php';
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
.cj {
    --cj-brand: #4f46e5;
    --cj-brand-dark: #4338ca;
    --cj-purple: #7c3aed;
    --cj-pink: #db2777;
    --cj-soft: #eef2ff;
    --cj-soft-purple: #f5f3ff;
    --cj-ink: #20243a;
    --cj-muted: #667085;
    --cj-line: #e8eaf2;
    --cj-green: #039855;

    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
    color: var(--cj-ink);
    max-width: 1250px;
    margin: 0 auto;
}

.cj h1 {
    font-size: 27px;
    font-weight: 800;
    letter-spacing: -.8px;
    margin: 0;
}

.cj .cj-sub {
    color: var(--cj-muted);
    font-size: 13px;
    margin-top: 4px;
    line-height: 1.6;
}

.cj-header {
    position: relative;
    overflow: hidden;
    padding: 25px 28px;
    border-radius: 20px;
    margin-bottom: 22px;
    color: #fff;
    background: linear-gradient(115deg, #4338ca 0%, #6366f1 48%, #9333ea 100%);
    box-shadow: 0 10px 28px rgba(79, 70, 229, .18);
}

.cj-header::before {
    content: '';
    position: absolute;
    width: 230px;
    height: 230px;
    right: -55px;
    top: -120px;
    border-radius: 50%;
    background: rgba(255,255,255,.10);
}

.cj-header::after {
    content: '';
    position: absolute;
    width: 150px;
    height: 150px;
    right: 140px;
    bottom: -115px;
    border-radius: 50%;
    background: rgba(255,255,255,.08);
}

.cj-header-content {
    position: relative;
    z-index: 1;
}

.cj-header-icon {
    width: 58px;
    height: 58px;
    border-radius: 17px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 27px;
    color: #fff;
    background: rgba(255,255,255,.17);
    border: 1px solid rgba(255,255,255,.25);
}

.cj-header h1 {
    color: #fff;
    font-size: 27px;
}

.cj-header .cj-sub {
    color: rgba(255,255,255,.82);
}

.cj-status {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 15px;
    border-radius: 999px;
    font-weight: 800;
    font-size: 12px;
    position: relative;
    z-index: 1;
    white-space: nowrap;
}

.cj-status.is-open {
    background: #dcfce7;
    color: #166534;
}

.cj-status.is-closed {
    background: #fee2e2;
    color: #991b1b;
}

.cj-card {
    background: #fff;
    border: 1px solid var(--cj-line);
    border-radius: 18px;
    padding: 24px;
    margin-top: 20px;
    box-shadow: 0 4px 16px rgba(16,24,40,.035);
}

.cj-card-title {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 5px;
}

.cj-card-title > i {
    width: 39px;
    height: 39px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    color: var(--cj-brand);
    background: var(--cj-soft);
    font-size: 18px;
    flex-shrink: 0;
}

.cj-card-title h2 {
    font-size: 17px;
    font-weight: 800;
    margin: 0;
    letter-spacing: -.3px;
}

.cj-card h2 {
    font-size: 17px;
    font-weight: 800;
    margin: 0 0 5px;
}

.cj .form-label {
    font-size: 12px;
    font-weight: 800;
    color: #475467;
    margin-bottom: 7px;
}

.cj .form-control {
    min-height: 46px;
    border-radius: 11px;
    border: 1px solid var(--cj-line);
    font-family: inherit;
    font-size: 13px;
    color: var(--cj-ink);
}

.cj .form-control:focus {
    border-color: var(--cj-brand);
    box-shadow: 0 0 0 3px rgba(79,70,229,.12);
}

.cj textarea.form-control {
    min-height: auto;
    resize: vertical;
}

.cj-input-money {
    position: relative;
}

.cj-input-money span {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--cj-muted);
    font-weight: 800;
    z-index: 2;
}

.cj-input-money .form-control {
    padding-left: 31px;
    font-size: 19px;
    font-weight: 800;
}

.cj-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    background: var(--cj-brand);
    color: #fff;
    border: 0;
    border-radius: 11px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 800;
    padding: 12px 20px;
    text-decoration: none;
    transition: .2s ease;
}

.cj-btn:hover {
    background: var(--cj-brand-dark);
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 5px 13px rgba(79,70,229,.18);
}

.cj-btn:disabled {
    opacity: .7;
    cursor: not-allowed;
    transform: none;
}

.cj-btn-danger {
    background: #dc2626;
}

.cj-btn-danger:hover {
    background: #b91c1c;
}

.cj-btn-sec {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fff;
    border: 1px solid var(--cj-line);
    border-radius: 10px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 800;
    padding: 10px 15px;
    color: var(--cj-ink);
}

.cj-btn-sec:hover {
    border-color: var(--cj-brand);
    color: var(--cj-brand);
}

.cj-quick {
    display: flex;
    gap: 7px;
    flex-wrap: wrap;
    margin-top: 9px;
}

.cj-quick button {
    border: 1px solid #dddafc;
    background: var(--cj-soft);
    color: var(--cj-brand-dark);
    border-radius: 9px;
    padding: 7px 11px;
    font-family: inherit;
    font-size: 11px;
    font-weight: 800;
    transition: .2s ease;
}

.cj-quick button:hover {
    background: var(--cj-brand);
    border-color: var(--cj-brand);
    color: #fff;
}

.cj-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 12px;
    margin-top: 19px;
}

.cj-stat {
    border: 1px solid var(--cj-line);
    border-radius: 14px;
    padding: 15px 16px;
    background: #fff;
    min-width: 0;
}

.cj-stat small {
    color: var(--cj-muted);
    font-size: 11px;
    font-weight: 700;
    display: block;
    margin-bottom: 7px;
}

.cj-stat strong {
    font-size: 20px;
    font-weight: 800;
    letter-spacing: -.5px;
    display: block;
    overflow-wrap: anywhere;
}

.cj-stat.is-main {
    background: linear-gradient(135deg, #eef2ff, #f5f3ff);
    border-color: #c7d2fe;
}

.cj-stat.is-main strong {
    color: var(--cj-brand-dark);
}

.cj-stat:nth-child(2) {
    background: #fafaff;
}

.cj-stat:nth-child(3) {
    background: #fffafd;
}

.cj-block-title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 800;
    font-size: 13px;
    margin-bottom: 9px;
    color: var(--cj-ink);
}

.cj-block-title i {
    color: var(--cj-brand);
    font-size: 16px;
}

.cj-line {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid #f0f1f6;
    font-size: 12px;
}

.cj-line span {
    color: var(--cj-muted);
}

.cj-line strong {
    font-weight: 800;
    text-align: right;
    color: var(--cj-ink);
    font-variant-numeric: tabular-nums;
}

.cj-line.is-total {
    background: var(--cj-soft);
    border-bottom: 0;
    border-radius: 10px;
    padding: 12px;
    margin: 7px 0;
}

.cj-line.is-total span {
    color: var(--cj-ink);
    font-weight: 800;
}

.cj-line.is-total strong {
    color: var(--cj-brand-dark);
    font-size: 15px;
}

.cj-row {
    display: grid;
    grid-template-columns: 120px 1fr 120px;
    align-items: center;
    gap: 10px;
    padding: 9px 0;
    border-bottom: 1px solid #f0f1f6;
}

.cj-bill {
    --tono: #475467;
    display: inline-flex;
    align-items: center;
    min-height: 39px;
    border: 1px solid var(--cj-line);
    border-radius: 9px;
    overflow: hidden;
    padding-right: 10px;
    font-weight: 800;
    font-size: 12px;
    background: #fff;
    white-space: nowrap;
}

.cj-bill::before {
    content: '';
    align-self: stretch;
    width: 7px;
    background: var(--tono);
    margin-right: 9px;
}

.cj-qty {
    display: flex;
    align-items: center;
    gap: 6px;
}

.cj-step {
    width: 37px;
    height: 39px;
    flex-shrink: 0;
    border: 1px solid var(--cj-line);
    border-radius: 9px;
    background: #fff;
    color: var(--cj-brand);
    font-size: 19px;
    font-weight: 800;
    line-height: 1;
    transition: .15s ease;
}

.cj-step:hover {
    border-color: var(--cj-brand);
    background: var(--cj-soft);
}

.cj-step:active {
    transform: scale(.95);
}

.cj .cj-qty-input {
    width: 75px;
    min-height: 39px;
    text-align: center;
    font-weight: 800;
    font-size: 16px;
    padding: 5px;
}

.cj-subtotal {
    text-align: right;
    font-weight: 800;
    font-size: 12px;
    font-variant-numeric: tabular-nums;
}

.cj-result {
    border-radius: 13px;
    padding: 13px 15px;
    margin-top: 15px;
    background: #f9fafb;
    border: 1px solid var(--cj-line);
}

.cj-result .cj-line {
    border-bottom: 0;
    padding: 6px 0;
}

.cj-result .cj-dif {
    font-size: 17px;
    font-weight: 800;
}

.cj-result.is-ok {
    background: #ecfdf3;
    border-color: #a6f4c5;
}

.cj-result.is-ok .cj-dif {
    color: #027a48;
}

.cj-result.is-sobra {
    background: #fffaeb;
    border-color: #fedf89;
}

.cj-result.is-sobra .cj-dif {
    color: #b54708;
}

.cj-result.is-falta {
    background: #fef3f2;
    border-color: #fecdca;
}

.cj-result.is-falta .cj-dif {
    color: #b42318;
}

.cj .alert {
    border-radius: 12px;
    font-size: 13px;
}

.cj .alert-success {
    border-color: #a6f4c5;
}

.cj .alert-danger {
    border-color: #fecdca;
}

.cj .alert-warning {
    border-color: #fedf89;
}

.cj-turno-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 7px;
    color: var(--cj-muted);
    font-size: 12px;
}

.cj-turno-meta i {
    color: var(--cj-brand);
}

.cj-divider {
    height: 1px;
    background: var(--cj-line);
    margin: 20px 0;
}

.cj-modal-icon {
    width: 46px;
    height: 46px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fee2e2;
    color: #dc2626;
    font-size: 21px;
    margin-bottom: 12px;
}

.cj-btn-income {
    background: #059669;
}

.cj-btn-income:hover {
    background: #047857;
}

.cj-btn-history {
    background: #4338ca;
}

.cj-btn-history:hover {
    background: #3730a3;
}

.cj-payment-options {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 9px;
}

.cj-payment-option {
    min-height: 76px;
    border: 1px solid var(--cj-line);
    background: #fff;
    border-radius: 12px;
    color: var(--cj-ink);
    font-family: inherit;
    font-size: 12px;
    font-weight: 800;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 7px;
    transition: .2s ease;
}

.cj-payment-option i {
    font-size: 21px;
}

.cj-payment-option:hover {
    border-color: var(--cj-brand);
    background: var(--cj-soft);
}

.cj-payment-option.active {
    border: 2px solid var(--cj-brand);
    background: var(--cj-soft);
    color: var(--cj-brand-dark);
    box-shadow: 0 0 0 3px rgba(79,70,229,.08);
}

.cj-history-table {
    min-width: 680px;
}

.cj-history-table th {
    background: #f8f9fc;
    color: #475467;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
    padding: 12px;
}

.cj-history-table td {
    font-size: 12px;
    padding: 12px;
    vertical-align: middle;
}

.cj-history-total {
    background: #eef2ff;
    border: 1px solid #c7d2fe;
    border-radius: 12px;
    padding: 13px 16px;
}

.cj-history-total span {
    color: #475467;
    font-size: 12px;
    font-weight: 700;
}

.cj-history-total strong {
    color: #3730a3;
    font-size: 20px;
    font-weight: 800;
}

@media (max-width: 768px) {
    .cj-header {
        padding: 20px;
    }

    .cj-header h1 {
        font-size: 23px;
    }

    .cj-card {
        padding: 18px;
    }

    .cj-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 576px) {
    .cj {
        padding-left: 10px;
        padding-right: 10px;
    }

    .cj-header {
        border-radius: 15px;
        padding: 17px;
    }

    .cj-header-icon {
        width: 47px;
        height: 47px;
        font-size: 22px;
        border-radius: 13px;
    }

    .cj-header h1 {
        font-size: 20px;
    }

    .cj-header .cj-sub {
        font-size: 11px;
    }

    .cj-card {
        padding: 15px;
        border-radius: 14px;
    }

    .cj-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }

    .cj-stat {
        padding: 12px;
    }

    .cj-stat strong {
        font-size: 16px;
    }

    .cj-row {
        grid-template-columns: 94px 1fr 80px;
        gap: 5px;
    }

    .cj-bill {
        font-size: 10px;
        padding-right: 5px;
    }

    .cj-bill::before {
        width: 5px;
        margin-right: 5px;
    }

    .cj .cj-qty-input {
        width: 55px;
        font-size: 14px;
    }

    .cj-step {
        width: 30px;
        height: 37px;
    }

    .cj-subtotal {
        font-size: 10px;
    }

    .cj-line {
        font-size: 11px;
    }

    .cj-payment-options {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media print {
    body * {
        visibility: hidden;
    }

    #ultimoCierre,
    #ultimoCierre * {
        visibility: visible;
    }

    #ultimoCierre {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        border: 0;
        box-shadow: none;
    }

    .no-print {
        display: none !important;
    }
}
</style>

<div class="container-fluid cj py-4">

    <!-- ENCABEZADO -->
    <div class="cj-header">
        <div class="cj-header-content d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div class="d-flex align-items-center gap-3">
                <div class="cj-header-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>

                <div>
                    <h1>Gestión de caja</h1>
                    <div class="cj-sub">
                        Apertura, control de efectivo y cierre de turno.
                    </div>
                </div>
            </div>

            <?php if ($caja): ?>
                <span class="cj-status is-open">
                    <i class="bi bi-unlock-fill"></i>
                    Caja #<?= (int)$caja['id_caja'] ?> abierta
                </span>
            <?php else: ?>
                <span class="cj-status is-closed">
                    <i class="bi bi-lock-fill"></i>
                    Caja cerrada
                </span>
            <?php endif; ?>

        </div>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-success alert-dismissible fade show mt-3">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?= e($mensaje) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show mt-3">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            <?= e($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!$caja): ?>

        <!-- APERTURA -->
        <div class="cj-card">

            <div class="cj-card-title">
                <i class="bi bi-unlock-fill"></i>
                <h2>Abrir caja</h2>
            </div>

            <div class="cj-sub mb-4">
                Indique el efectivo con el que inicia el turno. Sin caja abierta no se pueden cobrar entradas.
            </div>

            <form method="POST" action="<?= e($baseUrl) ?>/caja/abrir" autocomplete="off">

                <div class="row g-3">

                    <div class="col-md-5">
                        <label class="form-label" for="saldoInicial">
                            Saldo inicial en efectivo
                        </label>

                        <div class="cj-input-money">
                            <span>$</span>
                            <input
                                type="text"
                                class="form-control"
                                id="saldoInicial"
                                name="saldo_inicial"
                                inputmode="numeric"
                                value="0"
                                required
                            >
                        </div>

                        <div class="cj-quick">
                            <?php foreach ([0, 50000, 100000, 200000] as $rapido): ?>
                                <button type="button" data-valor="<?= $rapido ?>">
                                    <?= cop($rapido) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="col-md-7">
                        <label class="form-label" for="observaciones">
                            Observaciones (opcional)
                        </label>

                        <textarea
                            class="form-control"
                            id="observaciones"
                            name="observaciones"
                            rows="3"
                            maxlength="500"
                            placeholder="Ej: base para cambio, turno de la mañana"
                        ></textarea>
                    </div>

                </div>

                <div class="mt-4">
                    <button type="submit" class="cj-btn">
                        <i class="bi bi-unlock-fill"></i>
                        Abrir caja
                    </button>
                </div>

            </form>
        </div>

        <?php if ($ultimoCierre): ?>

            <!-- ÚLTIMO CIERRE -->
            <?php $dif = (float)$ultimoCierre['diferencia']; ?>

            <div class="cj-card" id="ultimoCierre">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">

                    <div>
                        <div class="cj-card-title">
                            <i class="bi bi-clock-history"></i>
                            <h2>
                                Último cierre · Caja #<?= (int)$ultimoCierre['id_caja'] ?>
                            </h2>
                        </div>

                        <div class="cj-sub">
                            Abierta el
                            <?= e(date('d/m/Y h:i A', strtotime($ultimoCierre['fecha_apertura']))) ?>

                            · cerrada el
                            <?= e(date('d/m/Y h:i A', strtotime($ultimoCierre['fecha_cierre']))) ?>

                            por <strong><?= e($ultimoCierre['usuario_cierre']) ?></strong>
                        </div>
                    </div>

                    <button type="button" class="cj-btn-sec no-print" onclick="window.print()">
                        <i class="bi bi-printer"></i>
                        Imprimir
                    </button>

                </div>

                <div class="row g-4 mt-0">

                    <div class="col-md-6">
                        <div class="cj-line">
                            <span>Base inicial</span>
                            <strong><?= cop($ultimoCierre['saldo_inicial']) ?></strong>
                        </div>

                        <div class="cj-line">
                            <span>Transferencias</span>
                            <strong><?= cop($ultimoCierre['total_transferencia']) ?></strong>
                        </div>

                        <div class="cj-line">
                            <span>Tarjeta</span>
                            <strong><?= cop($ultimoCierre['total_tarjeta']) ?></strong>
                        </div>

                        <div class="cj-line">
                            <span>Otros medios</span>
                            <strong><?= cop($ultimoCierre['total_otros_medios']) ?></strong>
                        </div>

                        <div class="cj-line">
                            <span>Egresos</span>
                            <strong><?= cop($ultimoCierre['total_egresos']) ?></strong>
                        </div>
                    </div>

                    <div class="col-md-6">

                        <div class="cj-line">
                            <span>Efectivo esperado</span>
                            <strong><?= cop($ultimoCierre['total_efectivo_esperado']) ?></strong>
                        </div>

                        <div class="cj-line">
                            <span>Total esperado (todos los medios)</span>
                            <strong><?= cop($ultimoCierre['total_esperado']) ?></strong>
                        </div>

                        <div class="cj-line">
                            <span>Total contado</span>
                            <strong><?= cop($ultimoCierre['total_contado']) ?></strong>
                        </div>

                        <div class="cj-line is-total">
                            <span>Diferencia</span>

                            <strong style="color: <?= abs($dif) < 1 ? '#027a48' : ($dif > 0 ? '#b54708' : '#b42318') ?>">
                                <?= abs($dif) < 1 ? 'Cuadrada' : (($dif > 0 ? 'Sobrante ' : 'Faltante ') . cop(abs($dif))) ?>
                            </strong>
                        </div>

                    </div>

                </div>

                <?php if (!empty($ultimoCierre['observaciones'])): ?>
                    <div class="cj-sub mt-3">
                        <i class="bi bi-chat-left-text me-1"></i>
                        <?= e($ultimoCierre['observaciones']) ?>
                    </div>
                <?php endif; ?>

            </div>

        <?php endif; ?>

    <?php else: ?>

        <!-- CAJA ABIERTA -->
        <div class="cj-card">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                <div>
                    <div class="cj-card-title">
                        <i class="bi bi-activity"></i>
                        <h2>Turno en curso</h2>
                    </div>

                    <div class="cj-sub">
                        Abierta por <strong><?= e($caja['usuario_apertura']) ?></strong>
                        el <?= e(date('d/m/Y h:i A', strtotime($caja['fecha_apertura']))) ?>
                    </div>

                    <?php if (!empty($caja['observaciones_apertura'])): ?>
                        <div class="cj-sub mt-1">
                            <i class="bi bi-chat-left-text me-1"></i>
                            <?= e($caja['observaciones_apertura']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="d-flex gap-2 flex-wrap">

                    <button
                        type="button"
                        class="cj-btn cj-btn-income"
                        data-bs-toggle="modal"
                        data-bs-target="#modalOtrosIngresos"
                    >
                        <i class="bi bi-plus-circle"></i>
                        Otros ingresos
                    </button>

                    <button
                        type="button"
                        class="cj-btn cj-btn-history"
                        data-bs-toggle="modal"
                        data-bs-target="#modalHistorialOtrosIngresos"
                    >
                        <i class="bi bi-clock-history"></i>
                        Historial de ingresos
                    </button>

                    <button
                        type="button"
                        class="cj-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#modalRetiroEfectivo"
                    >
                        <i class="bi bi-cash-stack"></i>
                        Retirar efectivo
                    </button>

                    <a href="<?= e($baseUrl) ?>/clientes/recepcion" class="cj-btn">
                        <i class="bi bi-door-open"></i>
                        Ir a recepción
                    </a>

                </div>

            </div>

            <!-- RESUMEN GENERAL -->
            <div class="cj-stats">

                <div class="cj-stat">
                    <small>
                        <i class="bi bi-wallet2 me-1"></i>
                        Saldo inicial
                    </small>
                    <strong><?= cop($caja['saldo_inicial']) ?></strong>
                </div>

                <div class="cj-stat">
                    <small>
                        <i class="bi bi-people me-1"></i>
                        Ingresos de peques
                    </small>
                    <strong><?= (int)$resumen['ingresos'] ?></strong>
                </div>

                <div class="cj-stat">
                    <small>
                        <i class="bi bi-graph-up-arrow me-1"></i>
                        Total recaudado
                    </small>
                    <strong><?= cop($resumen['total_recaudado']) ?></strong>
                </div>

                <div class="cj-stat is-main">
                    <small>
                        <i class="bi bi-cash-stack me-1"></i>
                        Efectivo esperado en caja
                    </small>
                    <strong><?= cop($resumen['efectivo_esperado']) ?></strong>
                </div>

            </div>

            <!-- MEDIOS DE PAGO -->
            <div class="cj-stats">

                <div class="cj-stat">
                    <small>
                        <i class="bi bi-cash-coin me-1"></i>
                        Efectivo
                    </small>
                    <strong><?= cop($resumen['por_metodo']['efectivo']) ?></strong>
                </div>

                <div class="cj-stat">
                    <small>
                        <i class="bi bi-phone me-1"></i>
                        Transferencia
                    </small>
                    <strong><?= cop($resumen['por_metodo']['transferencia']) ?></strong>
                </div>

                <div class="cj-stat">
                    <small>
                        <i class="bi bi-credit-card me-1"></i>
                        Tarjeta
                    </small>
                    <strong><?= cop($resumen['por_metodo']['tarjeta']) ?></strong>
                </div>

                <div class="cj-stat">
                    <small>
                        <i class="bi bi-three-dots me-1"></i>
                        Otros
                    </small>
                    <strong><?= cop($resumen['por_metodo']['otro']) ?></strong>
                </div>

            </div>

            <!-- TOTAL INDEPENDIENTE DE OTROS INGRESOS -->
            <div class="cj-sub mt-3">
                <i class="bi bi-plus-circle me-1"></i>
                Otros ingresos registrados durante el turno:
                <strong><?= cop($resumen['total_otros_ingresos'] ?? 0) ?></strong>
            </div>

            <?php if ($resumen['egresos'] > 0): ?>
                <div class="cj-sub mt-3">
                    <i class="bi bi-arrow-down-circle me-1"></i>
                    Egresos del turno descontados del efectivo esperado:
                    <strong><?= cop($resumen['egresos']) ?></strong>
                </div>
            <?php endif; ?>

        </div>

        <!-- CIERRE DE CAJA -->
        <div class="cj-card" id="cierreCaja">

            <div class="cj-card-title">
                <i class="bi bi-calculator-fill"></i>
                <h2>Cierre de caja</h2>
            </div>

            <div class="cj-sub mb-3">
                Cuente el efectivo por denominación y compárelo con lo que debería haber en caja.
            </div>

            <?php if ($activos > 0): ?>
                <div class="alert alert-warning small">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    Todavía hay <strong><?= $activos ?></strong>
                    peque<?= $activos === 1 ? '' : 's' ?> en el parque.
                    Los cobros pendientes de su salida tendrán que registrarse en la próxima caja.
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= e($baseUrl) ?>/caja/cerrar" id="formCierre" autocomplete="off">

                <input type="hidden" name="id_caja" value="<?= (int)$caja['id_caja'] ?>">

                <div class="row g-4">

                    <!-- DINERO QUE ENTRÓ -->
                    <div class="col-lg-5">

                        <div class="cj-block-title">
                            <i class="bi bi-arrow-down-circle-fill"></i>
                            Dinero que entró en el turno
                        </div>

                        <div class="cj-line">
                            <span>Base inicial</span>
                            <strong><?= cop($caja['saldo_inicial']) ?></strong>
                        </div>

                        <div class="cj-line">
                            <span>
                                <i class="bi bi-cash-coin me-1"></i>
                                Entradas en efectivo
                            </span>
                            <strong><?= cop($resumen['por_metodo']['efectivo']) ?></strong>
                        </div>

                        <div class="cj-line">
                            <span>
                                <i class="bi bi-phone me-1"></i>
                                Transferencias
                            </span>
                            <strong><?= cop($resumen['por_metodo']['transferencia']) ?></strong>
                        </div>

                        <div class="cj-line">
                            <span>
                                <i class="bi bi-credit-card me-1"></i>
                                Tarjeta
                            </span>
                            <strong><?= cop($resumen['por_metodo']['tarjeta']) ?></strong>
                        </div>

                        <div class="cj-line">
                            <span>
                                <i class="bi bi-three-dots me-1"></i>
                                Otros medios
                            </span>
                            <strong><?= cop($resumen['por_metodo']['otro']) ?></strong>
                        </div>

                        <div class="cj-line is-total">
                            <span>Total que entró (con la base)</span>
                            <strong><?= cop($resumen['total_entradas']) ?></strong>
                        </div>

                        <div class="cj-line">
                            <span>Egresos del turno</span>
                            <strong>−<?= cop($resumen['egresos']) ?></strong>
                        </div>

                        <div class="cj-line">
                            <span>Retiros de efectivo</span>
                            <strong>−<?= cop($resumen['total_retiros'] ?? 0) ?></strong>
                        </div>

                        <div class="cj-line is-total">
                            <span>Efectivo que debe haber en caja</span>
                            <strong><?= cop($resumen['efectivo_esperado']) ?></strong>
                        </div>

                        <div class="cj-sub mt-2">
                            <i class="bi bi-info-circle me-1"></i>
                            Base + efectivo cobrado − egresos − retiros. Transferencias y tarjeta no hacen parte del conteo.
                        </div>

                    </div>

                    <!-- CONTEO DE EFECTIVO -->
                    <div class="col-lg-7">

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="cj-block-title mb-0">
                                <i class="bi bi-cash-coin"></i>
                                Conteo de efectivo
                            </div>

                            <button type="button" class="btn btn-sm btn-link text-decoration-none" id="btnLimpiarConteo">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>
                                Limpiar
                            </button>
                        </div>

                        <?php foreach ($billetes as $valor): ?>

                            <div class="cj-row" data-valor="<?= $valor ?>">

                                <div class="cj-bill" style="--tono:<?= $coloresBillete[$valor] ?>">
                                    <?= cop($valor) ?>
                                </div>

                                <div class="cj-qty">

                                    <button
                                        type="button"
                                        class="cj-step"
                                        data-paso="-1"
                                        aria-label="Quitar un billete de <?= cop($valor) ?>"
                                    >−</button>

                                    <input
                                        type="number"
                                        class="form-control cj-qty-input"
                                        name="conteo[<?= $valor ?>]"
                                        min="0"
                                        max="100000"
                                        value="0"
                                        inputmode="numeric"
                                        aria-label="Cantidad de billetes de <?= cop($valor) ?>"
                                    >

                                    <button
                                        type="button"
                                        class="cj-step"
                                        data-paso="1"
                                        aria-label="Agregar un billete de <?= cop($valor) ?>"
                                    >+</button>

                                </div>

                                <div class="cj-subtotal" data-subtotal>$0</div>

                            </div>

                        <?php endforeach; ?>

                        <!-- MONEDAS -->
                        <div class="cj-row">

                            <div class="cj-bill" style="--tono:#475467">
                                Monedas
                            </div>

                            <div class="cj-input-money">
                                <span>$</span>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="monedas"
                                    name="monedas"
                                    inputmode="numeric"
                                    value="0"
                                    aria-label="Valor total de las monedas"
                                >
                            </div>

                            <div class="cj-subtotal" id="subtotalMonedas">$0</div>

                        </div>

                        <!-- RESULTADO -->
                        <div class="cj-result" id="cjResultado">

                            <div class="cj-line">
                                <span>Efectivo contado</span>
                                <strong id="rContado">$0</strong>
                            </div>

                            <div class="cj-line">
                                <span>Efectivo que debe haber</span>
                                <strong id="rEsperado"><?= cop($resumen['efectivo_esperado']) ?></strong>
                            </div>

                            <div class="cj-line">
                                <span>Diferencia</span>
                                <strong class="cj-dif" id="rDiferencia">—</strong>
                            </div>

                        </div>

                        <!-- OBSERVACIONES -->
                        <div class="mt-3">

                            <label class="form-label" for="cierreObs">
                                Observaciones
                                <span class="text-muted fw-normal" id="cierreObsHint">(opcional)</span>
                            </label>

                            <textarea
                                class="form-control"
                                id="cierreObs"
                                name="observaciones"
                                rows="2"
                                maxlength="500"
                                placeholder="Ej: se entregó el efectivo al administrador"
                            ></textarea>

                            <div class="text-danger small mt-1" id="cierreError" role="alert" hidden></div>

                        </div>

                        <div class="mt-4 d-flex gap-2 flex-wrap">
                            <button type="button" class="cj-btn cj-btn-danger" id="btnCerrarCaja">
                                <i class="bi bi-lock-fill"></i>
                                Cerrar caja
                            </button>

                            <button
                                type="button"
                                class="cj-btn cj-btn-history"
                                id="btnResumenDia"
                                data-bs-toggle="modal"
                                data-bs-target="#modalResumenDia"
                            >
                                <i class="bi bi-clipboard-data-fill"></i>
                                Resumen del día
                            </button>
                        </div>

                    </div>

                </div>

            </form>

        </div>

        <!-- CONFIRMACIÓN DE CIERRE -->
        <div
            class="modal fade"
            id="modalCierre"
            tabindex="-1"
            aria-labelledby="tituloCierre"
            aria-hidden="true"
        >

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content" style="border-radius:18px;border:0">

                    <div class="modal-header">
                        <div>
                            <div class="cj-modal-icon">
                                <i class="bi bi-lock-fill"></i>
                            </div>

                            <h5 class="modal-title fw-bold" id="tituloCierre">
                                ¿Cerrar la caja #<?= (int)$caja['id_caja'] ?>?
                            </h5>
                        </div>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Cerrar"
                        ></button>
                    </div>

                    <div class="modal-body">

                        <div class="cj-line">
                            <span>Total que entró (con base)</span>
                            <strong><?= cop($resumen['total_entradas']) ?></strong>
                        </div>

                        <div class="cj-line">
                            <span>Efectivo contado</span>
                            <strong id="mContado">$0</strong>
                        </div>

                        <div class="cj-line">
                            <span>Efectivo que debe haber</span>
                            <strong><?= cop($resumen['efectivo_esperado']) ?></strong>
                        </div>

                        <div class="cj-line">
                            <span>Diferencia</span>
                            <strong id="mDiferencia">—</strong>
                        </div>

                        <div class="alert alert-warning small mt-3 mb-0">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            Al cerrar, no se podrán registrar más cobros en esta caja.
                            Esta acción no se puede deshacer.
                        </div>

                    </div>

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-light fw-semibold"
                            data-bs-dismiss="modal"
                        >
                            Revisar conteo
                        </button>

                        <button
                            type="button"
                            class="cj-btn cj-btn-danger"
                            id="btnConfirmarCierre"
                        >
                            <i class="bi bi-lock-fill"></i>
                            Sí, cerrar caja
                        </button>

                    </div>

                </div>

            </div>

        </div>

        <!-- MODAL OTROS INGRESOS -->
        <div
            class="modal fade"
            id="modalOtrosIngresos"
            tabindex="-1"
            aria-labelledby="tituloOtrosIngresos"
            aria-hidden="true"
        >

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content" style="border:0;border-radius:18px;overflow:hidden;">

                    <form
                        method="POST"
                        action="<?= e($baseUrl) ?>/caja/otros-ingresos"
                        id="formOtrosIngresos"
                        autocomplete="off"
                    >

                        <div class="modal-header border-0 pb-1">

                            <div>
                                <div class="d-flex align-items-center gap-2 mb-2">

                                    <div style="
                                        width:43px;
                                        height:43px;
                                        border-radius:13px;
                                        display:flex;
                                        align-items:center;
                                        justify-content:center;
                                        background:#d1fae5;
                                        color:#047857;
                                        font-size:21px;
                                    ">
                                        <i class="bi bi-plus-circle"></i>
                                    </div>

                                    <span class="badge rounded-pill text-bg-success">
                                        Caja #<?= (int)$caja['id_caja'] ?>
                                    </span>

                                </div>

                                <h5 class="modal-title fw-bold" id="tituloOtrosIngresos">
                                    Registrar otro ingreso
                                </h5>

                                <div class="cj-sub">
                                    Registre dinero recibido por conceptos diferentes a las entradas del parque.
                                </div>
                            </div>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Cerrar"
                            ></button>

                        </div>

                        <div class="modal-body pt-3">

                            <div class="mb-3">

                                <label class="form-label" for="otroConcepto">
                                    Concepto del ingreso
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="otroConcepto"
                                    name="concepto"
                                    maxlength="150"
                                    placeholder="Ej: alquiler, venta, aporte, servicio..."
                                    required
                                >

                            </div>

                            <div class="mb-3">

                                <label class="form-label" for="otroValor">
                                    Valor recibido
                                </label>

                                <div class="cj-input-money">
                                    <span>$</span>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="otroValor"
                                        name="valor"
                                        inputmode="numeric"
                                        placeholder="0"
                                        required
                                    >
                                </div>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">
                                    Medio de pago
                                </label>

                                <input
                                    type="hidden"
                                    name="metodo_pago"
                                    id="otroMetodoPago"
                                    value="efectivo"
                                >

                                <div class="cj-payment-options">

                                    <button
                                        type="button"
                                        class="cj-payment-option active"
                                        data-metodo="efectivo"
                                        aria-pressed="true"
                                    >
                                        <i class="bi bi-cash-coin"></i>
                                        Efectivo
                                    </button>

                                    <button
                                        type="button"
                                        class="cj-payment-option"
                                        data-metodo="transferencia"
                                        aria-pressed="false"
                                    >
                                        <i class="bi bi-phone"></i>
                                        Transferencia
                                    </button>

                                    <button
                                        type="button"
                                        class="cj-payment-option"
                                        data-metodo="tarjeta"
                                        aria-pressed="false"
                                    >
                                        <i class="bi bi-credit-card"></i>
                                        Tarjeta
                                    </button>

                                    <button
                                        type="button"
                                        class="cj-payment-option"
                                        data-metodo="otro"
                                        aria-pressed="false"
                                    >
                                        <i class="bi bi-three-dots"></i>
                                        Otro
                                    </button>

                                </div>

                            </div>

                            <div class="mb-2">

                                <label class="form-label" for="otroObservaciones">
                                    Observaciones (opcional)
                                </label>

                                <textarea
                                    class="form-control"
                                    id="otroObservaciones"
                                    name="observaciones"
                                    rows="2"
                                    maxlength="90"
                                    placeholder="Información adicional del ingreso"
                                ></textarea>

                            </div>

                            <div
                                class="alert alert-info small mb-0 mt-3"
                                style="border-radius:11px;"
                            >
                                <i class="bi bi-info-circle me-1"></i>
                                Este ingreso quedará registrado en la caja actual y se tendrá en cuenta automáticamente en el cierre.
                            </div>

                            <div
                                class="text-danger small mt-2"
                                id="otroIngresoError"
                                role="alert"
                                hidden
                            ></div>

                        </div>

                        <div class="modal-footer border-0 pt-1">

                            <button
                                type="button"
                                class="btn btn-light fw-semibold"
                                data-bs-dismiss="modal"
                            >
                                Cancelar
                            </button>

                            <button
                                type="submit"
                                class="cj-btn cj-btn-income"
                                id="btnGuardarOtroIngreso"
                            >
                                <i class="bi bi-check-circle"></i>
                                Registrar ingreso
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

        <!-- MODAL HISTORIAL DE OTROS INGRESOS -->
        <div
            class="modal fade"
            id="modalHistorialOtrosIngresos"
            tabindex="-1"
            aria-labelledby="tituloHistorialOtrosIngresos"
            aria-hidden="true"
        >

            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

                <div class="modal-content" style="border:0;border-radius:18px;overflow:hidden;">

                    <div class="modal-header border-0 pb-2">

                        <div>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <div style="
                                    width:43px;
                                    height:43px;
                                    border-radius:13px;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                    background:#e0e7ff;
                                    color:#4338ca;
                                    font-size:21px;
                                ">
                                    <i class="bi bi-clock-history"></i>
                                </div>

                                <span class="badge rounded-pill text-bg-primary">
                                    Caja #<?= (int)$caja['id_caja'] ?>
                                </span>
                            </div>

                            <h5 class="modal-title fw-bold" id="tituloHistorialOtrosIngresos">
                                Historial de otros ingresos
                            </h5>

                            <div class="cj-sub">
                                Consulte los ingresos adicionales registrados en esta caja.
                            </div>
                        </div>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Cerrar"
                        ></button>

                    </div>

                    <div class="modal-body pt-2">

                        <form id="formFiltroHistorial" class="row g-2 align-items-end mb-3">

                            <div class="col-md-3">
                                <label class="form-label" for="historialDesde">Desde</label>
                                <input
                                    type="date"
                                    class="form-control"
                                    id="historialDesde"
                                    name="desde"
                                    value="<?= e(date('Y-m-d', strtotime($caja['fecha_apertura']))) ?>"
                                >
                            </div>

                            <div class="col-md-3">
                                <label class="form-label" for="historialHasta">Hasta</label>
                                <input
                                    type="date"
                                    class="form-control"
                                    id="historialHasta"
                                    name="hasta"
                                    value="<?= e(date('Y-m-d')) ?>"
                                >
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="historialBuscar">Buscar concepto</label>
                                <input
                                    type="search"
                                    class="form-control"
                                    id="historialBuscar"
                                    name="buscar"
                                    placeholder="Escriba el concepto..."
                                >
                            </div>

                            <div class="col-md-2 d-grid">
                                <button type="submit" class="cj-btn">
                                    <i class="bi bi-search"></i>
                                    Consultar
                                </button>
                            </div>

                        </form>

                        <div id="historialError" class="alert alert-danger py-2" role="alert" hidden></div>

                        <div id="historialCargando" class="text-center py-5" hidden>
                            <div class="spinner-border text-primary" role="status"></div>
                            <div class="cj-sub mt-2">Consultando ingresos...</div>
                        </div>

                        <div id="historialVacio" class="text-center py-5" hidden>
                            <i class="bi bi-inbox text-muted" style="font-size:38px;"></i>
                            <div class="fw-bold mt-2">No hay otros ingresos registrados</div>
                            <div class="cj-sub">Intente cambiar el rango de fechas o el texto de búsqueda.</div>
                        </div>

                        <div id="historialContenido" hidden>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle cj-history-table mb-3">
                                    <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Concepto / Descripción</th>
                                            <th>Medio de pago</th>
                                            <th>Registrado por</th>
                                            <th class="text-end">Valor</th>
                                        </tr>
                                    </thead>

                                    <tbody id="historialTabla"></tbody>
                                </table>
                            </div>

                            <div class="row g-2 align-items-center">

                                <div class="col-md-6">
                                    <div class="cj-sub" id="historialCantidad">0 registros</div>
                                </div>

                                <div class="col-md-6">
                                    <div class="cj-history-total d-flex justify-content-between align-items-center">
                                        <span>Total de otros ingresos</span>
                                        <strong id="historialTotal">$0</strong>
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="modal-footer border-0">
                        <button
                            type="button"
                            class="btn btn-light fw-semibold"
                            data-bs-dismiss="modal"
                        >
                            Cerrar
                        </button>
                    </div>

                </div>

            </div>

        </div>


        <!-- REGISTRAR RETIRO DE EFECTIVO -->
        <div class="modal fade" id="modalRetiroEfectivo" tabindex="-1" aria-labelledby="tituloRetiroEfectivo" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border:0;border-radius:18px;overflow:hidden;">
                    <div class="modal-header border-0">
                        <div>
                            <h5 class="modal-title fw-bold" id="tituloRetiroEfectivo">
                                <i class="bi bi-cash-stack text-primary me-2"></i>Registrar retiro de efectivo
                            </h5>
                            <div class="cj-sub">Registre la salida de dinero de la caja y su motivo.</div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <form method="POST" action="<?= e($baseUrl) ?>/caja/retirar" id="formRetiroEfectivo" autocomplete="off">
                        <input type="hidden" name="id_caja" value="<?= (int)$caja['id_caja'] ?>">
                        <div class="modal-body pt-0">
                            <div class="mb-3">
                                <label for="retiroValor" class="form-label fw-semibold">Valor del retiro</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="retiroValor" name="valor" min="1" step="1" required placeholder="Ej. 50000">
                                </div>
                            </div>
                            <div class="mb-2">
                                <label for="retiroDescripcion" class="form-label fw-semibold">Motivo / descripción</label>
                                <textarea class="form-control" id="retiroDescripcion" name="descripcion" rows="3" maxlength="500" required placeholder="Describa el motivo del retiro..."></textarea>
                            </div>
                            <div id="retiroError" class="alert alert-danger py-2 mt-3 mb-0" role="alert" hidden></div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-light fw-semibold" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary fw-bold" id="btnGuardarRetiro">
                                <i class="bi bi-check-circle me-1"></i>Registrar retiro
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- RESUMEN DEL DÍA -->
        <?php
            $rd = $resumenDia;
            $etMedio = ['efectivo' => 'Efectivo', 'transferencia' => 'Transferencia', 'tarjeta' => 'Tarjeta', 'otro' => 'Otros medios'];
            $etOrigen = ['ingreso_nino' => 'Entradas al parque', 'venta' => 'Venta de productos', 'reserva' => 'Reservas', 'otro_ingreso' => 'Otros ingresos'];
        ?>
        <style>
            .rd-kpi{border:1px solid #e5e7eb;border-radius:14px;padding:12px 14px;background:#fff;height:100%}
            .rd-kpi small{display:block;color:#64748b;font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:.3px}
            .rd-kpi strong{font-size:1.25rem;font-weight:800}
            .rd-sec{font-weight:800;font-size:13px;margin:18px 0 8px;display:flex;align-items:center;gap:6px}
            .rd-tabla{font-size:13px}.rd-tabla th{font-size:11px;text-transform:uppercase;color:#64748b}
            .rd-tabla .num{text-align:right;white-space:nowrap}
            .rd-ing{color:#047857;font-weight:700}.rd-gas{color:#b91c1c;font-weight:700}
            .btn-wa{background:#16a34a;color:#fff;font-weight:800;border:0}.btn-wa:hover{background:#15803d;color:#fff}
        </style>

        <div class="modal fade" id="modalResumenDia" tabindex="-1" aria-labelledby="tituloResumenDia" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content" style="border:0;border-radius:18px;overflow:hidden;">

                    <div class="modal-header border-0 pb-0">
                        <div>
                            <span class="badge rounded-pill text-bg-primary mb-1">Caja #<?= (int)$caja['id_caja'] ?></span>
                            <h5 class="modal-title fw-bold" id="tituloResumenDia">Resumen del día</h5>
                            <?php if ($rd): ?>
                                <div class="cj-sub">
                                    Abierta el <?= e(date('d/m/Y h:i A', strtotime($rd['caja']['apertura']))) ?>
                                    por <strong><?= e($rd['caja']['usuario']) ?></strong>
                                    · Datos al <?= e(date('h:i A', strtotime($rd['generado']))) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>

                    <div class="modal-body">
                    <?php if (!$rd): ?>

                        <div class="alert alert-warning mb-0">
                            No fue posible cargar el resumen en este momento. Intente de nuevo o revise el registro de errores del servidor.
                        </div>

                    <?php else: ?>

                        <div class="row g-2">
                            <div class="col-6 col-lg-3"><div class="rd-kpi"><small>Saldo inicial</small><strong><?= cop($rd['saldo_inicial']) ?></strong></div></div>
                            <div class="col-6 col-lg-3"><div class="rd-kpi"><small>Total ingresos</small><strong class="rd-ing"><?= cop($rd['total_ingresos']) ?></strong></div></div>
                            <div class="col-6 col-lg-3"><div class="rd-kpi"><small>Total gastos</small><strong class="rd-gas"><?= cop($rd['total_gastos']) ?></strong></div></div>
                            <div class="col-6 col-lg-3"><div class="rd-kpi"><small>Retiros de efectivo</small><strong class="rd-gas"><?= cop($rd['total_retiros'] ?? 0) ?></strong></div></div>
                            <div class="col-6 col-lg-3"><div class="rd-kpi"><small>Efectivo esperado en caja</small><strong><?= cop($rd['efectivo_esperado']) ?></strong></div></div>
                        </div>

                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="rd-sec"><i class="bi bi-credit-card-2-front-fill"></i> Ingresos por medio de pago</div>
                                <table class="table table-sm rd-tabla">
                                    <tbody>
                                    <?php foreach ($etMedio as $k => $et): ?>
                                        <tr><td><?= e($et) ?></td><td class="num"><?= cop($rd['medios'][$k] ?? 0) ?></td></tr>
                                    <?php endforeach; ?>
                                        <tr class="fw-bold"><td>Total ingresos</td><td class="num"><?= cop($rd['total_ingresos']) ?></td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-lg-6">
                                <div class="rd-sec"><i class="bi bi-diagram-3-fill"></i> Ingresos por concepto</div>
                                <table class="table table-sm rd-tabla">
                                    <thead><tr><th>Concepto</th><th class="num">Pagos</th><th class="num">Valor</th></tr></thead>
                                    <tbody>
                                    <?php if (!$rd['origenes']): ?>
                                        <tr><td colspan="3" class="text-muted text-center">Sin ingresos todavía.</td></tr>
                                    <?php endif; ?>
                                    <?php foreach ($rd['origenes'] as $o => $d): ?>
                                        <tr><td><?= e($etOrigen[$o] ?? $o) ?></td><td class="num"><?= (int)$d['cantidad'] ?></td><td class="num"><?= cop($d['total']) ?></td></tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="rd-sec"><i class="bi bi-people-fill"></i> Niños que ingresaron: <?= (int)$rd['ninos'] ?></div>
                        <?php if ($rd['planes']): ?>
                            <table class="table table-sm rd-tabla">
                                <thead><tr><th>Plan</th><th class="num">Niños</th><th class="num">Valor de planes</th></tr></thead>
                                <tbody>
                                <?php foreach ($rd['planes'] as $p): ?>
                                    <tr><td><?= e($p['plan']) ?></td><td class="num"><?= (int)$p['cantidad'] ?></td><td class="num"><?= cop($p['total']) ?></td></tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>

                        <div class="rd-sec"><i class="bi bi-cup-hot-fill"></i> Productos vendidos</div>
                        <div class="table-responsive">
                        <table class="table table-sm rd-tabla">
                            <thead><tr><th>Producto</th><th>Categoría</th><th class="num">Cantidad</th><th class="num">Total</th></tr></thead>
                            <tbody>
                            <?php if (!$rd['productos']): ?>
                                <tr><td colspan="4" class="text-muted text-center">No se han vendido productos.</td></tr>
                            <?php endif; ?>
                            <?php $totProd = 0; foreach ($rd['productos'] as $p): $totProd += $p['total']; ?>
                                <tr><td><?= e($p['producto']) ?></td><td><?= e($p['categoria']) ?></td><td class="num"><?= rtrim(rtrim(number_format($p['cantidad'], 2, ',', '.'), '0'), ',') ?></td><td class="num"><?= cop($p['total']) ?></td></tr>
                            <?php endforeach; ?>
                            <?php if ($rd['productos']): ?>
                                <tr class="fw-bold"><td colspan="2">Total productos</td><td class="num"><?= rtrim(rtrim(number_format($rd['unidades'], 2, ',', '.'), '0'), ',') ?></td><td class="num"><?= cop($totProd) ?></td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                        </div>

                        <div class="rd-sec"><i class="bi bi-arrow-up-circle-fill"></i> Gastos del día</div>
                        <div class="table-responsive">
                        <table class="table table-sm rd-tabla">
                            <thead><tr><th>Hora</th><th>Categoría</th><th>Concepto</th><th class="num">Valor</th></tr></thead>
                            <tbody>
                            <?php if (!$rd['gastos']): ?>
                                <tr><td colspan="4" class="text-muted text-center">No hay gastos registrados.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($rd['gastos'] as $g): ?>
                                <tr><td><?= e($g['hora']) ?></td><td><?= e($g['categoria']) ?></td><td><?= e($g['concepto']) ?></td><td class="num rd-gas"><?= cop($g['valor']) ?></td></tr>
                            <?php endforeach; ?>
                            <?php if ($rd['gastos']): ?>
                                <tr class="fw-bold"><td colspan="3">Total gastos</td><td class="num"><?= cop($rd['total_gastos']) ?></td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                        </div>

                        <div class="rd-sec"><i class="bi bi-list-ul"></i> Todos los movimientos (<?= count($rd['movimientos']) ?>)</div>
                        <div class="table-responsive">
                        <table class="table table-sm rd-tabla">
                            <thead><tr><th>Hora</th><th>Tipo</th><th>Concepto</th><th>Medio</th><th class="num">Valor</th></tr></thead>
                            <tbody>
                            <?php if (!$rd['movimientos']): ?>
                                <tr><td colspan="5" class="text-muted text-center">Aún no hay movimientos.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($rd['movimientos'] as $m): $ing = $m['tipo'] === 'ingreso'; $retiro = $m['tipo'] === 'retiro'; ?>
                                <tr>
                                    <td><?= e($m['hora']) ?></td>
                                    <td><span class="<?= $ing ? 'rd-ing' : 'rd-gas' ?>"><?= $ing ? 'Ingreso' : ($retiro ? 'Retiro' : 'Gasto') ?></span></td>
                                    <td><?= e($m['concepto']) ?></td>
                                    <td><?= e($etMedio[$m['metodo']] ?? ($m['metodo'] ?? '—')) ?></td>
                                    <td class="num <?= $ing ? 'rd-ing' : 'rd-gas' ?>"><?= $ing ? '+' : '−' ?><?= cop($m['valor']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                        </div>

                    <?php endif; ?>
                    </div>

                    <div class="modal-footer border-0 flex-wrap gap-2">
                        <button type="button" class="btn btn-outline-secondary fw-semibold me-auto" id="btnActualizarResumen">
                            <i class="bi bi-arrow-clockwise"></i> Actualizar
                        </button>
                        <button type="button" class="btn btn-light fw-semibold" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-wa" id="btnWhatsappResumen" <?= $rd ? '' : 'disabled' ?>>
                            <i class="bi bi-whatsapp"></i> Enviar por WhatsApp
                        </button>
                    </div>

                </div>
            </div>
        </div>

    <?php endif; ?>

</div>

<!-- JAVASCRIPT APERTURA -->
<script>
(function () {

    const input = document.getElementById('saldoInicial');

    if (!input) return;

    const formatear = () => {
        const limpio = input.value.replace(/\D/g, '');
        input.value = limpio === '' ? '0' : Number(limpio).toLocaleString('es-CO');
    };

    input.addEventListener('input', formatear);

    document.querySelectorAll('.cj-quick button').forEach(boton => {

        boton.addEventListener('click', () => {

            input.value = Number(boton.dataset.valor).toLocaleString('es-CO');
            input.focus();

        });

    });

})();
</script>

<?php if ($caja): ?>

<!-- JAVASCRIPT CIERRE -->
<script>
(function () {

    const form = document.getElementById('formCierre');

    if (!form) return;

    const ESPERADO = <?= json_encode((float)$resumen['efectivo_esperado']) ?>;

    const fmt = v => '$' + Math.round(v).toLocaleString('es-CO');

    const soloNumeros = t => Number(String(t || '').replace(/\D/g, '')) || 0;

    const $ = id => document.getElementById(id);

    let dif = 0;
    let contado = 0;

    function textoDiferencia(d) {

        if (Math.abs(d) < 1) return 'Caja cuadrada';

        return (d > 0 ? 'Sobrante ' : 'Faltante ') + fmt(Math.abs(d));

    }

    function calcular() {

        let total = 0;

        form.querySelectorAll('.cj-row[data-valor]').forEach(fila => {

            const input = fila.querySelector('input');

            const cantidad = Math.max(
                0,
                Math.min(100000, parseInt(input.value, 10) || 0)
            );

            const subtotal = cantidad * Number(fila.dataset.valor);

            fila.querySelector('[data-subtotal]').textContent = fmt(subtotal);

            total += subtotal;

        });

        const monedas = soloNumeros($('monedas').value);

        $('subtotalMonedas').textContent = fmt(monedas);

        contado = total + monedas;

        dif = Math.round(contado - ESPERADO);

        $('rContado').textContent = fmt(contado);

        $('rDiferencia').textContent = textoDiferencia(dif);

        const cajaResultado = $('cjResultado');

        cajaResultado.classList.remove(
            'is-ok',
            'is-sobra',
            'is-falta'
        );

        cajaResultado.classList.add(
            Math.abs(dif) < 1
                ? 'is-ok'
                : (dif > 0 ? 'is-sobra' : 'is-falta')
        );

        $('cierreObsHint').textContent = Math.abs(dif) >= 1
            ? '(obligatoria: hay diferencia)'
            : '(opcional)';

    }

    form.querySelectorAll('.cj-step').forEach(boton => {

        boton.addEventListener('click', () => {

            const input = boton.closest('.cj-qty').querySelector('input');

            const nuevo = (parseInt(input.value, 10) || 0)
                + Number(boton.dataset.paso);

            input.value = Math.max(0, nuevo);

            calcular();

        });

    });

    form.querySelectorAll('.cj-qty-input').forEach(input => {

        input.addEventListener('input', calcular);

        input.addEventListener('focus', () => input.select());

    });

    $('monedas').addEventListener('input', ev => {

        const v = soloNumeros(ev.target.value);

        ev.target.value = v
            ? v.toLocaleString('es-CO')
            : '0';

        calcular();

    });

    $('btnLimpiarConteo').addEventListener('click', () => {

        form.querySelectorAll('.cj-qty-input').forEach(i => i.value = 0);

        $('monedas').value = '0';

        calcular();

    });

    form.addEventListener('keydown', ev => {

        if (
            ev.key === 'Enter'
            && ev.target.tagName !== 'TEXTAREA'
        ) {
            ev.preventDefault();
        }

    });

    $('btnCerrarCaja').addEventListener('click', () => {

        const obs = $('cierreObs').value.trim();

        const error = $('cierreError');

        error.hidden = true;

        if (Math.abs(dif) >= 1 && obs === '') {

            error.textContent =
                'Hay una diferencia en el conteo. Escriba una observación que la explique.';

            error.hidden = false;

            $('cierreObs').focus();

            return;

        }

        $('mContado').textContent = fmt(contado);

        $('mDiferencia').textContent = textoDiferencia(dif);

        new bootstrap.Modal($('modalCierre')).show();

    });

    $('btnConfirmarCierre').addEventListener('click', ev => {

        ev.currentTarget.disabled = true;

        ev.currentTarget.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span>Cerrando…';

        form.submit();

    });

    calcular();

})();
</script>

<!-- JAVASCRIPT OTROS INGRESOS -->
<script>
(function () {

    const form = document.getElementById('formOtrosIngresos');

    if (!form) return;

    const inputValor = document.getElementById('otroValor');
    const inputMetodo = document.getElementById('otroMetodoPago');
    const inputConcepto = document.getElementById('otroConcepto');
    const botonesMetodo = document.querySelectorAll('.cj-payment-option');
    const error = document.getElementById('otroIngresoError');
    const botonGuardar = document.getElementById('btnGuardarOtroIngreso');

    const soloNumeros = valor =>
        String(valor || '').replace(/\D/g, '');

    inputValor.addEventListener('input', function () {

        const limpio = soloNumeros(this.value);

        this.value = limpio
            ? Number(limpio).toLocaleString('es-CO')
            : '';

    });

    botonesMetodo.forEach(boton => {

        boton.addEventListener('click', function () {

            botonesMetodo.forEach(opcion => {

                opcion.classList.remove('active');
                opcion.setAttribute('aria-pressed', 'false');

            });

            this.classList.add('active');
            this.setAttribute('aria-pressed', 'true');

            inputMetodo.value = this.dataset.metodo;

        });

    });

    form.addEventListener('submit', function (ev) {

        error.hidden = true;
        error.textContent = '';

        const concepto = inputConcepto.value.trim();
        const valor = Number(soloNumeros(inputValor.value));

        if (!concepto) {

            ev.preventDefault();

            error.textContent = 'Escriba el concepto del ingreso.';
            error.hidden = false;

            inputConcepto.focus();

            return;

        }

        if (!valor || valor <= 0) {

            ev.preventDefault();

            error.textContent = 'Ingrese un valor mayor que cero.';
            error.hidden = false;

            inputValor.focus();

            return;

        }

        if (!['efectivo', 'transferencia', 'tarjeta', 'otro'].includes(inputMetodo.value)) {

            ev.preventDefault();

            error.textContent = 'Seleccione un medio de pago.';
            error.hidden = false;

            return;

        }

        botonGuardar.disabled = true;

        botonGuardar.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span>Registrando...';

    });

    const modal = document.getElementById('modalOtrosIngresos');

    modal.addEventListener('hidden.bs.modal', function () {

        form.reset();

        inputMetodo.value = 'efectivo';

        botonesMetodo.forEach(boton => {

            const seleccionado = boton.dataset.metodo === 'efectivo';

            boton.classList.toggle('active', seleccionado);

            boton.setAttribute(
                'aria-pressed',
                seleccionado ? 'true' : 'false'
            );

        });

        error.hidden = true;
        error.textContent = '';

        botonGuardar.disabled = false;

        botonGuardar.innerHTML =
            '<i class="bi bi-check-circle"></i> Registrar ingreso';

    });

})();
</script>

<!-- JAVASCRIPT REGISTRO DE RETIROS -->
<script>
(function () {
    const form = document.getElementById('formRetiroEfectivo');
    if (!form) return;

    const valor = document.getElementById('retiroValor');
    const descripcion = document.getElementById('retiroDescripcion');
    const error = document.getElementById('retiroError');
    const boton = document.getElementById('btnGuardarRetiro');
    const modal = document.getElementById('modalRetiroEfectivo');

    form.addEventListener('submit', function (ev) {
        error.hidden = true;
        error.textContent = '';

        if (!Number(valor.value) || Number(valor.value) <= 0) {
            ev.preventDefault();
            error.textContent = 'Ingrese un valor mayor que cero.';
            error.hidden = false;
            valor.focus();
            return;
        }

        if (!descripcion.value.trim()) {
            ev.preventDefault();
            error.textContent = 'Escriba el motivo o descripción del retiro.';
            error.hidden = false;
            descripcion.focus();
            return;
        }

        boton.disabled = true;
        boton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Registrando...';
    });

    modal.addEventListener('hidden.bs.modal', function () {
        form.reset();
        error.hidden = true;
        error.textContent = '';
        boton.disabled = false;
        boton.innerHTML = '<i class="bi bi-check-circle me-1"></i>Registrar retiro';
    });
})();
</script>

<!-- JAVASCRIPT HISTORIAL DE OTROS INGRESOS -->
<script>
(function () {

    const modal = document.getElementById('modalHistorialOtrosIngresos');

    if (!modal) return;

    const form = document.getElementById('formFiltroHistorial');
    const tabla = document.getElementById('historialTabla');
    const contenido = document.getElementById('historialContenido');
    const cargando = document.getElementById('historialCargando');
    const vacio = document.getElementById('historialVacio');
    const error = document.getElementById('historialError');
    const total = document.getElementById('historialTotal');
    const cantidad = document.getElementById('historialCantidad');

    const fmt = valor =>
        '$' + Number(valor || 0).toLocaleString('es-CO', {
            maximumFractionDigits: 0
        });

    const escapar = valor => {
        const elemento = document.createElement('span');
        elemento.textContent = valor ?? '';
        return elemento.innerHTML;
    };

    const fechaFormato = valor => {

        if (!valor) return '—';

        const fecha = String(valor).replace('T', ' ');

        const partes = fecha.split(' ');

        if (!partes[0]) return escapar(valor);

        const fechaPartes = partes[0].split('-');

        if (fechaPartes.length !== 3) return escapar(valor);

        return fechaPartes[2] + '/' + fechaPartes[1] + '/' + fechaPartes[0]
            + (partes[1] ? ' ' + partes[1].substring(0, 5) : '');

    };

    function mostrarEstado(estado) {

        cargando.hidden = estado !== 'cargando';
        contenido.hidden = estado !== 'contenido';
        vacio.hidden = estado !== 'vacio';
        error.hidden = estado !== 'error';

    }

    function mostrarError(mensaje) {

        error.textContent = mensaje;
        mostrarEstado('error');

    }

    function renderizar(registros, respuesta) {

        tabla.innerHTML = '';

        if (!Array.isArray(registros) || registros.length === 0) {

            mostrarEstado('vacio');

            total.textContent = fmt(respuesta.total || 0);

            cantidad.textContent = '0 registros';

            return;

        }

        registros.forEach(registro => {

            const fila = document.createElement('tr');

            const fecha = registro.fecha_movimiento
                || registro.fecha
                || '';

            const descripcion = registro.descripcion
                || registro.concepto
                || 'Sin descripción';

            const metodo = registro.metodo_pago
                || 'No especificado';

            const usuario = registro.usuario
                || registro.nombre_usuario
                || registro.usuario_registro
                || '—';

            const valor = Number(registro.valor || 0);

            fila.innerHTML = `
                <td>${escapar(fechaFormato(fecha))}</td>
                <td class="fw-semibold">${escapar(descripcion)}</td>
                <td>
                    <span class="badge rounded-pill text-bg-light border">
                        ${escapar(metodo.charAt(0).toUpperCase() + metodo.slice(1))}
                    </span>
                </td>
                <td>${escapar(usuario)}</td>
                <td class="text-end fw-bold">${fmt(valor)}</td>
            `;

            tabla.appendChild(fila);

        });

        total.textContent = fmt(respuesta.total || 0);

        cantidad.textContent =
            Number(respuesta.cantidad ?? registros.length)
            + (Number(respuesta.cantidad ?? registros.length) === 1
                ? ' registro'
                : ' registros');

        mostrarEstado('contenido');

    }

    async function consultar() {

        mostrarEstado('cargando');

        error.textContent = '';

        const datos = new FormData(form);

        const parametros = new URLSearchParams();

        parametros.set('ajax', '1');
        parametros.set('desde', datos.get('desde') || '');
        parametros.set('hasta', datos.get('hasta') || '');
        parametros.set('buscar', datos.get('buscar') || '');

        const url = <?= json_encode($baseUrl . '/caja/otros-ingresos') ?>
            + '?' + parametros.toString();

        try {

            const respuesta = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            const texto = await respuesta.text();

            let datosRespuesta;

            try {
                datosRespuesta = JSON.parse(texto);
            } catch (e) {
                throw new Error('El servidor no devolvió una respuesta JSON válida.');
            }

            if (!respuesta.ok || datosRespuesta.error) {
                throw new Error(
                    datosRespuesta.error
                    || datosRespuesta.mensaje
                    || 'No fue posible consultar los otros ingresos.'
                );
            }

            const registros = Array.isArray(datosRespuesta)
                ? datosRespuesta
                : (datosRespuesta.registros || []);

            renderizar(registros, datosRespuesta);

        } catch (err) {

            mostrarError(
                err.message || 'No fue posible consultar los otros ingresos.'
            );

        }

    }

    form.addEventListener('submit', function (ev) {

        ev.preventDefault();

        const desde = document.getElementById('historialDesde').value;
        const hasta = document.getElementById('historialHasta').value;

        if (desde && hasta && desde > hasta) {

            mostrarError('La fecha inicial no puede ser posterior a la fecha final.');

            return;

        }

        consultar();

    });

    modal.addEventListener('shown.bs.modal', function () {
        consultar();
    });

})();
</script>

<!-- JAVASCRIPT RESUMEN DEL DÍA -->
<script>
(function () {

    // Número al que se envía el resumen (con indicativo de país, sin + ni espacios).
    // Diana Perdomo (administradora): 317 658 4314  ->  57 + 3176584314
    const WHATSAPP_NUMERO = '573176584314';

    const R = <?= json_encode($resumenDia, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
    const modalEl = document.getElementById('modalResumenDia');
    if (!modalEl) return;

    const cop = v => '$' + Math.round(Number(v) || 0).toLocaleString('es-CO');
    const num = v => String(Math.round((Number(v) || 0) * 100) / 100).replace('.', ',');
    const MEDIOS = { efectivo: 'Efectivo', transferencia: 'Transferencia', tarjeta: 'Tarjeta', otro: 'Otros medios' };
    const ORIGEN = { ingreso_nino: 'Entradas al parque', venta: 'Venta de productos', reserva: 'Reservas', otro_ingreso: 'Otros ingresos' };

    function fechaLarga(s) {
        const d = new Date(String(s).replace(' ', 'T'));
        return d.toLocaleDateString('es-CO', { day: '2-digit', month: '2-digit', year: 'numeric' }) + ' ' +
               d.toLocaleTimeString('es-CO', { hour: '2-digit', minute: '2-digit' });
    }

    function armarMensaje() {
        const L = [];

        L.push('*RESUMEN DEL DÍA · The Thronos*');
        L.push('Caja #' + R.caja.id + ' · Abierta ' + fechaLarga(R.caja.apertura));
        if (R.caja.usuario) L.push('Cajero: ' + R.caja.usuario);
        L.push('Reporte: ' + fechaLarga(R.generado));
        L.push('');

        L.push('*INGRESOS: ' + cop(R.total_ingresos) + '*');
        Object.keys(MEDIOS).forEach(k => L.push('• ' + MEDIOS[k] + ': ' + cop(R.medios[k])));
        L.push('');

        const origenes = Object.keys(R.origenes || {});
        if (origenes.length) {
            L.push('*Por concepto*');
            origenes.forEach(o => L.push('• ' + (ORIGEN[o] || o) + ' (' + R.origenes[o].cantidad + '): ' + cop(R.origenes[o].total)));
            L.push('');
        }

        L.push('*Niños que ingresaron:* ' + R.ninos);
        (R.planes || []).forEach(p => L.push('• ' + p.plan + ': ' + p.cantidad));
        L.push('');

        L.push('*GASTOS: ' + cop(R.total_gastos) + '*');
        L.push('*RETIROS DE EFECTIVO: ' + cop(R.total_retiros || 0) + '*');
        if (!R.gastos.length) L.push('• Sin gastos');
        R.gastos.forEach(g => L.push('• ' + g.hora + ' ' + [g.categoria, g.concepto].filter(Boolean).join(' · ') + ': ' + cop(g.valor)));
        L.push('');

        L.push('*PRODUCTOS VENDIDOS* (' + num(R.unidades) + ' unidades)');
        if (!R.productos.length) L.push('• Ninguno');
        R.productos.forEach(p => L.push('• ' + num(p.cantidad) + ' × ' + p.producto + ': ' + cop(p.total)));
        L.push('');

        L.push('Saldo inicial: ' + cop(R.saldo_inicial));
        L.push('*EFECTIVO ESPERADO EN CAJA: ' + cop(R.efectivo_esperado) + '*');
        L.push('');

        // Movimientos: se agregan mientras el mensaje no sea demasiado largo para el enlace de WhatsApp.
        const LIMITE = 5500;
        let texto = L.join('\n');
        const movs = R.movimientos || [];

        if (movs.length) {
            const enc = encodeURIComponent;
            let bloque = '*MOVIMIENTOS (' + movs.length + ')*';
            let incluidos = 0;

            for (const m of movs) {
                const tipoMovimiento = m.tipo === 'ingreso' ? 'Ingreso' : (m.tipo === 'retiro' ? 'Retiro' : 'Egreso');
                const linea = '\n' + m.hora + ' · ' + tipoMovimiento + ' ' + (m.tipo === 'ingreso' ? '+' : '−') + cop(m.valor) +
                              ' · ' + m.concepto + (m.metodo ? ' · ' + (MEDIOS[m.metodo] || m.metodo) : '');
                if (enc(texto + bloque + linea).length > LIMITE) break;
                bloque += linea;
                incluidos++;
            }

            if (incluidos < movs.length) {
                bloque += '\n… y ' + (movs.length - incluidos) + ' movimientos más (ver detalle en el sistema).';
            }

            texto += bloque;
        }

        return texto;
    }

    const btnWa = document.getElementById('btnWhatsappResumen');
    if (btnWa) {
        btnWa.addEventListener('click', () => {
            if (!R) return;
            const url = 'https://wa.me/' + WHATSAPP_NUMERO + '?text=' + encodeURIComponent(armarMensaje());
            window.open(url, '_blank', 'noopener');
        });
    }

    // Actualizar: recarga la página y vuelve a abrir el resumen.
    const btnAct = document.getElementById('btnActualizarResumen');
    if (btnAct) {
        btnAct.addEventListener('click', () => {
            location.href = location.pathname + location.search + '#resumen-dia';
            location.reload();
        });
    }

    if (location.hash === '#resumen-dia' && window.bootstrap) {
        history.replaceState(null, '', location.pathname + location.search);
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }

})();
</script>

<?php endif; ?>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>