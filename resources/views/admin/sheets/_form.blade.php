{{-- Gedeeld formulier voor sheets aanmaken/bewerken. Verwacht optioneel $sheet. --}}
@php
    $sheet ??= null;
    $current = old('difficulty', $sheet?->difficulty);
@endphp

<div class="space-y-6">
    <div>
        <label for="title" class="admin-label">Titel</label>
        <input type="text" name="title" id="title" required class="admin-input" placeholder="Bijv. River Flows in You"
               value="{{ old('title', $sheet?->title) }}">
        @error('title') <p class="admin-error">{{ $message }}</p> @enderror
    </div>

    <div class="sm:w-1/2">
        <label for="difficulty" class="admin-label">Moeilijkheidsgraad</label>
        <select name="difficulty" id="difficulty" required class="admin-input">
            <option value="">Selecteer...</option>
            @foreach (['Beginner', 'Intermediate', 'Advanced'] as $level)
                <option value="{{ $level }}" @selected($current === $level)>{{ $level }}</option>
            @endforeach
        </select>
        @error('difficulty') <p class="admin-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="pdf" class="admin-label">PDF-bestand</label>
        @if ($sheet?->pdf)
            <p class="mb-3 text-sm text-slate-500">
                Huidig bestand:
                <a href="{{ asset('storage/' . $sheet->pdf) }}" target="_blank" class="font-medium text-indigo-600 hover:text-indigo-500">bekijk PDF</a>.
                Upload een nieuw bestand om het te vervangen.
            </p>
        @endif
        <input type="file" name="pdf" id="pdf" accept=".pdf" class="admin-file" @required(! $sheet)>
        <p class="mt-1.5 text-xs text-slate-500">Alleen PDF, maximaal 6 MB.</p>
        @error('pdf') <p class="admin-error">{{ $message }}</p> @enderror
    </div>
</div>
