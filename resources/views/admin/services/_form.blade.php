@csrf

<label for="category_id">Category</label>
<select id="category_id" name="category_id">
    <option value="">Choose...</option>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}" @selected(old('category_id', $service->category_id ?? null) == $category->id)>
            {{ $category->name }}
        </option>
    @endforeach
</select>
@error('category_id') <p class="error">{{ $message }}</p> @enderror

<label for="name">Service name</label>
<input type="text" id="name" name="name" value="{{ old('name', $service->name ?? '') }}">
@error('name') <p class="error">{{ $message }}</p> @enderror

<label for="description">Description</label>
<textarea id="description" name="description" rows="3">{{ old('description', $service->description ?? '') }}</textarea>
@error('description') <p class="error">{{ $message }}</p> @enderror

<label for="min_price">Minimum price (&#8369;)</label>
<input type="text" id="min_price" name="min_price" value="{{ old('min_price', $service->min_price ?? '') }}">
@error('min_price') <p class="error">{{ $message }}</p> @enderror

<label for="max_price">Maximum price (&#8369;)</label>
<input type="text" id="max_price" name="max_price" value="{{ old('max_price', $service->max_price ?? '') }}">
@error('max_price') <p class="error">{{ $message }}</p> @enderror

<label class="check">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active ?? true))>
    Show this service to customers
</label>
