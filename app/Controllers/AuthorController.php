<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Response;
use App\Core\Upload;
use App\Models\Repository;

class AuthorController extends Controller
{
    private Repository $repo;

    public function __construct()
    {
        $this->repo = new Repository();
    }

    public function dashboard(): void
    {
        $this->requireRole('author');
        $author = $this->repo->one('SELECT * FROM authors WHERE id=:id', ['id' => $this->currentId()]);
        $followers = $this->repo->one('SELECT COUNT(*) total FROM author_followers WHERE author_id=:id', ['id' => $this->currentId()])['total'] ?? 0;
        $support = $this->repo->one('SELECT COALESCE(SUM(amount),0) total FROM patronage_support WHERE author_id=:id', ['id' => $this->currentId()])['total'] ?? 0;
        $bookCount = $this->repo->one('SELECT COUNT(*) total FROM books WHERE author_id=:id', ['id' => $this->currentId()])['total'] ?? 0;
        $this->view('author_dashboard', compact('author', 'followers', 'support', 'bookCount'));
    }

    public function publishForm(): void
    {
        $this->requireRole('author');
        $categories = $this->repo->query('SELECT * FROM categories ORDER BY name');
        $this->view('author_publish', compact('categories'));
    }

    public function books(): void
    {
        $this->requireRole('author');
        $books = $this->repo->query('SELECT b.*, c.name category_name FROM books b LEFT JOIN categories c ON c.id=b.category_id WHERE b.author_id=:id ORDER BY b.created_at DESC', ['id' => $this->currentId()]);
        $this->view('author_books', compact('books'));
    }

    public function reviews(): void
    {
        $this->requireRole('author');
        $reviews = $this->repo->query('SELECT r.*, b.title book_title, u.name user_name FROM reviews r JOIN books b ON b.id=r.book_id JOIN users u ON u.id=r.user_id WHERE b.author_id=:id ORDER BY r.created_at DESC', ['id' => $this->currentId()]);
        $this->view('author_reviews', compact('reviews'));
    }

    public function profile(): void
    {
        $this->requireRole('author');
        $author = $this->repo->one('SELECT * FROM authors WHERE id=:id', ['id' => $this->currentId()]);
        $this->view('author_profile', compact('author'));
    }

    public function updateProfile(): void
    {
        $this->requireRole('author');
        try {
            $image = Upload::file('profile_image', 'profiles');
        } catch (\RuntimeException $e) {
            Response::flash('danger', $e->getMessage());
            Response::redirect('/author/profile');
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'contact_number' => trim($_POST['contact_number'] ?? ''),
            'city' => trim($_POST['city'] ?? ''),
            'bio' => trim($_POST['bio'] ?? ''),
        ];
        if ($data['name'] === '') {
            Response::flash('danger', 'Author name is required.');
            Response::redirect('/author/profile');
        }
        if ($image) {
            $data['profile_image'] = $image;
        }
        $this->repo->update('authors', $data, 'id=:id', ['id' => $this->currentId()]);
        $_SESSION['name'] = $data['name'];
        if ($image) {
            $_SESSION['profile_image'] = $image;
        }
        Response::flash('success', 'Author profile updated.');
        Response::redirect('/author/profile');
    }

    public function publish(): void
    {
        $this->requireRole('author');
        if (trim($_POST['title'] ?? '') === '' || trim($_POST['description'] ?? '') === '') {
            Response::flash('danger', 'Title and description are required.');
            Response::redirect('/author/publish');
        }
        try {
            $cover = Upload::file('cover_image', 'covers');
            $pdf = Upload::file('pdf_file', 'pdfs');
        } catch (\RuntimeException $e) {
            Response::flash('danger', $e->getMessage());
            Response::redirect('/author/publish');
        }
        $this->repo->insert('books', [
            'title' => trim($_POST['title'] ?? ''),
            'author_id' => $this->currentId(),
            'publisher' => trim($_POST['publisher'] ?? ''),
            'category_id' => (int) ($_POST['category_id'] ?? 0) ?: null,
            'description' => trim($_POST['description'] ?? ''),
            'price' => (float) ($_POST['price'] ?? 0),
            'cover_image' => $cover,
            'pdf_file' => $pdf,
            'publication_date' => $_POST['publication_date'] ?: date('Y-m-d'),
            'language' => trim($_POST['language'] ?? 'English'),
            'status' => 'pending',
        ]);
        Response::flash('success', 'Book submitted for admin approval.');
        Response::redirect('/author/books');
    }

