<x-layout>

	<form action="" method="POST">
        @csrf
    <p>Title</p>
	<input name="title" value="{{$post->title}}">
    <p>Desc</p>
	<input name="desc" value="{{$post->desc}}">
    <p>Date</p>
	<input name="date" value="{{$post->date}}">
    <p>Text</p>
	<textarea name="text">{{$post->text}}</textarea><br>
	<input name="submit" type="submit">
    </form>
    {{dump($post)}}
</x-layout>
