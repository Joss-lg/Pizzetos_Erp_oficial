<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cierre de Caja - Pizzetos</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #1e293b; margin: 0; padding: 0; background: #fff; }

        /* ── Saltos de página ── */
        .page-break { page-break-before: always; }

        /* ── Utilidades ── */
        .text-center { text-align: center; }
        .text-right  { text-align: right; }
        .bold        { font-weight: bold; }
        .italic      { font-style: italic; }
        .upper       { text-transform: uppercase; }

        /* ── Cabecera de cada página ── */
        .page-header {
            background-color: #1e293b;
            padding: 18px 24px 14px;
            margin-bottom: 0;
        }
        .page-header-title {
            color: #f8fafc;
            font-size: 22px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }
        .page-header-sub {
            color: #94a3b8;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 4px 0 0;
        }
        .accent-bar {
            background-color: #f59e0b;
            height: 5px;
            margin: 0;
        }

        /* ── Cuerpo de cada página ── */
        .page-body { padding: 20px 24px 24px; }

        /* ── Info meta (cajero, fechas) ── */
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .meta-table td { padding: 5px 0; font-size: 11px; color: #475569; }
        .meta-table .meta-label { font-weight: bold; color: #1e293b; width: 90px; }

        /* ── Tarjetas de métricas ── */
        .metrics-table { width: 100%; border-collapse: separate; border-spacing: 8px; margin-bottom: 4px; }
        .metric-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px 16px;
            text-align: center;
        }
        .metric-label {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #94a3b8;
            margin-bottom: 6px;
        }
        .metric-value {
            font-size: 20px;
            font-weight: bold;
            color: #1e293b;
        }
        .metric-value.positive { color: #16a34a; }
        .metric-value.negative { color: #dc2626; }
        .metric-value.amber    { color: #d97706; }

        /* ── Separador de sección ── */
        .section-heading {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #94a3b8;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 5px;
            margin: 20px 0 10px;
        }

        /* ── Tabla de métodos de pago (pág 1) ── */
        .pay-table { width: 100%; border-collapse: collapse; }
        .pay-table td { padding: 9px 12px; border-bottom: 1px solid #f1f5f9; }
        .pay-table .pay-label { font-weight: bold; font-size: 12px; }
        .pay-table .pay-amount { font-size: 14px; font-weight: bold; text-align: right; }
        .color-efectivo     { color: #16a34a; }
        .color-tarjeta      { color: #9333ea; }
        .color-transferencia{ color: #2563eb; }
        .color-red          { color: #dc2626; }

        /* ── Recuadro de Arqueo Final ── */
        .arqueo-box {
            background-color: #fffbeb;
            border: 2px solid #f59e0b;
            border-radius: 10px;
            padding: 18px 20px;
            margin-top: 22px;
        }
        .arqueo-box-title {
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #92400e;
            text-align: center;
            margin-bottom: 12px;
        }
        .arqueo-row { display: table; width: 100%; margin-bottom: 7px; }
        .arqueo-cell { display: table-cell; }
        .arqueo-cell-right { display: table-cell; text-align: right; }
        .arqueo-total {
            border-top: 2px solid #f59e0b;
            padding-top: 10px;
            margin-top: 8px;
            font-size: 16px;
            font-weight: bold;
        }
        .arqueo-table { width: 100%; border-collapse: collapse; }
        .arqueo-table td { padding: 5px 0; font-size: 12px; }
        .arqueo-table .at-label { font-weight: bold; color: #78350f; }
        .arqueo-table .at-value { text-align: right; font-weight: bold; }

        /* ── Tabla principal de ventas/gastos ── */
        .data-table { width: 100%; border-collapse: collapse; margin-top: 4px; font-size: 11px; }
        .data-table thead tr { background-color: #1e293b; color: #f8fafc; }
        .data-table thead th { padding: 10px 10px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; font-weight: bold; }
        .data-table tbody tr:nth-child(even) { background-color: #f8fafc; }
        .data-table tbody tr:nth-child(odd)  { background-color: #ffffff; }
        .data-table tbody td { padding: 9px 10px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }

        /* ── Fila de cancelado ── */
        .row-cancelled td { opacity: 0.5; }
        .row-cancelled .folio-cell { text-decoration: line-through; }

        /* ── Badge de tipo de servicio ── */
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }
        .badge-mesa     { background-color: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; }
        .badge-llevar   { background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .badge-domicilio{ background-color: #faf5ff; color: #7e22ce; border: 1px solid #e9d5ff; }
        .badge-cancelado{ background-color: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

        /* ── Pago inline en ventas ── */
        .pago-line { margin: 2px 0; font-weight: bold; }

        /* ── Total fila ── */
        .total-row td { background-color: #1e293b; color: #f8fafc; font-weight: bold; padding: 10px; }
        .total-row td.total-label { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; }
        .total-row td.total-value { text-align: right; font-size: 14px; }

        /* ── Pie de página ── */
        .page-footer {
            margin-top: 20px;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

{{-- ═══════════════════════════════════
     HOJA 1 · RESUMEN GENERAL
═══════════════════════════════════ --}}

<div class="page-header">
    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <td style="vertical-align:middle;">
                <p class="page-header-title">Cierre de Caja #{{ $caja->folio_virtual }}</p>
                <p class="page-header-sub">Pizzetos Management - Reporte de Turno</p>
            </td>
            <td style="text-align:right; vertical-align:middle;">
                <img src="{{ public_path('pizzetos.png') }}" style="max-height:48px; max-width:120px;">
            </td>
        </tr>
    </table>
</div>
<div class="accent-bar"></div>

<div class="page-body">

    {{-- ── Meta info ── --}}
    <table class="meta-table">
        <tr>
            <td class="meta-label">Apertura:</td>
            <td>{{ \Carbon\Carbon::parse($caja->fecha_apertura)->format('d/m/Y  h:i A') }}</td>
            <td class="meta-label" style="text-align:right; padding-right:8px;">Cierre:</td>
            <td style="text-align:right;">{{ $caja->fecha_cierre ? \Carbon\Carbon::parse($caja->fecha_cierre)->format('d/m/Y  h:i A') : 'EN CURSO' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Cajero:</td>
            <td colspan="3">{{ strtoupper($caja->responsable_apertura ?? 'ADMIN') }}</td>
        </tr>
    </table>

    {{-- ── Métricas clave ── --}}
    <p class="section-heading">Resumen del Turno</p>
    <table class="metrics-table">
        <tr>
            <td style="width:25%;">
                <div class="metric-card">
                    <p class="metric-label">Fondo Inicial</p>
                    <p class="metric-value">${{ number_format($stats['fondo'], 2) }}</p>
                </div>
            </td>
            <td style="width:25%;">
                <div class="metric-card">
                    <p class="metric-label">Total Ventas</p>
                    <p class="metric-value positive">${{ number_format($stats['venta_total'], 2) }}</p>
                </div>
            </td>
            <td style="width:25%;">
                <div class="metric-card">
                    <p class="metric-label">Gastos</p>
                    <p class="metric-value negative">-${{ number_format($stats['total_gastos'], 2) }}</p>
                </div>
            </td>
            <td style="width:25%;">
                <div class="metric-card">
                    <p class="metric-label">Pedidos</p>
                    <p class="metric-value amber">{{ $stats['num_ventas'] }}</p>
                </div>
            </td>
        </tr>
    </table>

    {{-- ── Desglose por método de pago ── --}}
    <p class="section-heading">Desglose por Método de Pago</p>
    <table class="pay-table">
        <tr>
            <td class="pay-label color-efectivo">Efectivo</td>
            <td class="pay-amount color-efectivo">${{ number_format($stats['efectivo'], 2) }}</td>
        </tr>
        <tr>
            <td class="pay-label color-tarjeta">Tarjeta</td>
            <td class="pay-amount color-tarjeta">${{ number_format($stats['tarjeta'], 2) }}</td>
        </tr>
        <tr>
            <td class="pay-label color-transferencia">Transferencia</td>
            <td class="pay-amount color-transferencia">${{ number_format($stats['transferencia'], 2) }}</td>
        </tr>
        <tr style="border-top: 2px solid #e2e8f0;">
            <td class="pay-label" style="color:#dc2626;">Gastos del Turno</td>
            <td class="pay-amount" style="color:#dc2626;">-${{ number_format($stats['total_gastos'], 2) }}</td>
        </tr>
    </table>

    {{-- ── Arqueo final ── --}}
    <div class="arqueo-box">
        <p class="arqueo-box-title">ARQUEO FINAL DE CAJA</p>
        <table class="arqueo-table">
            <tr>
                <td class="at-label">Efectivo en Ventas</td>
                <td class="at-value color-efectivo">${{ number_format($stats['efectivo'], 2) }}</td>
            </tr>
            <tr>
                <td class="at-label">Gastos del Turno</td>
                <td class="at-value color-red">-${{ number_format($stats['total_gastos'], 2) }}</td>
            </tr>
            <tr>
                <td colspan="2" style="padding: 4px 0;"><hr style="border:none; border-top:1px dashed #d97706; margin:0;"></td>
            </tr>
            <tr>
                <td class="at-label" style="font-size:14px; color:#92400e;">Efectivo Esperado en Caja</td>
                <td class="at-value" style="font-size:18px; color:#92400e;">${{ number_format($stats['efectivo_esperado'], 2) }}</td>
            </tr>
            @if($caja->monto_final !== null)
            <tr>
                <td class="at-label">Arqueo Real (Contado)</td>
                <td class="at-value">${{ number_format($caja->monto_final, 2) }}</td>
            </tr>
            <tr>
                @php $diff = $stats['diferencia']; @endphp
                <td class="at-label" style="color:{{ $diff >= 0 ? '#16a34a' : '#dc2626' }};">
                    Diferencia
                </td>
                <td class="at-value" style="font-size:14px; color:{{ $diff >= 0 ? '#16a34a' : '#dc2626' }};">
                    {{ $diff >= 0 ? '+' : '' }}${{ number_format($diff, 2) }}
                </td>
            </tr>
            @endif
        </table>
    </div>

    <div class="page-footer">
        Generado por Pizzetos ERP - {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} - Pagina 1 de 3
    </div>
</div>


{{-- ═══════════════════════════════════
     HOJA 2 · DETALLES DE GASTOS
═══════════════════════════════════ --}}
<div class="page-break"></div>

<div class="page-header">
    <p class="page-header-title">Detalles de Gastos - Caja #{{ $caja->folio_virtual }}</p>
    <p class="page-header-sub">Pizzetos Management - Turno: {{ \Carbon\Carbon::parse($caja->fecha_apertura)->format('d/m/Y') }}</p>
</div>
<div class="accent-bar"></div>

<div class="page-body">

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:55%;">Concepto</th>
                <th style="width:25%;">Responsable</th>
                <th style="width:20%; text-align:right;">Monto</th>
            </tr>
        </thead>
        <tbody>
            @forelse($gastos as $g)
            <tr>
                <td>{{ $g->descripcion }}</td>
                <td class="text-center" style="color:#64748b;">{{ $g->responsable }}</td>
                <td class="text-right bold color-red">-${{ number_format($g->precio, 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center" style="color:#94a3b8; padding:20px;">
                    No se registraron gastos en este turno.
                </td>
            </tr>
            @endforelse
        </tbody>
        @if($gastos->count() > 0)
        <tfoot>
            <tr class="total-row">
                <td colspan="2" class="total-label">Total Gastos del Turno</td>
                <td class="total-value">-${{ number_format($stats['total_gastos'], 2) }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="page-footer">
        Generado por Pizzetos ERP - {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} - Pagina 2 de 3
    </div>
</div>


{{-- ═══════════════════════════════════
     HOJA 3 · DETALLES DE VENTAS
═══════════════════════════════════ --}}
<div class="page-break"></div>

<div class="page-header">
    <p class="page-header-title">Detalles de Ventas - Caja #{{ $caja->folio_virtual }}</p>
    <p class="page-header-sub">Pizzetos Management - Turno: {{ \Carbon\Carbon::parse($caja->fecha_apertura)->format('d/m/Y') }}</p>
</div>
<div class="accent-bar"></div>

<div class="page-body">

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:12%;">Folio</th>
                <th style="width:20%;">Tipo</th>
                <th style="width:17%;">Hora</th>
                <th style="width:36%;">Método de Pago</th>
                <th style="width:15%; text-align:right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ventas as $v)
            @php
                $cancelado = isset($v->status) && $v->status == 3;

                /* Tipo de servicio */
                $tipo = $v->tipo_servicio ?? null;
                if ($tipo == 1) {
                    $tipoLabel = 'Mesa ' . ($v->mesa ?? '');
                    $tipoCss   = 'badge-mesa';
                } elseif ($tipo == 2) {
                    $tipoLabel = 'Para Llevar';
                    $tipoCss   = 'badge-llevar';
                } elseif ($tipo == 3) {
                    $tipoLabel = 'Domicilio';
                    $tipoCss   = 'badge-domicilio';
                } else {
                    $tipoLabel = 'N/A';
                    $tipoCss   = '';
                }

                /* Pago */
                $pagos_texto = $v->montos_detalle ?? ($v->metodos ?? '');

                /* Comentarios y descuentos */
                $comentario  = $v->comentarios ?? \Illuminate\Support\Facades\DB::table('Venta')->where('id_venta', $v->id_venta ?? 0)->value('comentarios') ?? '';
                $comentUp    = strtoupper($comentario);
                $esCortesia100 = str_contains($comentUp, 'CORTESÍA 100%') || str_contains($comentUp, 'CORTESIA 100%') || str_contains($comentUp, 'DESCUENTO 100%');
                $esCortesia40  = str_contains($comentUp, 'CORTESÍA 40%')  || str_contains($comentUp, 'CORTESIA 40%')  || str_contains($comentUp, 'DESCUENTO 40%');

                /* Nombre cliente para descuentos */
                $nClie = '';
                if (isset($v->tipo_servicio)) {
                    if ($v->tipo_servicio == 1 || $v->tipo_servicio == 3) {
                        $nClie = ' - ' . $v->nombreClie;
                    }
                }
            @endphp
            <tr class="{{ $cancelado ? 'row-cancelled' : '' }}">
                <td class="text-center bold folio-cell" style="color:{{ $cancelado ? '#94a3b8' : '#1e293b' }};">
                    #{{ $v->folio_virtual }}
                </td>
                <td>
                    @if($cancelado)
                        <span class="badge badge-cancelado">Cancelado</span>
                    @else
                        <span class="badge {{ $tipoCss }}">{{ $tipoLabel }}</span>
                    @endif
                </td>
                <td style="color:#64748b; font-size:11px;">
                    {{ \Carbon\Carbon::parse($v->fecha_hora)->format('h:i A') }}
                </td>
                <td>
                    @if($cancelado)
                        <span class="bold color-red" style="font-size:11px;">CANCELADO</span>
                    @elseif($esCortesia100)
                        <span class="badge badge-cancelado">DESCUENTO 100%{{ mb_strtoupper($nClie) }}</span>
                    @elseif($esCortesia40)
                        <span style="background:#fef3c7; color:#b45309; padding:3px 7px; border-radius:20px; font-size:10px; font-weight:bold; border:1px solid #fbbf24; display:inline-block;">DESCUENTO 40%{{ mb_strtoupper($nClie) }}</span>
                    @elseif(empty(trim($pagos_texto)))
                        <span style="color:#94a3b8; font-weight:bold; font-size:11px;">PENDIENTE</span>
                    @else
                        @php
                            $lineas = array_filter(array_map('trim', explode('<br>', $pagos_texto)));
                        @endphp
                        @foreach($lineas as $linea)
                            @php
                                $lu = mb_strtoupper($linea);
                                if (str_contains($lu, 'EFECTIVO'))      $lc = '#16a34a';
                                elseif (str_contains($lu, 'TARJETA'))   $lc = '#9333ea';
                                elseif (str_contains($lu, 'TRANSF'))    $lc = '#2563eb';
                                else                                     $lc = '#475569';
                            @endphp
                            <div class="pago-line" style="color:{{ $lc }}; font-size:11px;">{{ $linea }}</div>
                        @endforeach
                    @endif
                </td>
                <td class="text-right bold" style="font-size:13px; color:{{ $cancelado ? '#94a3b8' : '#1e293b' }};">
                    ${{ number_format($v->total, 2) }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center" style="color:#94a3b8; padding:20px;">
                    No hay ventas registradas.
                </td>
            </tr>
            @endforelse
        </tbody>
        @php $totalVentas = collect($ventas)->where('status', '!=', 3)->sum('total'); @endphp
        <tfoot>
            <tr class="total-row">
                <td colspan="4" class="total-label">Total del Turno (sin cancelados)</td>
                <td class="total-value">${{ number_format($totalVentas, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="page-footer">
        Generado por Pizzetos ERP - {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} - Pagina 3 de 3
    </div>
</div>

</body>
</html>
