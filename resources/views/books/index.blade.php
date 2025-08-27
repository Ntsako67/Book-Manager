<!DOCTYPE html>
<html>
<head>
    <title>Book Manager</title>
</head>
<body>
    <h1>Books</h1>
    <a href="{{ route('books.create') }}">Add Book</a>
    <ul>
        @foreach ($books as $book)
            <li>
                {{ $book->title }} - {{ $book->author }} ({{ $book->year }})
                <a href="{{ route('books.edit', $book) }}">Edit</a>
                <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </li>
        @endforeach
    </ul>
</body>
</html>