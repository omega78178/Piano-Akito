{{-- Gedeeld formulier voor nieuws aanmaken/bewerken. Verwacht optioneel $news. --}}
@php $news ??= null; @endphp

<div class="space-y-6">
    <div>
        <label for="title" class="admin-label">Titel</label>
        <input type="text" name="title" id="title" required class="admin-input" placeholder="Bijv. Nieuwe cover online!"
               value="{{ old('title', $news?->title) }}">
        @error('title') <p class="admin-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="body" class="admin-label">Bericht</label>
        <textarea name="body" id="body" rows="8" required class="admin-input" placeholder="Schrijf je bericht...">{{ old('body', $news?->body) }}</textarea>
        @error('body') <p class="admin-error">{{ $message }}</p> @enderror
    </div>

    <div class="sm:w-1/2">
        <label for="publish_date" class="admin-label">Publicatiedatum</label>
        <input type="date" name="publish_date" id="publish_date" required class="admin-input"
               value="{{ old('publish_date', $news?->publish_date ? \Carbon\Carbon::parse($news->publish_date)->format('Y-m-d') : now()->format('Y-m-d')) }}">
        @error('publish_date') <p class="admin-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="image" class="admin-label">Afbeelding</label>
        @if ($news?->image)
            <div class="mb-3 flex items-center gap-4">
                <img src="{{ asset('storage/' . $news->image) }}" alt="Huidige afbeelding" class="h-20 w-32 rounded-lg object-cover ring-1 ring-slate-200">
                <p class="text-sm text-slate-500">Huidige afbeelding. Upload een nieuwe om deze te vervangen.</p>
            </div>
        @endif
        <input type="file" name="image" id="image" accept="image/*" class="admin-file">
        <p class="mt-1.5 text-xs text-slate-500">JPG, PNG of WebP, maximaal 2 MB.</p>
        @error('image') <p class="admin-error">{{ $message }}</p> @enderror
    </div>
</div>
