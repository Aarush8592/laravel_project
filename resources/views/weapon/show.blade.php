<x-layout>
  <div class="border-2 border-dashed bg-white px-4 pb-4 my-4 rounded">
    <h3>Weapon  Information</h3>
    <p><strong>Special Weapon name:</strong> {{ $weapon->name }}</p>
    <p><strong>Damage:</strong> {{ $weapon->damage }}</p>
    <p><strong>About the weapon:</strong></p>
    <p>{{ $weapon->description }}</p>
  </div>
  <form action="{{route('weapon.delete',$weapon->id)}}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn my-4">Delete Weapon</button>
  </form>
</x-layout>
