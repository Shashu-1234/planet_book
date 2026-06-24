<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Response;
use App\Models\Repository;

class AdminController extends Controller
{
    private Repository $repo;

    public function __construct()
    {
        $this->repo = new Repository();
    }

    public function dashboard(): void
    {
        $this->requireRole('admin');
        $stats = [
            'users' => $this->repo->one('SELECT COUNT(*) total FROM users')['total'] ?? 0,
            'authors' => $this->repo->one('SELECT COUNT(*) total FROM authors')['total'] ?? 0,
            'books' => $this->repo->one('SELECT COUNT(*) total FROM books')['total'] ?? 0,
            'orders' => $this->repo->one('SELECT COUNT(*) total FROM orders')['total'] ?? 0,
            'revenue' => $this->repo->one('SELECT COALESCE(SUM(total_amount),0) total FROM orders')['total'] ?? 0,
        ];
        $this->view('admin_dashboard', compact('stats'));
    }

    public function books(): void
    {
        $this->requireRole('admin');
        $books = $this->repo->query('SELECT b.*, a.name author_name FROM books b JOIN authors a ON a.id=b.author_id ORDER BY b.created_at DESC LIMIT 12');
        $this->view('admin_books', compact('books'));
    }

    public function events(): void
    {
        $this->requireRole('admin');
        $authors = $this->repo->query('SELECT id, name FROM authors ORDER BY name');
        $events = $this->repo->query('SELECT e.*, a.name author_name, COUNT(er.id) registered FROM events e LEFT JOIN authors a ON a.id=e.author_id LEFT JOIN event_registrations er ON er.event_id=e.id GROUP BY e.id ORDER BY e.starts_at DESC');
        $this->view('admin_events', compact('authors', 'events'));
    }

    public function reviews(): void
    {
        $this->requireRole('admin');
        $reviews = $this->repo->query('SELECT r.*, b.title book_title, u.name user_name FROM reviews r JOIN books b ON b.id=r.book_id JOIN users u ON u.id=r.user_id ORDER BY r.created_at DESC LIMIT 12');
        $this->view('admin_reviews', compact('reviews'));
    }

    public function analytics(): void
    {
        $this->requireRole('admin');
        $popularBooks = $this->repo->query('SELECT b.title, COUNT(oi.id) sales FROM books b LEFT JOIN order_items oi ON oi.book_id=b.id GROUP BY b.id ORDER BY sales DESC LIMIT 6');
        $popularAuthors = $this->repo->query('SELECT a.name, COUNT(af.id) followers FROM authors a LEFT JOIN author_followers af ON af.author_id=a.id GROUP BY a.id ORDER BY followers DESC LIMIT 6');
        $this->view('admin_analytics', compact('popularBooks', 'popularAuthors'));
    }

    public function users(): void
    {
        $this->requireRole('admin');
        $users = $this->repo->query('SELECT id,name,email,status,created_at FROM users ORDER BY created_at DESC LIMIT 8');
        $this->view('admin_users', compact('users'));
    }

    public function authors(): void
    {
        $this->requireRole('admin');
        $managedAuthors = $this->repo->query('SELECT id,name,email,status,created_at FROM authors ORDER BY created_at DESC LIMIT 8');
        $this->view('admin_authors', compact('managedAuthors'));
    }

    public function orders(): void
    {
        $this->requireRole('admin');
        $orders = $this->repo->query('SELECT o.*, u.name user_name FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC LIMIT 8');
        $this->view('admin_orders', compact('orders'));
    }

    public function settingsPage(): void
    {
        $this->requireRole('admin');
        $settings = $this->repo->query('SELECT setting_key, setting_value FROM website_settings ORDER BY setting_key');
        $this->view('admin_settings', compact('settings'));
    }

    public function contacts(): void
    {
        $this->requireRole('admin');
        $messages = $this->repo->query('SELECT * FROM notifications WHERE recipient_type="admin" AND title="New contact message" ORDER BY created_at DESC');
        $this->view('admin_contacts', compact('messages'));
    }

