<x-layout>
    <h2>Exclusive Weapons!</h2>
    <ul>
        @foreach ($specialWeapons as $sp)
            <li>
                <x-card href="{{route('weapon.edit',$sp->id)}}" name="Edit Weapon" :highlight="$sp->damage>90">                    <div>
                        <h3>{{ $sp->name }}</h3>
                        <p>{{ $sp->damage }}</p>
                        <div class="mt-2">
                            <a href="{{ route('weapon.show', $sp->id) }}" class="btn mt-2">Show Weapon</a>
                        </div>
                    </div>
                </x-card>
            </li>
        @endforeach
    </ul>
    {{ $specialWeapons->links() }}
</x-layout>
