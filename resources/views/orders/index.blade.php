@extends('layout')
@section('content')
    <form class="filter" action="{{ route('orders.index') }}">
        <input type="hidden" name="user_id" value="{{ auth()->id() }}">
        <select name="status" aria-label="Estado">
            <option value="">Todos los estados</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
        <input type="date" name="from" aria-label="Desde">
        <input type="date" name="to" aria-label="Hasta">
        <button>Filtrar</button>
    </form>

    <p>Pedidos: {{ $orders->total() }}</p>

    <table>
        <tr><th>Pedido</th><th>Fecha</th><th>Estado</th><th>Total</th></tr>
        @forelse ($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td><x-date :value="$order->created_at" /></td>
                <td><x-status :status="$order->status" /></td>
                <td><x-price :cents="$order->total" /></td>
            </tr>
        @empty
            <tr><td colspan="4">No hay ningún pedido.</td></tr>
        @endforelse
    </table>

    {{ $orders->links('pagination') }}
@endsection
