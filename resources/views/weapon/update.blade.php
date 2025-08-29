<x-layout>
    <form action="{{ route('weapon.update', $weapon->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <h2>Edit Special Weapon</h2>

        <!-- Weapon Name -->
        <label for="name">Weapon Name:</label>
        <input 
            type="text" 
            id="name" 
            name="name" 
            value="{{ old('name', $weapon->name) }}" 
            required
        >

        <!-- Weapon Description -->
        <label for="description">Description:</label>
        <textarea
            rows="4"
            id="description" 
            name="description" 
            required
        >{{ old('description', $weapon->description) }}</textarea>

        <!-- Weapon Damage -->
        <label for="damage">Damage (1-100):</label>
        <input 
            type="number" 
            id="damage" 
            name="damage" 
            value="{{ old('damage', $weapon->damage) }}"
            min="1" max="100"
            required
        >

        <button type="submit" class="btn mt-4">Update Weapon</button>

        <!-- Validation errors -->
        @if ($errors->any())
            <ul class="px-4 py-2 bg-red-100">
                @foreach ($errors->all() as $error)
                    <li class="my-2 text-red-500">{{ $error }}</li>
                @endforeach
            </ul>
        @endif
    </form>
</x-layout>
