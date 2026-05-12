<x-layout>
    <h2>Все пользователи с городами (Задача 28.6)</h2>
    <table border="1">
        <thread>
            <tr><th>ID</th><th>Login</th><th>Password</th><th>City</th></tr>
        </thread>
        @foreach ($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->login ?? 'Нет' }}</td>
            <td>{{ $user->password ?? 'Нет' }}</td>
            <td>{{ $user->City->name ?? 'Нет города' }}</td>
        </tr>
        @endforeach
    </table>
    <p><a href="/public/PostController/user/profile/all">К профилям</a> | <a href="/public/PostController/user/city/country/all">К городам со странами</a></p>
</x-layout>