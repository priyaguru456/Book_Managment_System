<?php

namespace App\Http\Controllers;

use App\Models\Book;

class BookController extends Controller
{
    // Show books + search
    public function index()
    {
        $s = request('search');

        $books = Book::where('title', 'like', "%$s%")
                     ->orWhere('author', 'like', "%$s%")
                     ->get();

        return view('books.index', compact('books', 's'));
    }

    // Add page
    public function add()
    {
        return view('books.add');
    }

    // Save book
    public function store()
    {
        Book::create([
            'title' => request('title'),
            'author' => request('author'),
            'category' => request('category')
        ]);

        return redirect('/');
    }

    // Edit page
    public function edit($id)
    {
        return view('books.edit', compact('id'));
    }

    // Update book
    public function update($id)
    {
        Book::where('id', $id)->update([
            'title' => request('title'),
            'author' => request('author'),
            'category' => request('category')
        ]);

        return redirect('/');
    }

    // Delete page
    public function delete($id)
    {
        return view('books.delete', compact('id'));
    }

    // Delete book
    public function destroy($id)
    {
        Book::where('id', $id)->delete();
        return redirect('/');
    }
}
