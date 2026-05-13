<x-layout>
    @if(session('success'))
    <p>{{session('success')}}</p>
    @endif

    <table border=1>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Message</th>
            <th>Date</th>
        </tr>
        @foreach ($Book as $message)
        <tr>
            <td>{{ $message->id}}</td>
            <td>{{ $message->name}}</td>
            <td>{{ $message->message}}</td>
            <td>{{ $message->created_at}}</td>
        </tr>
        @endforeach
    </table>
    <a href="/public/guestbook/form">
    <button style="margin-top:15px ">Оставить отзыв</button>
    </a>
</x-layout>