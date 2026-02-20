<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <p>Name:{{$name}}</p>
    <p>Age:{{$age}}</p>
    <p>Salary:{{$salary}}</p>
    <p class="{{$cA}}">Hello</p>
    <input value='{{$standartinput}}'>
    <input value='{{$standartinput}}'>
    <input value='{{$standartinput}}'>
    <p style="{{$styleA}}">Hello everyone</p>
    <a href="{{$href}}">{{$textHref}}</a>
    <p>Дата: {{$date}}</p>
    <p>Кол-во элементов в массиве: {{count($arr)}}</p>
    @if($city!=null)
    <p>Город: {{$city}}</p>
    @else
    <p>Город: Москва</p>
    @endif
    @if($location['country']!=null)
    <p>Страна: {{$location['country']}}</p>
    @else
    <p>Страна: Россия</p>
    @endif
    @if($location['city']!=null)
    <p>Город: {{$location['city']}}</p>
    @else
    <p>Город: Москва</p>
    @endif
    @if($day!=null)
    <p>{{$day}}.
        @else
        {{date('d')}}.
        @endif
        @if($month!=null)
        {{$month}}.
        @else
        {{date('m')}}.
        @endif
        @if($year!=null){{$year}}
        @else
        {{date('y')}}
        @endif
    </p>
    {!!$textb!!}{{--Этот тект будет жирным--}}
    @if($adult>18)
    <p>>18</p>
    @elseif($adult==18)
    <p>=18</p>
    @else
    <p>18<</p>
    @endif
    @unless($adult>17)
    <p>18< unless</p>
    @endunless
    @if(count($mas)>0)
    @php
        $sum=0;
        foreach ($mas as $num) {
            $sum +=$num;
        }
    @endphp
    <p>Сумма чисел в массиве: {{$sum}}</p>
    @else
    В массиве кол-во элементов равно 0
    @endif
    @if (count($mas) > 0)
    <p>Список элементов массива</p>
	<ul>
		@foreach ($mas as $elem)
			<li>{{ $elem }}</li>
		@endforeach
	</ul>
    @endif
    @if (count($mas) > 0)
    <p>Квадраты элементов массива</p>
	<ul>
		@foreach ($mas as $elem)
			<li>{{ $elem*$elem }}</li>
		@endforeach
	</ul>
    @endif
     @if (count($mas) > 0)
    <p>Квадраты элементов массива и ключ+1</p>
	<ul>
		@foreach ($mas as $key => $elem)
			<li>{{$key+1}}.{{ $elem*$elem }}</li>
		@endforeach
	</ul>
    @endif
    @if (count($mas) > 0)
    <p>Список элементов массива, но значения четные</p>
	<ul>
		@foreach ($mas as $elem)
        @if($elem%2==0)
			<li>{{ $elem }}</li>
            @endif
		@endforeach
	</ul>
    @endif
    <p>Если массив то список, если число то абзац</p>
    @if(is_array($data))
    <ul>
        @foreach ($data as $elem)
            <li>{{ $elem }}</li>
        @endforeach
    </ul>
    @else
    {{$data}}
    @endif
    <table border=1>
        @foreach ($twomas as $row)
        <tr>
            @foreach ($row as $cell)
            <td>{{$cell}}</td>
            @endforeach
        </tr>
        @endforeach
    </table>
    <ul>
    @foreach ($employees as $item) 
            <li>
                {{$item['name']}} {{$item['surname']}} {{$item['salary']}}
            </li>
    @endforeach
    </ul>
    <table border=1>
        @foreach ($employees as $row)
        <tr>
            @foreach ($row as $cell)
            <td>{{$cell}}</td>
            @endforeach
        </tr>
        @endforeach
    </table>
    @forelse($users as $elem)
    <p>{{$elem}}</p>
    @empty
    <p>Массив пустой</p>
    @endforelse
    <ul>
    @foreach ($users as $elem)
	<li>{{ $loop->index }} {{ $elem }}</li>
    @endforeach
    </ul>
    <ul>
    @foreach ($users as $elem)
	<li>{{ $loop->index+1 }} {{ $elem }}</li>
    @endforeach
    </ul>
    @foreach ($users as $elem)
	<li>@if($loop->first)
        {{ $loop->index+1 }} 
        {{ $elem }}
    </li>
    @endforeach
    </ul>
</body>
</html>