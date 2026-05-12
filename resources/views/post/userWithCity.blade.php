<x-layout>
    <table border="1">
        <thread>
            <tr><th>ID</th><th>Login</th><th>Password</th><th>City</th></tr>
        </thread>
        <tbody>
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->login ?? 'Нет' }}</td>
                <td>{{ $user->password ?? 'Нет' }}</td>
                <td>{{ $user->City->name ?? 'Нет города' }}</td>
            </tr>
        </tbody>
    </table>
    <p><a href="/public/PostController/user/city/all">К списку всех пользователей с городами</a></p>
</x-layout>