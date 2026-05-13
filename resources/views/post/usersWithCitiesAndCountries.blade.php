<x-layout>
    <table border="1">
        <thread>
            <tr><th>ID</th><th>Login</th><th>City</th><th>Country</th></tr>
        </thread>
        @foreach ($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->login ?? 'Нет' }}</td>
            <td>{{ $user->City->name ?? 'Нет города' }}</td>
            <td>{{ $user->City->countries->name ?? 'Нет страны' }}</td>
        </tr>
        @endforeach
    </table>
    <p><a href="/public/PostController/user/city/all">Назад к пользователям с городами</a></p>
</x-layout>