<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Response;
use App\Models\Repository;

class HomeController extends Controller
{
    private Repository $repo;

    public function __construct()
    {
        $this->repo = new Repository();
    }

    public function index(): void
    {
        $featured = $this->repo->query("SELECT b.*, c.name category_name, COALESCE(AVG(r.rating),0) avg_rating FROM books b LEFT JOIN categories c ON c.id=b.category_id LEFT JOIN reviews r ON r.book_id=b.id WHERE b.status='published' GROUP BY b.id ORDER BY b.is_featured DESC, b.created_at DESC LIMIT 8");
        $latest = $this->repo->query("SELECT b.*, c.name category_name FROM books b LEFT JOIN categories c ON c.id=b.category_id WHERE b.status='published' ORDER BY b.created_at DESC LIMIT 6");
        $sellerBooks = $this->repo->query('SELECT sb.*, u.name seller_name, u.city seller_city, c.name category_name FROM seller_books sb JOIN users u ON u.id=sb.seller_user_id LEFT JOIN categories c ON c.id=sb.category_id WHERE sb.status="active" ORDER BY sb.created_at DESC LIMIT 4');
        $categories = $this->repo->query('SELECT c.*, (SELECT COUNT(*) FROM books b WHERE b.category_id=c.id AND b.status="published") + (SELECT COUNT(*) FROM seller_books sb WHERE sb.category_id=c.id AND sb.status="active") book_count FROM categories c ORDER BY c.name');
        $authors = $this->repo->query("SELECT a.*, COUNT(b.id) book_count FROM authors a LEFT JOIN books b ON b.author_id=a.id GROUP BY a.id ORDER BY book_count DESC LIMIT 5");
        $events = $this->repo->query('SELECT * FROM events WHERE starts_at >= NOW() ORDER BY starts_at LIMIT 4');
        $reviews = $this->repo->query('SELECT r.*, b.title book_title, u.name user_name FROM reviews r JOIN books b ON b.id=r.book_id JOIN users u ON u.id=r.user_id WHERE r.status="approved" ORDER BY r.created_at DESC LIMIT 4');
        $this->view('home', compact('featured', 'latest', 'sellerBooks', 'categories', 'authors', 'events', 'reviews'));
    }

    public function about(): void
    {
        $this->view('about');
    }

    public function contact(): void
    {
        if (($_SESSION['role'] ?? '') === 'admin') {
            Response::redirect('/admin/contacts');
        }
        $this->view('contact');
    }

    public function sendContact(): void
    {
        if (($_SESSION['role'] ?? '') === 'admin') {
            Response::redirect('/admin/contacts');
        }
        if (trim($_POST['name'] ?? '') === '' || trim($_POST['message'] ?? '') === '') {
            Response::flash('danger', 'Name and message are required.');
            Response::redirect('/contact');
        }
        $email = trim($_POST['email'] ?? '');
        $sender = trim($_POST['name'] ?? '');
        $body = $email === '' ? $sender : $sender . ' (' . $email . ')';
        $this->repo->insert('notifications', [
            'recipient_type' => 'admin',
            'recipient_id' => 1,
            'title' => 'New contact message',
            'body' => $body . ': ' . trim($_POST['message'] ?? ''),
        ]);
        Response::flash('success', 'Your message has been sent.');
        Response::redirect('/contact');
    }

    public function notFound(): void
    {
        $this->view('static', ['title' => 'Page not found', 'body' => 'The page you opened is not available.']);
    }
}
