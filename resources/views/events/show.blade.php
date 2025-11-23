@extends('layouts.app')

@section('title', $event->name)

@section('content')
    <div class="min-h-[70vh] flex flex-col items-center justify-center w-full">
        <div class="w-full max-w-sm mx-auto rounded-3xl overflow-hidden shadow-2xl bg-white">
            @if($event->image_path)
                <img
                    src="{{ asset($event->image_path) }}"
                    alt="{{ $event->name }}"
                    class="w-full object-cover"
                >
            @endif

            <div class="px-4 pb-5 pt-4 bg-white">
                <h2 class="text-center text-lg font-semibold mb-1">
                    {{ $event->name }}
                </h2>
                <p class="text-center text-sm text-slate-600 mb-2">
                    {{ $event->description }}
                </p>
                <p class="text-center text-sm mb-4">
                    <span class="text-slate-500">Precio por ticket:</span>
                    <span class="font-bold text-emerald-600">{{ $event->price_usd }} USD</span>
                </p>

                <div class="space-y-2">
                    {{-- COMO EN REACT: ir al checkout --}}
                    <a
                        href="{{ route('orders.create', $event) }}"
                        class="block w-full text-center rounded-full bg-blue-600 text-white py-2 text-sm font-semibold hover:bg-blue-700 transition"
                    >
                        COMPRAR TICKET
                    </a>

                    <button
                        type="button"
                        class="block w-full text-center rounded-full bg-slate-300 text-slate-800 py-2 text-sm font-semibold cursor-default"
                    >
                        PREMIOS
                    </button>
                </div>

                <div class="mt-4 flex justify-center gap-3">
                    <span class="w-9 h-9 rounded-full bg-pink-500 text-white flex items-center justify-center text-xs font-semibold">
                        IG
                    </span>
                    <span class="w-9 h-9 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs font-semibold">
                        WA
                    </span>
                    <span class="w-9 h-9 rounded-full bg-black text-white flex items-center justify-center text-xs font-semibold">
                        TT
                    </span>
                </div>
            </div>
        </div>
    </div>
@endsection
