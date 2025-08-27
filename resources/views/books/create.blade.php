<h1>Add Book</h1>
<form action="{{ route('books.store') }}" method="POST">
    @csrf
    Title: <input type="text" name="title"><br>
    Author: <input type="text" name="author"><br>
    Year: <input type="text" name="year"><br>
    <button type="submit">Save</button>
</form>