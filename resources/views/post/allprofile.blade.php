<x-layout>
    
	<table border="1">
    
    @foreach ($users as $prof)
	<tr>
		<td>{{ $prof->id }}</td>

		<td>{{ $prof->profiles->name }}</td>
		<td>{{ $prof->profiles->surname }}</td>
		<td>{{ $prof->profiles->email }}</td>

		<td>{{ $prof-> }}</td>

		
		<td>{{ $prof->login }}</td>
		<td>{{ $prof->password }}</td>
		
	</tr>
    @endforeach
	</table>

</x-layout>