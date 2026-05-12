<x-layout>
    @foreach ($countries as $country)
        <h3>{{ $country->name }}</h3>
        <table border="1">
            <thread>
                <tr><th>City ID</th><th>City Name</th></tr>
            </thread>
            @forelse ($country->cities as $city)
            <tr>
                <td>{{ $city->id }}</td>
                <td>{{ $city->City_name ?? $city->name ?? 'Нет названия' }}</td>
            </tr>
            @empty
                <tr><td colspan="2">Нет городов</td></tr>
            @endforelse
        </table>
        <br>
    @endforeach
    <p><a href="/public/PostController/city/country/all">К городам со странами</a></p>
</x-layout>