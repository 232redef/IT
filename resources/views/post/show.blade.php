<x-layout>
	{{--
	@foreach ($posts as $post)
		<div>
			<h2>{{ $post->title }}</h2>
			<div>
				{{ $post->desc }} <br>
				{{ $post->text }} <br>
				{{ $post->date }}
			</div>
		</div>
	@endforeach
		--}}

	<table border="1">
	@foreach ($postsTable as $post)
	<tr>
		<td>{{ $post->id }}</td>
		<td><a href="/public/PostController/find/{{ $post->id }}">{{ $post->title }}</a></td>
		<td>{{ $post->desc }}</td>
	</tr>
	@endforeach
	</table>

</x-layout>
