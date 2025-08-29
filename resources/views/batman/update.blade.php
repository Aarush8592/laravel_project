<x-layout>
    <form action="{{ route('batman.update', $batman->id) }}" method="POST">
        @csrf
        @method('PATCH')
        <h2>Edit Batman</h2>

        <!-- Batman Name -->
        <label for="name">Batman Name:</label>
        <input 
            type="text" 
            id="name" 
            name="name" 
            value="{{ old('name', $batman->name) }}" 
            required
        >

        <!-- Batman Skill -->
        <label for="skill">Batman Skill (0-100):</label>
        <input 
            type="number" 
            id="skill" 
            name="skill" 
            value="{{ old('skill', $batman->skill) }}"
            min="0" max="100"
            required
        >

        <!-- Bio -->
        <label for="bio">Biography:</label>
        <textarea
            rows="5"
            id="bio" 
            name="bio" 
            required
        >{{ old('bio', $batman->bio) }}</textarea>

        <!-- Special Weapon -->
        <label for="special_weapon_id">Special Weapon:</label>
        <select id="special_weapon_id" name="special_weapon_id" required>
            @foreach ($SpecialWeapons as $sp)
                <option value="{{ $sp->id }}" 
                    {{ $batman->special_weapon_id == $sp->id ? 'selected' : '' }}>
                    {{ $sp->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn mt-4">Update Batman</button>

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
