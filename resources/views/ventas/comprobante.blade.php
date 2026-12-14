<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Comprobante de venta {{ $sale->ID_Venta }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11pt; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 6px; border-bottom: 1px solid #ddd; text-align: right; }
        th:first-child, td:first-child { text-align: left; }
    </style>
</head>
<body>
    <h1>Tienda La Moderna</h1>
    <h2>Comprobante de venta #{{ $sale->ID_Venta }}</h2>
    <p>Fecha de venta {{ $sale->Fecha_y_Hora_Venta }}</p>
    @if ($sale->Fecha_Anulacion)
        <p><strong>Venta anulada el {{ $sale->Fecha_Anulacion }}</strong></p>
    @endif
    <table>
        <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio unitario</th><th>Subtotal</th></tr></thead>
        <tbody>
            @foreach ($sale->details as $detail)
                <tr>
                    <td>{{ $detail->product->Nombre_Producto ?? ('Producto #'.$detail->ID_Producto) }}</td>
                    <td>{{ $detail->Cantidad }}</td>
                    <td>${{ number_format($detail->Precio_Unitario, 2) }}</td>
                    <td>${{ number_format($detail->Subtotal ?? $detail->Cantidad * $detail->Precio_Unitario, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p><strong>Total ${{ number_format($sale->Total, 2) }}</strong></p>
    <p>Pago ${{ number_format($sale->Pago, 2) }} · Cambio ${{ number_format($sale->Cambio, 2) }}</p>
</body>
</html>
