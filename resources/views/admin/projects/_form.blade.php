@csrf

<div class="field">
    <label for="title">Title</label>
    <input type="text" id="title" name="title"
           value="{{ old('title', $project->title) }}" required
           @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
    @error('title')<p class="field-error" id="title-error">{{ $message }}</p>@enderror
</div>

<div class="field">
    <label for="category">Category <span class="optional">(optional)</span></label>
    <input type="text" id="category" name="category"
           value="{{ old('category', $project->category) }}"
           placeholder="bedroom, living, workspace, repair">
</div>

<div class="field">
    <label for="location">Location <span class="optional">(optional)</span></label>
    <input type="text" id="location" name="location"
           value="{{ old('location', $project->location) }}"
           placeholder="Karen, Nairobi">
</div>

<div class="field">
    <label for="summary">Short summary <span class="optional">(optional)</span></label>
    <input type="text" id="summary" name="summary"
           value="{{ old('summary', $project->summary) }}" maxlength="300">
    <p class="hint">One sentence. Used in search results.</p>
</div>

<div class="field">
    <label for="description">Full description <span class="optional">(optional)</span></label>
    <textarea id="description" name="description" rows="8">{{ old('description', $project->description) }}</textarea>
</div>

<div class="field">
    <label for="image_alt">Image description (alt text)</label>
    <input type="text" id="image_alt" name="image_alt"
           value="{{ old('image_alt', $project->image_alt) }}" required
           @error('image_alt') aria-invalid="true" aria-describedby="alt-error" @enderror>
    <p class="hint">
        Describe what the photograph shows, for people who cannot see it.
        Example: "Fitted wardrobe with sliding doors in a Nairobi bedroom."
    </p>
    @error('image_alt')<p class="field-error" id="alt-error">{{ $message }}</p>@enderror
</div>

<div class="field">
    <label for="image">
        Photograph
        @if ($project->exists)
            <span class="optional">(leave empty to keep the current image)</span>
        @else
            <span class="optional">(JPEG, PNG or WebP, under 5 MB)</span>
        @endif
    </label>

    @if ($project->exists && $project->image_path)
        <img class="current-image"
             src="{{ Storage::disk('public')->url($project->image_path) }}"
             alt="{{ $project->image_alt }}"
             width="240" height="180"
             loading="lazy" decoding="async">
    @endif

    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
           @error('image') aria-invalid="true" aria-describedby="image-error" @enderror>
    @error('image')<p class="field-error" id="image-error">{{ $message }}</p>@enderror
</div>

<div class="field">
    <label for="sort_order">Sort order <span class="optional">(optional, lower appears first)</span></label>
    <input type="number" id="sort_order" name="sort_order" min="0" max="999"
           value="{{ old('sort_order', $project->sort_order ?? 0) }}">
</div>

<button type="submit">{{ $project->exists ? 'Save changes' : 'Add project' }}</button>