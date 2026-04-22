<x-layout>
    
	<table border="1">
    
    @foreach ($country as $countrys)
	<tr>
		<td>{{ $countrys->id }}</td>

		<td>{{ $countrys->City_name }}</td>
		<td>{{ $countrys->name }}</td>
	</tr>
    @endforeach
	</table>

</x-layout>