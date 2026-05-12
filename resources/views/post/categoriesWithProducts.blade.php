<x-layout>
    @foreach ($categories as $category)
        <h3>{{ $category->name }}</h3>
        <table border="1">
            <thread>
                <tr><th>Product ID</th><th>Product Name</th></tr>
            </thread>
            @forelse ($category->products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
            </tr>
            @empty
                <tr><td colspan="2">Нет продуктов</td><tr>
            @endforelse
        </table>
        <br>
    @endforeach
    <p><a href="/public/PostController/product/category/all">Продукты с категориями</a></p>
</x-layout>