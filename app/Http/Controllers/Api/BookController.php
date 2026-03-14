<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Http\Resources\BookResource;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(5);
        return new BookResource(true, 'List Data Books', $books);
    }

    public function show($id)
    {
        $book = Book::find($id);
        return new BookResource(true, 'Detail Data Books', $book);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title'       => 'required',
            'author'      => 'required',
            'publisher'   => 'required',
            'year'        => 'required',
        ]);

        $book = Book::create($validated);
        return new BookResource(true, 'Data Book Berhasil Ditambahkan!', $book);
    }

    public function update(Request $request, $id) {
        $validated = $request->validate([
            'title'       => 'required',
            'author'      => 'required',
            'publisher'   => 'required',
            'year'        => 'required',
        ]);

        $book = Book::find($id);
        $book->update($validated);
        return new BookResource(true, 'Data Book Berhasil Diubah!', $book);
    }
    public function destroy($id){
        $book = Book::find($id);
        $book->delete();
        return new BookResource(true, 'Data Book Berhasil Dihapus!', null);
    }
}

