<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Batman's World</title>
    @vite('resources/css/app.css')
</head>
<body >
    @if (session('success'))
        <div id="flash" class="p-4 text-center bg-green-50 text-green-500 font-bold">
            {{session('success')}}
        </div>
    @endif
    <header>
        <nav>
            <h1>Batman's World</h1>
            <a href="{{route('batman.index')}}">All Batmans</a>
            <a href="{{route('batman.create')}}">Create new Batman</a>
            <a href="{{route('weapon.index')}}">All Weapons</a>
            <a href="{{route('weapon.create')}}">Create new Weapons</a>
        </nav>
    </header>
    <main class="container">
        {{$slot}}
    </main>
</body>
</html>