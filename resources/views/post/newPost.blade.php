<x-layout>
	<form action="" method="POST">
        @csrf
    <p>Title</p>
	<input name="title">
    <p>Desc</p>
	<input name="desc">
    <p>Date</p>
	<input name="date">
    <p>Text</p>
	<textarea name="text"></textarea><br>
	<input name="submit" type="submit">
    </form>

</x-layout>
