<x-layout>
    @if(session('success'))
    <p style="color: green">{{session('success')}}</p>
    @endif

    <table border=1>
        @csrf
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Message</th>
            <th>Created date</th>
            <th>Updated date</th>
            <th>Модерирование</th>
        </tr>
        @foreach ($Book as $message)
        <tr>
            <td>{{ $message->id}}</td>
            <td>{{ $message->name}}</td>
            <td>{{ $message->message}}</td>
            <td>{{ $message->created_at}}</td>
            <td>{{ $message->updated_at}}</td>
            <td>
            <a href="/public/guestbook/moderate/edit/{{$message->id}}"><button>Редактировать</button></a>
            <a href="/public/guestbook/moderate/delete/{{$message->id}}"><button style="color: red">Удалить</button><a>

            </td>
        </tr>
        @endforeach
    </table>
</x-layout>