<x-layout>
    <h2>Batmans on duty!</h2>
    <ul>
        @foreach ($batman as $bat)
            <li>
                <x-card href="{{route('batman.show',$bat->id)}}" :highlight="$bat['skill']>90">
                    <div><h3>{{$bat->name}}</h3>
                                        <p>{{$bat->SpecialWeapon->name}}</p>
                                        <div class="mt-2">
                                        <a href="{{ route('batman.edit', $bat->id) }}" class="btn mt-2">Edit</a>
                                        </div>
</div>
                </x-card>
            </li>
        @endforeach
    </ul>
    {{$batman->links()}}
</x-layout>
