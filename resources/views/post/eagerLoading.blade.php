<x-layout>
    <h3>Жадная загрузка одной связи</h3>
    <table border="1">
        <thread><tr><th>ID</th><th>Login</th><th>City</th></tr></thread>
        @foreach ($usersWithCities as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->login ?? 'Нет' }}</td>
            <td>{{ $user->City->name ?? 'Нет' }}</td>
        </tr>
        @endforeach
    </table>
    
    <h3>Жадная загрузка вложенных связей</h3>
    <table border="1">
        <thread><tr><th>ID</th><th>Login</th><th>City</th><th>Country</th></tr></thread>
        @foreach ($usersWithCityAndCountry as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->login ?? 'Нет' }}</td>
            <td>{{ $user->City->name ?? 'Нет' }}</td>
            <td>{{ $user->City->countries->name ?? 'Нет' }}</td>
        </tr>
        @endforeach
    </table>
    
    <h3>Жадная загрузка нескольких связей</h3>
    <table border="1">
        <thread><tr><th>ID</th><th>Login</th><th>Profile Name</th><th>City</th></tr></thread>
        @foreach ($usersWithProfileAndCity as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->login ?? 'Нет' }}</td>
            <td>{{ $user->profiles->name ?? 'Нет' }}</td>
            <td>{{ $user->City->name ?? 'Нет' }}</td>
        </tr>
        @endforeach
    </table>
    
    <h3>Условная жадная загрузка</h3>
    <table border="1">
        <thread><tr><th>ID</th><th>Login</th><th>City</th></tr></thread>
        @foreach ($usersWithConditionalCity as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->login ?? 'Нет' }}</td>
            <td>{{ $user->City->name ?? 'Нет' }}</td>
        </tr>
        @endforeach
    </table>
    
</x-layout>