    public function deleteBook(int $id): void
    {
        $this->requireRole('author');
        $sold = $this->repo->one('SELECT oi.id FROM order_items oi JOIN books b ON b.id=oi.book_id WHERE b.id=:id AND b.author_id=:author_id LIMIT 1', ['id' => $id, 'author_id' => $this->currentId()]);
        if ($sold) {
            $this->repo->execute('UPDATE books SET status="rejected" WHERE id=:id AND author_id=:author_id', ['id' => $id, 'author_id' => $this->currentId()]);
            Response::flash('warning', 'This book has order history, so it was unpublished instead of deleted.');
            Response::redirect('/author/books');
        }
        $this->repo->execute('DELETE FROM books WHERE id=:id AND author_id=:author_id', ['id' => $id, 'author_id' => $this->currentId()]);
        Response::redirect('/author/books');
    }

    public function editBook(int $id): void
    {
        $this->requireRole('author');
        $book = $this->repo->one('SELECT * FROM books WHERE id=:id AND author_id=:author_id', ['id' => $id, 'author_id' => $this->currentId()]);
        if (!$book) {
            Response::redirect('/author/books');
        }
        $categories = $this->repo->query('SELECT * FROM categories ORDER BY name');
        $this->view('author_book_edit', compact('book', 'categories'));
    }

    public function updateBook(int $id): void
    {
        $this->requireRole('author');
        if (trim($_POST['title'] ?? '') === '' || trim($_POST['description'] ?? '') === '') {
            Response::flash('danger', 'Title and description are required.');
            Response::redirect('/author/books/edit/' . $id);
        }

        $book = $this->repo->one('SELECT * FROM books WHERE id=:id AND author_id=:author_id', ['id' => $id, 'author_id' => $this->currentId()]);
        if (!$book) {
            Response::redirect('/author/books');
        }

        try {
            $cover = Upload::file('cover_image', 'covers');
            $pdf = Upload::file('pdf_file', 'pdfs');
        } catch (\RuntimeException $e) {
            Response::flash('danger', $e->getMessage());
            Response::redirect('/author/books/edit/' . $id);
        }

        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'publisher' => trim($_POST['publisher'] ?? ''),
            'category_id' => (int) ($_POST['category_id'] ?? 0) ?: null,
            'description' => trim($_POST['description'] ?? ''),
            'price' => (float) ($_POST['price'] ?? 0),
            'publication_date' => $_POST['publication_date'] ?: date('Y-m-d'),
            'language' => trim($_POST['language'] ?? 'English'),
            'status' => 'pending',
        ];
        if ($cover) {
            $data['cover_image'] = $cover;
        }
        if ($pdf) {
            $data['pdf_file'] = $pdf;
        }
        $this->repo->update('books', $data, 'id=:id AND author_id=:author_id', ['id' => $id, 'author_id' => $this->currentId()]);
        Response::flash('success', 'Book changes submitted for admin approval.');
        Response::redirect('/author/books');
    }

    public function follow(int $id): void
    {
        $this->requireRole('user');
        $author = $this->repo->one('SELECT id FROM authors WHERE id=:id AND status="active"', ['id' => $id]);
        if (!$author) {
            Response::flash('danger', 'This author is not available.');
            Response::redirect('/shop');
        }
        $this->repo->execute('INSERT IGNORE INTO author_followers (author_id,user_id) VALUES (:author_id,:user_id)', ['author_id' => $id, 'user_id' => $this->currentId()]);
        Response::flash('success', 'Author followed.');
        Response::redirect('/shop');
    }

    public function support(int $id): void
    {
        $this->requireRole('user');
        $author = $this->repo->one('SELECT id FROM authors WHERE id=:id AND status="active"', ['id' => $id]);
        if (!$author) {
            Response::flash('danger', 'This author is not available.');
            Response::redirect('/shop');
        }
        $amount = max(1, (float) ($_POST['amount'] ?? 1));
        $this->repo->insert('patronage_support', [
            'author_id' => $id,
            'user_id' => $this->currentId(),
            'amount' => $amount,
            'message' => trim($_POST['message'] ?? ''),
            'payment_status' => 'pledged',
        ]);
        Response::flash('success', 'Support pledge recorded.');
        Response::redirect('/shop');
    }
}
