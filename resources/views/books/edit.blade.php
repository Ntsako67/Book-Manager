<h1>Edit Book</h1>
<form action="{{ route('books.update', $book) }}" method="POST">
    @csrf
    @method('PUT')
    Title: <input type="text" name="title" value="{{ $book->title }}"><br>
    Author: <input type="text" name="author" value="{{ $book->author }}"><br>
    Year: <input type="text" name="year" value="{{ $book->year }}"><br>
    <button type="submit">Update</button>
</form>