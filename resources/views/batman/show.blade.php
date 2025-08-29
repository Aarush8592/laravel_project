<x-layout>
    <h2>Batman name- {{$batman->name}}</h2>
    <div class="bg-gray-200 p-4 rounded">
    <p><strong>Skill level:</strong> {{ $batman->skill }}</p>
    <p><strong>About me:</strong></p>
    <p>{{ $batman->bio }}</p>
  </div>
  <div class="border-2 border-dashed bg-white px-4 pb-4 my-4 rounded">
    <h3>Special Weapon Information</h3>
    <p><strong>Special Weapon name:</strong> {{ $batman->SpecialWeapon->name }}</p>
    <p><strong>Damage:</strong> {{ $batman->SpecialWeapon->damage }}</p>
    <p><strong>About the weapon:</strong></p>
    <p>{{ $batman->SpecialWeapon->description }}</p>
  </div>
  <form action="{{route('batman.delete',$batman->id)}}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn my-4">Delete Batman</button>
  </form>
</x-layout>
