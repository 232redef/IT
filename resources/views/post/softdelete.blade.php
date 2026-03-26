<x-layout>
	<table border="1">
	@foreach ($post as $posts)
	<tr>
		<td>{{ $posts->id }}</td>
		<td>{{ $posts->title }}</td>
		<td>{{ $posts->desc }}</td>
		<td>{{ $posts->text }}</td>
		<td><a href="/public/PostController/post/end/delete/{{$posts -> id}}" style="color:red">Удалить полностью</a></td>
        <td><a href="/public/PostController/post/restore/{{$posts -> id}}" style="color:green">Восстановить</a></td>

	</tr>
	
	@endforeach
	</table>
    <p><a href="/public/PostController/all/html">Вернуться</a></p>
</x-layout>
