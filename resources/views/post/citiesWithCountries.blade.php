<x-layout>
    <table border="1">
        <thread>
            <tr><th>ID</th><th>City Name</th><th>Country</th></tr>
        </thread>
        @foreach ($cities as $city)
        <tr>
            <td>{{ $city->id }}</td>
            <td>{{ $city->City_name ?? $city->name ?? 'Нет названия' }}</td>
            <td>{{ $city->countries->name ?? 'Нет страны' }}</td>
        </tr>
        @endforeach
    </table>
    <p><a href="/public/PostController/country/city/all">Страны с городами (hasMany)</a> | <a href="/public/PostController/city/country">Исходный метод</a></p>
</x-layout>