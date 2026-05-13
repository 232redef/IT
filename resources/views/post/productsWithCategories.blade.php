<x-layout>
    @foreach ($products as $product)
        <h3>{{ $product->name }}</h3>
        <table border="1">
            <thread>
                <tr><th>Category ID</th><th>Category Name</th></tr>
            </thread>
            @forelse ($product->categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
            </tr>
            @empty
                <tr><td colspan="2">Нет категорий</td></tr>
            @endforelse
        </table>
        <br>
    @endforeach
    <p><a href="/public/PostController/category/product/all">Категории с продуктами</a></p>
</x-layout>