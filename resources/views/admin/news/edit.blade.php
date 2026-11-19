@extends('layout.admin')

@section('title', 'Bericht bewerken')

@section('content')
    <div class="max-w-3xl">
        <a href="{{ route('admin.news.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-900 mb-4">
            ← Terug naar Nieuws
        </a>
        <h1 class="text-3xl font-bold tracking-tight mb-8">Bericht bewerken</h1>

        <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data" class="admin-card">
            @csrf
            @method('PUT')
            <div class="p-6 sm:p-8">
                @include('admin.news._form')
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-200 bg-slate-50 px-6 sm:px-8 py-4 rounded-b-2xl">
                <a href="{{ route('admin.news.index') }}" class="btn-secondary">Annuleren</a>
                <button type="submit" class="btn-primary">Wijzigingen opslaan</button>
            </div>
        </form>
    </div>
@endsection
