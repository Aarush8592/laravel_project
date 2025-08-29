@props(['highlight'=>false,
'name'=>'View details'
])

<div @class(['highlight'=>$highlight,'card']) >
    {{$slot}}
    <a {{$attributes}} class="btn">{{$name}}</a>
</div> 