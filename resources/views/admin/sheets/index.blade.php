@extends('layout.admin')

@section('title', 'Sheets')

@section('content')
    @php
        $badge = [
            'Beginner'     => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'Intermediate' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'Advanced'     => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        ];
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Sheets</h1>
            <p class="mt-1 text-slate-500">{{ $sheets->count() }} {{ $sheets->count() === 1 ? 'sheet' : 'sheets' }}</p>
        </div>
        <a href="{{ route('admin.sheets.create') }}" class="btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Nieuwe sheet
        </a>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-6 py-3 font-semibold">Titel</th>
                    <th class="px-6 py-3 font-semibold">Niveau</th>
                    <th class="px-6 py-3 font-semibold">PDF</th>
                    <th class="px-6 py-3"><span class="sr-only">Acties</span></th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse ($sheets as $sheet)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="h-10 w-10 shrink-0 rounded-lg bg-red-50 text-red-600 flex items-center justify-center text-[10px] font-bold ring-1 ring-red-100">PDF</div>
                                <span class="font-medium text-slate-900">{{ $sheet->title }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if ($sheet->difficulty)
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $badge[$sheet->difficulty] ?? 'bg-slate-50 text-slate-700 ring-slate-600/20' }}">
                                    {{ $sheet->difficulty }}
                                </span>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if ($sheet->pdf)
                                <a href="{{ asset('storage/' . $sheet->pdf) }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 font-medium text-indigo-600 hover:text-indigo-500">
                                    Openen
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                </a>
                            @else
                                <span class="text-slate-400">Geen PDF</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-1">
                                <a href="{{ route('admin.sheets.edit', $sheet) }}" class="btn-icon" title="Bewerken">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                                </a>
                                <form action="{{ route('admin.sheets.destroy', $sheet) }}" method="POST"
                                      onsubmit="return confirm('Weet je zeker dat je deze sheet wilt verwijderen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon-danger" title="Verwijderen">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-16 text-center">
                            <p class="font-medium text-slate-900">Nog geen sheets</p>
                            <p class="mt-1 text-sm text-slate-500">Upload je eerste sheet-muziek om te beginnen.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
