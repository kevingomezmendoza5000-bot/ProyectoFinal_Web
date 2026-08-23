<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000000;
        }

        h1 {
            text-align: center;
            font-size: 22px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #000;
            padding: 7px;
        }

        th {
            background-color: #eeeeee;
        }

        .resumen {
            margin-top: 20px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<h1>Reporte de Ventas por Cliente</h1>

<p>
    <strong>Cliente:</strong> {{ $user->name }}
</p>

<p>
    <strong>Correo:</strong> {{ $user->email }}
</p>

<div class="resumen">

    <p>
        <strong>Cantidad de pedidos:</strong>
        {{ $cantidadPedidos }}
    </p>

    <p>
        <strong>Total de compras:</strong>
        CRC {{ number_format($totalVentas, 2) }}
    </p>

    <p>
        <strong>Total de impuestos:</strong>
        CRC {{ number_format($totalImpuestos, 2) }}
    </p>

    <p>
        <strong>Total de envíos:</strong>
        CRC {{ number_format($totalEnvios, 2) }}
    </p>

</div>

@if($orders->isEmpty())

    <p>Este cliente todavía no tiene compras registradas.</p>

@else

    <table>

        <thead>
            <tr>
                <th>Pedido</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Método de pago</th>
                <th>Seguimiento</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>

        @foreach($orders as $order)

            <tr>

                <td>
                    {{ $order->id }}
                </td>

                <td>
                    {{ $order->created_at->format('d/m/Y') }}
                </td>

                <td>
                    {{ $order->status }}
                </td>

                <td>
                    {{ $order->payment_method }}
                </td>

                <td>
                    {{ $order->tracking_number ?? 'No disponible' }}
                </td>

                <td>
                    CRC {{ number_format($order->total, 2) }}
                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

@endif

</body>
</html>