<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Órdenes</title>
</head>
<body>
<h1>Órdenes</h1>

@if (session('success'))
    <div style="color:green;">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div style="color:red;">{{ session('error') }}</div>
@endif

<table border="1" cellpadding="5">
    <thead>
    <tr>
        <th>ID</th>
        <th>Evento</th>
        <th>Comprador</th>
        <th>Email</th>
        <th>Cantidad</th>
        <th>Total USD</th>
        <th>Estado</th>
        <th>Acción</th>
    </tr>
    </thead>
    <tbody>
    @forelse($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->event->name }}</td>
            <td>{{ $order->buyer_name }}</td>
            <td>{{ $order->buyer_email }}</td>
            <td>{{ $order->quantity }}</td>
            <td>{{ $order->total_usd }}</td>
            <td>{{ $order->status }}</td>
            <td>
                @if ($order->status === 'pending')
                    <form method="POST" action="{{ route('orders.approve', $order) }}">
                        @csrf
                        <button type="submit">Aprobar y generar tickets</button>
                    </form>
                @else
                    -
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8">No hay órdenes.</td>
        </tr>
    @endforelse
    </tbody>
</table>
</body>
</html>
