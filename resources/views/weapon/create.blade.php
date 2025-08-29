<x-layout>
    <form action="{{ route('weapon.store') }}" method="POST">
        @csrf
        <h2>Create a New Special Weapon</h2>

        <!-- Weapon Name -->
        <label for="name">Weapon Name:</label>
        <input 
            type="text" 
            id="name" 
            name="name" 
            value="{{ old('name') }}" 
            required
        >

        <!-- Weapon Description -->
        <label for="description">Weapon Description:</label>
        <textarea
            rows="5"
            id="description" 
            name="description" 
            required
        >{{ old('description') }}</textarea>

        <!-- Weapon Damage -->
        <label for="damage">Weapon Damage (1-100):</label>
        <input 
            type="number" 
            id="damage" 
            name="damage" 
            min="1" max="100"
            value="{{ old('damage') }}" 
            required
        >

        <button type="submit" class="btn mt-4">Create Weapon</button>

        <!-- Validation Errors -->
        @if ($errors->any())
            <ul class="px-4 py-2 bg-red-100">
                @foreach ($errors->all() as $error)
                    <li class="my-2 text-red-500">{{ $error }}</li>
                @endforeach
            </ul>
        @endif
    </form>
</x-layout>
