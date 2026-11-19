@extends('layout.admin')

@section('title', 'Nieuws')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold tracking-tight">Nieuws</h1>
            <p class="mt-1 text-slate-500">{{ $news->count() }} {{ $news->count() === 1 ? 'bericht' : 'berichten' }}</p>
        </div>
        <a href="{{ route('admin.news.create') }}" class="btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Nieuw bericht
        </a>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-6 py-3 font-semibold">Bericht</th>
                    <th class="px-6 py-3 font-semibold">Publicatiedatum</th>
                    <th class="px-6 py-3"><span class="sr-only">Acties</span></th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse ($news as $item)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                @if ($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="" class="h-12 w-12 rounded-lg object-cover ring-1 ring-slate-200">
                                @else
                                    <div class="h-12 w-12 rounded-lg bg-slate-100 ring-1 ring-slate-200"></div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-medium text-slate-900">{{ $item->title }}</p>
                                    <p class="text-slate-500 truncate max-w-md">{{ \Illuminate\Support\Str::limit(strip_tags($item->body), 80) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-slate-600">
                            {{ $item->publish_date ? \Carbon\Carbon::parse($item->publish_date)->translatedFormat('j F Y') : '—' }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-end gap-1">
                                <a href="{{ route('admin.news.edit', $item) }}" class="btn-icon" title="Bewerken">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/></svg>
                                </a>
                                <form action="{{ route('admin.news.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Weet je zeker dat je dit bericht wilt verwijderen?')">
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
                        <td colspan="3" class="px-6 py-16 text-center">
                            <p class="font-medium text-slate-900">Nog geen nieuwsberichten</p>
                            <p class="mt-1 text-sm text-slate-500">Maak je eerste bericht aan om te beginnen.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
