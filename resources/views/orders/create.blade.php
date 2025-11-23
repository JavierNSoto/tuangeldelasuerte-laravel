@extends('layouts.app')

@section('title', 'Comprar Boleto')

@section('content')
    <div class="min-h-[70vh] flex flex-col items-center justify-center w-full">
        @php
            // Tasa de ejemplo solo para mostrar el total (ajústala luego)
            $vesRate = 240.32;
            $qtyOld  = (int) old('quantity', 1);
            $totalVes = $event->price_usd * $vesRate * max($qtyOld, 1);
        @endphp

        <div class="w-full max-w-[520px] mx-auto bg-white rounded-3xl shadow-xl border border-yellow-300 p-8">

            <h2 class="text-2xl font-bold text-center mb-5 text-yellow-500">
                Comprar Boleto
            </h2>

            <p class="text-center text-sm text-slate-600 mb-7">
                Evento:
                <span class="font-semibold text-slate-800">{{ $event->name }}</span>
            </p>

            @if ($errors->any())
                <div class="mb-4 text-sm text-red-500">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-4 text-sm text-emerald-600">
                    {{ session('success') }}
                </div>
            @endif

            {{-- FORM CON ESPACIO ENTRE BLOQUES: flex + gap --}}
            <form method="POST" action="{{ route('orders.store') }}" class="flex flex-col gap-5">
                @csrf
                <input type="hidden" name="event_id" value="{{ $event->id }}">

                {{-- Cantidad de tickets --}}
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-800">
                        Cantidad de tickets
                    </label>
                    <input
                        type="number"
                        min="1"
                        name="quantity"
                        value="{{ old('quantity', 1) }}"
                        class="w-full rounded-lg border border-yellow-300 px-3 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    >
                    <p class="text-xs text-red-500">
                        La compra mínima debe ser de 1 ticket
                    </p>
                </div>

                {{-- Total en VES (ejemplo) --}}
                <div class="text-sm font-semibold text-slate-800">
                    Total:
                    <span class="font-bold">
                        {{ number_format($totalVes, 2, ',', '.') }} VES
                    </span>
                </div>

                {{-- Método de pago --}}
                <div class="space-y-2">
                    <p class="text-sm font-semibold text-slate-800">
                        Selecciona un Método de Pago
                    </p>
                    <div class="flex gap-4">
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="payment_method" value="pago_movil" class="hidden" checked>
                            <div class="w-full border border-yellow-300 rounded-2xl px-4 py-3 flex flex-col items-center gap-2 hover:bg-yellow-50 transition">
                                <div class="w-12 h-12 rounded-full bg-red-500 flex items-center justify-center text-white text-xs font-bold">
                                    PM
                                </div>
                                <span class="text-sm font-semibold text-slate-800">Pago Móvil</span>
                            </div>
                        </label>

                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="payment_method" value="binance" class="hidden">
                            <div class="w-full border border-yellow-300 rounded-2xl px-4 py-3 flex flex-col items-center gap-2 hover:bg-yellow-50 transition">
                                <div class="w-12 h-12 rounded-full bg-yellow-400 flex items-center justify-center text-black text-xs font-bold">
                                    ₿
                                </div>
                                <span class="text-sm font-semibold text-slate-800">Binance</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Cédula / documento --}}
                <div class="space-y-2">
                    <div class="flex gap-3">
                        <select
                            name="doc_prefix"
                            class="w-24 rounded-lg border border-yellow-300 px-2 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400"
                        >
                            <option value="V-">V-</option>
                            <option value="E-">E-</option>
                            <option value="J-">J-</option>
                            <option value="P-">P-</option>
                        </select>

                        <input
                            type="text"
                            name="doc_number"
                            class="flex-1 rounded-lg border border-yellow-300 px-3 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400"
                            placeholder="Cédula (V-12345678) (solo números)"
                        >
                    </div>
                </div>

                {{-- Nombre --}}
                <div class="space-y-2">
                    <input
                        type="text"
                        name="buyer_name"
                        value="{{ old('buyer_name') }}"
                        class="w-full rounded-lg border border-yellow-300 px-3 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400"
                        placeholder="Nombre completo"
                    >
                </div>

                {{-- Correo --}}
                <div class="space-y-2">
                    <input
                        type="email"
                        name="buyer_email"
                        value="{{ old('buyer_email') }}"
                        class="w-full rounded-lg border border-yellow-300 px-3 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400"
                        placeholder="Correo electrónico"
                    >
                </div>

                {{-- Teléfono --}}
                <div class="space-y-2">
                    <input
                        type="text"
                        name="phone"
                        class="w-full rounded-lg border border-yellow-300 px-3 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400"
                        placeholder="Teléfono (Ej: 58 4121234567)"
                    >
                </div>

                {{-- País --}}
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-slate-800">
                        País
                    </label>
                    <select
                        name="country"
                        class="w-full rounded-lg border border-yellow-300 px-3 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400"
                    >
                        <option value="">Seleccione un país</option>
                        <option value="VE">Venezuela</option>
                        <option value="CL">Chile</option>
                        <option value="US">Estados Unidos</option>
                        <option value="OTRO">Otro</option>
                    </select>
                </div>

                {{-- Referencia de pago --}}
                <div class="space-y-2">
                    <p class="text-sm font-semibold text-slate-800">
                        Solo colocar los 4 últimos dígitos del comprobante
                    </p>
                    <input
                        type="text"
                        name="payment_ref"
                        class="w-full rounded-lg border border-yellow-300 px-3 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-yellow-400"
                        placeholder="Referencia del Pago (4 últimos dígitos)"
                    >
                </div>

                {{-- Botón --}}
                <div class="pt-2">
                    <button
                        type="submit"
                        class="w-full rounded-full bg-yellow-400 text-slate-900 font-semibold py-3 text-sm hover:bg-yellow-300 transition"
                    >
                        Comprar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
