<!DOCTYPE html>
<html>
<head>
    <title>Delete Book</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f0f4f8, #dce1ec);
            padding: 40px;
        }

        h2 {
            text-align: center;
            color: #e74c3c;
            margin-bottom: 40px;
        }

        .form-container {
            max-width: 400px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        button.delete {
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            background-color: #e74c3c;
            color: white;
            font-weight: bold;
            cursor: pointer;
            margin-right: 10px;
            transition: all 0.2s;
        }

        button.delete:hover { background-color: #c0392b; }

        a.cancel {
            padding: 10px 20px;
            border-radius: 25px;
            background-color: #95a5a6;
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.2s;
        }

        a.cancel:hover { background-color: #7f8c8d; }
    </style>
</head>
<body>

<h2>❌ Delete Book</h2>

<div class="form-container">
    <p>Are you sure you want to delete this book?</p>

    <form method="POST" action="/destroy/{{ $id }}" style="display:inline-block;">
        @csrf
        <button class="delete">Delete</button>
    </form>

    <a href="/" class="cancel">Cancel</a>
</div>

</body>
</html>