    public function markContactRead(int $id): void
    {
        $this->requireRole('admin');
        $this->repo->execute('UPDATE notifications SET is_read=1 WHERE id=:id AND recipient_type="admin"', ['id' => $id]);
        Response::flash('success', 'Contact message marked as read.');
        Response::redirect('/admin/contacts');
    }

    public function moderateBook(int $id): void
    {
        $this->requireRole('admin');
        $status = in_array($_POST['status'] ?? '', ['published', 'rejected', 'pending'], true) ? $_POST['status'] : 'pending';
        $this->repo->execute('UPDATE books SET status=:status WHERE id=:id', ['status' => $status, 'id' => $id]);
        Response::redirect('/admin/books');
    }

    public function moderateReview(int $id): void
    {
        $this->requireRole('admin');
        $status = in_array($_POST['status'] ?? '', ['approved', 'rejected', 'pending'], true) ? $_POST['status'] : 'pending';
        $this->repo->execute('UPDATE reviews SET status=:status WHERE id=:id', ['status' => $status, 'id' => $id]);
        Response::redirect('/admin/reviews');
    }

    public function updateUserStatus(int $id): void
    {
        $this->requireRole('admin');
        $status = in_array($_POST['status'] ?? '', ['active', 'blocked'], true) ? $_POST['status'] : 'active';
        $this->repo->execute('UPDATE users SET status=:status WHERE id=:id', ['status' => $status, 'id' => $id]);
        Response::flash('success', 'User status updated.');
        Response::redirect('/admin/users');
    }

    public function updateAuthorStatus(int $id): void
    {
        $this->requireRole('admin');
        $status = in_array($_POST['status'] ?? '', ['active', 'blocked'], true) ? $_POST['status'] : 'active';
        $this->repo->execute('UPDATE authors SET status=:status WHERE id=:id', ['status' => $status, 'id' => $id]);
        Response::flash('success', 'Author status updated.');
        Response::redirect('/admin/authors');
    }

    public function updateOrderStatus(int $id): void
    {
        $this->requireRole('admin');
        $orderStatus = in_array($_POST['order_status'] ?? '', ['placed', 'processing', 'completed', 'cancelled'], true) ? $_POST['order_status'] : 'placed';
        $paymentStatus = in_array($_POST['payment_status'] ?? '', ['pending', 'paid', 'failed', 'refunded'], true) ? $_POST['payment_status'] : 'pending';
        $this->repo->execute('UPDATE orders SET order_status=:order_status, payment_status=:payment_status WHERE id=:id', [
            'order_status' => $orderStatus,
            'payment_status' => $paymentStatus,
            'id' => $id,
        ]);
        Response::flash('success', 'Order status updated.');
        Response::redirect('/admin/orders');
    }

    public function storeEvent(): void
    {
        $this->requireRole('admin');
        if (trim($_POST['title'] ?? '') === '' || trim($_POST['description'] ?? '') === '') {
            Response::flash('danger', 'Event title and description are required.');
            Response::redirect('/admin/events');
        }
        $startsAt = trim($_POST['starts_at'] ?? '');
        $startsAt = $startsAt === '' ? date('Y-m-d H:i:s', strtotime('+7 days')) : str_replace('T', ' ', $startsAt);
        $this->repo->insert('events', [
            'author_id' => (int) ($_POST['author_id'] ?? 0) ?: null,
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'event_type' => trim($_POST['event_type'] ?? 'Author Event'),
            'starts_at' => $startsAt,
            'meeting_url' => trim($_POST['meeting_url'] ?? ''),
            'capacity' => (int) ($_POST['capacity'] ?? 100),
        ]);
        Response::flash('success', 'Event created.');
        Response::redirect('/admin/events');
    }

    public function settings(): void
    {
        $this->requireRole('admin');
        foreach ($_POST['settings'] ?? [] as $key => $value) {
            $this->repo->execute('INSERT INTO website_settings (`setting_key`,`setting_value`) VALUES (:setting_key,:setting_value) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)', ['setting_key' => $key, 'setting_value' => $value]);
        }
        Response::flash('success', 'Website settings updated.');
        Response::redirect('/admin/settings');
    }
}
