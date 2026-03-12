<x-Ulayout>
	@foreach ($users as $user)
		<div>
			@if($user->name != null)
			<h2>
				{{ $user->name }}
			</h2>
			@endif
			<div>
				@if($user->user_email != null)
				<p>Почта: {{ $user->user_email }}</p>
				@endif
				@if($user->age != null)
				<p>Возраст: {{ $user->age }}</p>
				@endif
				@if($user->salary != null)
				<p>Зарплата: {{ $user->salary }}</p>
				@endif
			</div>
		</div>
	@endforeach
</x-Ulayout>
