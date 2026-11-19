@extends('layout.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-10">
        <h1 class="text-3xl font-bold tracking-tight">Welkom terug 👋</h1>
        <p class="mt-1 text-slate-500">Hier zie je in één oogopslag wat er op je site staat.</p>
    </div>

    {{-- Statistieken --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-10">
        <div class="admin-card p-6 flex items-center gap-5">
            <div class="h-14 w-14 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z"/></svg>
            </div>
            <div class="flex-1">
                <p class="text-sm font-medium text-slate-500">Nieuwsberichten</p>
                <p class="text-3xl font-bold">{{ $newsCount }}</p>
            </div>
            <a href="{{ route('admin.news.create') }}" class="btn-secondary">+ Nieuw</a>
        </div>

        <div class="admin-card p-6 flex items-center gap-5">
            <div class="h-14 w-14 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 9l10.5-3m0 6.553v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 11-.99-3.467l2.31-.66a2.25 2.25 0 001.632-2.163zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 01-.99-3.467l2.31-.66A2.25 2.25 0 009 15.553z"/></svg>
            </div>
            <div class="flex-1">
                <p class="text-sm font-medium text-slate-500">Sheets</p>
                <p class="text-3xl font-bold">{{ $sheetCount }}</p>
            </div>
            <a href="{{ route('admin.sheets.create') }}" class="btn-secondary">+ Nieuw</a>
        </div>
    </div>

    {{-- Recent --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="admin-card overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200">
                <h2 class="font-semibold">Laatste nieuws</h2>
                <a href="{{ route('admin.news.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Alles bekijken →</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($latestNews as $item)
                    <li>
                        <a href="{{ route('admin.news.edit', $item) }}" class="flex items-center gap-4 px-6 py-3 hover:bg-slate-50 transition">
                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="" class="h-10 w-10 rounded-lg object-cover">
                            @else
                                <div class="h-10 w-10 rounded-lg bg-slate-100"></div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium">{{ $item->title }}</p>
                                <p class="text-xs text-slate-500">{{ $item->publish_date ? \Carbon\Carbon::parse($item->publish_date)->translatedFormat('j F Y') : 'Geen datum' }}</p>
                            </div>
                        </a>
                    </li>
                @empty
                    <li class="px-6 py-8 text-center text-sm text-slate-500">Nog geen nieuwsberichten.</li>
                @endforelse
            </ul>
        </div>

        <div class="admin-card overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200">
                <h2 class="font-semibold">Laatste sheets</h2>
                <a href="{{ route('admin.sheets.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Alles bekijken →</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($latestSheets as $sheet)
                    <li>
                        <a href="{{ route('admin.sheets.edit', $sheet) }}" class="flex items-center gap-4 px-6 py-3 hover:bg-slate-50 transition">
                            <div class="h-10 w-10 rounded-lg bg-red-50 text-red-600 flex items-center justify-center text-[10px] font-bold">PDF</div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium">{{ $sheet->title }}</p>
                                <p class="text-xs text-slate-500">{{ $sheet->difficulty ?: 'Geen niveau' }}</p>
                            </div>
                        </a>
                    </li>
                @empty
                    <li class="px-6 py-8 text-center text-sm text-slate-500">Nog geen sheets.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
