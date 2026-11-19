@extends('layout.admin')

@section('title', 'Sheet bewerken')

@section('content')
    <div class="max-w-3xl">
        <a href="{{ route('admin.sheets.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-900 mb-4">
            ← Terug naar Sheets
        </a>
        <h1 class="text-3xl font-bold tracking-tight mb-8">Sheet bewerken</h1>

        <form action="{{ route('admin.sheets.update', $sheet) }}" method="POST" enctype="multipart/form-data" class="admin-card">
            @csrf
            @method('PUT')
            <div class="p-6 sm:p-8">
                @include('admin.sheets._form')
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-200 bg-slate-50 px-6 sm:px-8 py-4 rounded-b-2xl">
                <a href="{{ route('admin.sheets.index') }}" class="btn-secondary">Annuleren</a>
                <button type="submit" class="btn-primary">Wijzigingen opslaan</button>
            </div>
        </form>
    </div>
@endsection
