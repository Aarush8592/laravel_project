<x-layout>
    <form action="{{route('batman.store')}}" method="POST">
        @csrf
  <h2>Create a New Batman</h2>

  <!-- ninja Name -->
  <label for="name">Batman Name:</label>
  <input 
    type="text" 
    id="name" 
    name="name" 
    value="{{ old('name') }}" 
    required
  >

  <!-- ninja Strength -->
  <label for="skill">Batman Skill (0-100):</label>
  <input 
    type="number" 
    id="skill" 
    name="skill" 
    value="{{ old('skill')}}"
    required
  >

  <!-- ninja Bio -->
  <label for="bio">Biography:</label>
  <textarea
    rows="5"
    id="bio" 
    name="bio" 
    required
  >{{old('bio')}}</textarea>

  <!-- select a dojo -->
  <label for="special_weapon_id">Dojo:</label>
  <select id="special_weapon_id" name="special_weapon_id" required>
    <option value="" disabled selected>Select a Special Weapon</option>
    @foreach ($SpecialWeapons as $sp)
        <option value="{{$sp->id}}" {{$sp->id ==old('speacial_weapon_id') ? 'selected':''}}>
            {{$sp->name}}
        </option>
    @endforeach
  </select>

  <button type="submit" class="btn mt-4">Create Ninja</button>

  <!-- validation errors -->
  @if ($errors->any())
      <ul class="px-4 py-2 bg-red-100">
        @foreach ($errors->all() as $error)
            <li class="my-2 text-red-500">{{$error}}</li>
        @endforeach
      </ul>
  @endif
</form>
</x-layout>