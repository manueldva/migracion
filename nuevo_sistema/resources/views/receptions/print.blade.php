<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Orden de Recepción #{{ $reception->reception_number }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 14px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 12px;
            color: #666;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-section h3 {
            margin: 0 0 10px;
            font-size: 16px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }
        .row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }
        .col {
            flex: 1;
            min-width: 200px;
        }
        .label {
            font-weight: bold;
            display: block;
            font-size: 12px;
            color: #666;
        }
        .value {
            display: block;
            margin-bottom: 5px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        .signature-box {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .signature {
            width: 40%;
            border-top: 1px solid #333;
            text-align: center;
            padding-top: 5px;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h1>Orden de Servicio</h1>
        <p>Nro: {{ $reception->reception_number }} | Fecha: {{ $reception->created_at->format('d/m/Y H:i') }}</p>
    </div>

    <div class="info-section">
        <h3>Datos del Cliente</h3>
        <div class="row">
            <div class="col">
                <span class="label">Nombre:</span>
                <span class="value">{{ $reception->client->name }}</span>
            </div>
            <div class="col">
                <span class="label">Teléfono:</span>
                <span class="value">{{ $reception->client->phone }}</span>
            </div>
        </div>
        @if($reception->client->business_name)
        <div class="row">
            <div class="col">
                <span class="label">Razón Social:</span>
                <span class="value">{{ $reception->client->business_name }}</span>
            </div>
            <div class="col">
                <span class="label">CUIT/DNI:</span>
                <span class="value">{{ $reception->client->tax_id }}</span>
            </div>
        </div>
        @endif
    </div>

    <div class="info-section">
        <h3>Datos del Equipo</h3>
        <div class="row">
            <div class="col">
                <span class="label">Tipo:</span>
                <span class="value">{{ $reception->equipmentType->name }}</span>
            </div>
            <div class="col">
                <span class="label">Marca/Modelo:</span>
                <span class="value">{{ $reception->brand }} {{ $reception->model }}</span>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <span class="label">Nro Serie:</span>
                <span class="value">{{ $reception->serial_number ?? 'N/A' }}</span>
            </div>
            <div class="col">
                <span class="label">Accesorios:</span>
                <span class="value">{{ $reception->accessories ?? 'Ninguno' }}</span>
            </div>
        </div>
    </div>

    <div class="info-section">
        <h3>Detalle del Servicio</h3>
        <div class="row">
            <div class="col">
                <span class="label">Motivo de Ingreso:</span>
                <span class="value">{{ $reception->reason->name }}</span>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <span class="label">Falla Reportada / Descripción:</span>
                <span class="value">{{ $reception->description }}</span>
            </div>
        </div>
    </div>

    <div class="signature-box">
        <div class="signature">
            Firma del Cliente
        </div>
        <div class="signature">
            Recibido Por
        </div>
    </div>

    <div class="footer">
        <p>Este documento sirve como comprobante de recepción del equipo. Por favor consérvelo para el retiro.</p>
    </div>
</body>
</html>
