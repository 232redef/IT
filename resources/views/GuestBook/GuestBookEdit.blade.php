<x-layout>
    <form method="POST" action="/public/guestbook/moderate/edit/{{$Book->id}}">
        @csrf
        <tr>
            <td>Имя</td>

            <td>
                <input type="text" name="name" value="{{$Book->name}}">
            </td>
        </tr>
        <tr>
            <td>Сообщение</td>
            
            <td>
                <textarea name="message">{{$Book->message}}</textarea>
            </td>
        </tr>
        <tr>
            <button type="submit">Отредактировать</button>
        </tr>
    </form>
</x-layout>