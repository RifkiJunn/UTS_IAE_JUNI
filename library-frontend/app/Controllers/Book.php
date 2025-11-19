<?php

namespace App\Controllers;

use App\Models\BookModel;

class Book extends BaseController
{
    protected $bookModel;

    public function __construct()
    {
        $this->bookModel = new BookModel();
    }

    public function index()
    {
        $data['books'] = $this->bookModel->getAllBooks();
        return view('index', $data);  // ← UBAH dari 'books/index'
    }

    public function create()
    {
        return view('create');  // ← UBAH dari 'books/create'
    }

    public function store()
    {
        $data = [
            'judul' => $this->request->getPost('judul'),
            'pengarang' => $this->request->getPost('pengarang'),
            'penerbit' => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'jumlah_halaman' => $this->request->getPost('jumlah_halaman'),
            'kategori' => $this->request->getPost('kategori'),
            'isbn' => $this->request->getPost('isbn'),
            'status' => $this->request->getPost('status')
        ];

        $result = $this->bookModel->createBook($data);
        
        if (isset($result['success']) && $result['success']) {
            return redirect()->to('/books')->with('success', 'Book created successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to create book')->withInput();
        }
    }

    public function edit($id)
    {
        $data['book'] = $this->bookModel->getBook($id);
        return view('edit', $data);  // ← UBAH dari 'books/edit'
    }

    public function update($id)
    {
        $data = [
            'judul' => $this->request->getPost('judul'),
            'pengarang' => $this->request->getPost('pengarang'),
            'penerbit' => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'jumlah_halaman' => $this->request->getPost('jumlah_halaman'),
            'kategori' => $this->request->getPost('kategori'),
            'isbn' => $this->request->getPost('isbn'),
            'status' => $this->request->getPost('status')
        ];

        $result = $this->bookModel->updateBook($id, $data);
        
        if (isset($result['success']) && $result['success']) {
            return redirect()->to('/books')->with('success', 'Book updated successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to update book')->withInput();
        }
    }

    public function delete($id)
    {
        $result = $this->bookModel->deleteBook($id);
        
        if (isset($result['success']) && $result['success']) {
            return redirect()->to('/books')->with('success', 'Book deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to delete book');
        }
    }
}