<x-Ulayout>
	@foreach ($users as $user)
		<div>
			<h2>{{ $user->name }}</h2>
			<div>
				<p>Почта: {{ $user->user_email }}</p>
			</div>
		</div>
	@endforeach
</x-Ulayout>
