@extends('layouts.app')

@section('title', 'Eventos')

@section('content')
    <div class="w-full max-w-sm">
        <h2 class="text-2xl font-bold text-green-900 mb-4 text-center">
            Eventos disponibles
        </h2>

        <div class="space-y-3">
            @forelse($events as $event)
                <a
                    href="{{ route('events.show', $event) }}"
                    class="block bg-white/90 rounded-2xl shadow-lg p-4 hover:shadow-xl transition"
                >
                    <h3 class="text-base font-semibold text-slate-900">{{ $event->name }}</h3>
                    <p class="text-xs text-slate-600 mt-1 line-clamp-2">{{ $event->description }}</p>
                    <p class="mt-2 text-xs">
                        Precio:
                        <span class="font-bold text-emerald-600">{{ $event->price_usd }} USD</span>
                    </p>
                    <span class="mt-3 inline-block text-[11px] px-3 py-1 rounded-full bg-emerald-100 text-emerald-700">
                        Ver y comprar
                    </span>
                </a>
            @empty
                <p class="text-center text-slate-700 text-sm">No hay eventos activos.</p>
            @endforelse
        </div>
    </div>
@endsection
