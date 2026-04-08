<x-layout>
    
	<table border="1">

	<tr>
		<td>{{ $users->id }}</td>
		<td>{{ $users->name }}</td>
		<td>{{ $users->surname }}</td>
		<td>{{ $users->email }}</td>
		<td>{{ $profile->login }}</td>
		<td>{{ $profile->password }}</td>
	</tr>
	</table>

</x-layout>