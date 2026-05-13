<x-layout>
    

    <form method="POST" action="guestbook/form">
        @csrf
        <tr>
            <td>Имя</td>

            <td>
                <input type="text" name="name">
            </td>
        </tr>
        <tr>
            <td>Сообщение</td>

            <td>
                <textarea name="message"></textarea>
            </td>
        </tr>
        <tr>
            <button type="submit">Отправить</button>
        </tr>
    </form>

</x-layout>