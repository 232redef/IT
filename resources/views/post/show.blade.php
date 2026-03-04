<x-layout>
	@foreach ($posts as $post)
		<div>
			<h2>{{ $post->title }}</h2>
			<div>
				{{ $post->post_text }}
			</div>
		</div>
	@endforeach
</x-layout>
