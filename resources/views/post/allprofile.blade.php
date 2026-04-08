<x-layout>
    
	<table border="1">
    
    @foreach ($profile as $prof)
	<tr>
		<td>{{ $prof->login }}</td>
		<td>{{ $prof->password }}</td>
	</tr>
    @endforeach
	</table>

</x-layout>