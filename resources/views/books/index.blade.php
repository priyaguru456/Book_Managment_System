<!DOCTYPE html>
<html>
<head>
    <title>Book Management System</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8f9fa, #dce1ec);
            padding: 40px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 40px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .top-bar input[type="text"] {
            padding: 8px 14px;
            border-radius: 25px;
            border: 1px solid #aaa;
            width: 250px;
        }

        .top-bar button, .top-bar a {
            padding: 8px 16px;
            border-radius: 25px;
            border: none;
            color: white;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
        }

        .top-bar button {
            background: #3498db;
        }

        .top-bar button:hover { background: #2980b9; }

        .top-bar a {
            background: #2ecc71;
        }

        .top-bar a:hover { background: #27ae60; }

        .book-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .book-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(120deg, #ffffff, #f1f5f9);
            padding: 15px 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }

        .book-item:hover { transform: translateY(-3px); }

        .book-info {
            display: flex;
            flex-direction: column;
        }

        .book-info h3 {
            margin: 0;
            font-size: 18px;
            color: #34495e;
        }

        .book-info span {
            font-size: 14px;
            color: #7f8c8d;
        }

        .actions a {
            margin-left: 10px;
            padding: 6px 12px;
            border-radius: 12px;
            color: white;
            font-size: 13px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .actions .edit { background: #2980b9; }
        .actions .edit:hover { background: #1c5980; }

        .actions .delete { background: #e74c3c; }
        .actions .delete:hover { background: #c0392b; }

    </style>
</head>
<body>

<h2>📚 Book Management System</h2>

<div class="top-bar">
    <form>
        <input type="text" name="search" placeholder="Search title/author" value="{{ $s }}">
        <button>Search</button>
    </form>

    <a href="/add">➕ Add Book</a>
</div>

<div class="book-list">
    @foreach($books as $b)
    <div class="book-item">
        <div class="book-info">
            <h3>{{ $b->title }}</h3>
            <span>Author: {{ $b->author }}</span>
            <span>Category: {{ $b->category }}</span>
        </div>
        <div class="actions">
            <a href="/edit/{{ $b->id }}" class="edit">Edit</a>
            <a href="/delete/{{ $b->id }}" class="delete">Delete</a>
        </div>
    </div>
    @endforeach
</div>

</body>
</html>
