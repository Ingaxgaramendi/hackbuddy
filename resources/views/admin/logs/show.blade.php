@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto">

    <h1 class="text-3xl font-bold mb-6 flex items-center gap-3">
        <i data-lucide="file-text" class="w-8 h-8 text-emerald-400"></i>
        Log #{{ $log->id }}
    </h1>

    <div class="bg-white/5 border border-white/10 p-6 rounded-xl space-y-6">

        <p><strong class="text-emerald-400">Máquina:</strong> {{ $log->machine->codigo }}</p>
        <p><strong class="text-emerald-400">Método:</strong> {{ $log->metodo }}</p>
        <p><strong class="text-emerald-400">Endpoint:</strong> {{ $log->endpoint }}</p>
        <p><strong class="text-emerald-400">IP Origen:</strong> {{ $log->ip_origen }}</p>
        <p><strong class="text-emerald-400">Status:</strong> {{ $log->status_code }}</p>
        <p><strong class="text-emerald-400">Fecha:</strong> {{ $log->timestamp_log }}</p>

        <div class="bg-black/30 p-4 rounded border border-white/10">
            <strong class="text-emerald-400">Payload:</strong>
            <pre class="text-white text-sm whitespace-pre-wrap">{{ $log->payload }}</pre>
        </div>
    </div>

</div>

@endsection
