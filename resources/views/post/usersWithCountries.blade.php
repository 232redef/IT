<x-layout>
    <table border="1">
        <thread>
            <tr><th>ID</th><th>Login</th><th>City ID</th><th>Country (через hasManyThrough)</th></tr>
        </thread>
        @foreach ($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->login ?? 'Нет' }}</td>
            <td>{{ $user->cities_id ?? 'Нет' }}</td>
            <td>{{ $user->country->name ?? 'Нет страны' }}</td>
        </tr>
        @endforeach
    </table>
    <p><small>Примечание: связь users → cities → countries через hasManyThrough</small></p>
</x-layout>