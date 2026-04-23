<x-layout>
    
	<table border="1">
    <thread>
		<td>ID</td>
		<td>CityName</td>
		<td>CountryName</td>
		<td>UserLogin</td>
	</thread>
    @foreach ($country as $countrys)
	
	<tr>
		
		<td>{{ $countrys->id }}</td>

		<td>{{ $countrys->cities->City_name }}</td>
		<td>{{ $countrys->name }}</td>

		<td>{{ $countrys->cities->users->login}}</td>
	</tr>
    @endforeach
	</table>

</x-layout>