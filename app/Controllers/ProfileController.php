<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Response;
use App\Core\Upload;
use App\Models\Repository;

class ProfileController extends Controller
{
    private Repository $repo;

    public function __construct()
    {
        $this->repo = new Repository();
    }

    public function dashboard(): void
    {
        $this->requireRole('user');
        $stats = [
            'orders' => $this->repo->one('SELECT COUNT(*) total FROM orders WHERE user_id=:id', ['id' => $this->currentId()])['total'] ?? 0,
            'reading' => $this->repo->one('SELECT COUNT(*) total FROM reading_history WHERE user_id=:id', ['id' => $this->currentId()])['total'] ?? 0,
            'reviews' => $this->repo->one('SELECT COUNT(*) total FROM reviews WHERE user_id=:id', ['id' => $this->currentId()])['total'] ?? 0,
        ];
        $user = $this->repo->one('SELECT * FROM users WHERE id=:id', ['id' => $this->currentId()]);
        $this->view('user_dashboard', compact('stats', 'user'));
    }

    public function readingHistory(): void
    {
        $this->requireRole('user');
        $history = $this->repo->query('SELECT rh.*, b.id book_id, b.title, b.cover_image, b.price FROM reading_history rh JOIN books b ON b.id=rh.book_id WHERE rh.user_id=:id ORDER BY rh.updated_at DESC', ['id' => $this->currentId()]);
        $this->view('reading_history', compact('history'));
    }

    public function recentOrders(): void
    {
        $this->requireRole('user');
        $orders = $this->repo->query('SELECT * FROM orders WHERE user_id=:id ORDER BY created_at DESC LIMIT 5', ['id' => $this->currentId()]);
        $this->view('recent_orders', compact('orders'));
    }

    public function wishlist(): void
    {
        $this->requireRole('user');
        $wishlist = $this->repo->query('SELECT b.id, b.title, b.price, b.cover_image, c.name category_name, COALESCE(AVG(r.rating),0) avg_rating, w.created_at wishlist_created_at FROM wishlists w JOIN books b ON b.id=w.book_id LEFT JOIN categories c ON c.id=b.category_id LEFT JOIN reviews r ON r.book_id=b.id AND r.status="approved" WHERE w.user_id=:id GROUP BY b.id, w.created_at ORDER BY w.created_at DESC', ['id' => $this->currentId()]);
        $this->view('wishlist', compact('wishlist'));
    }

    public function profile(): void
    {
        $this->requireRole('user');
        $user = $this->repo->one('SELECT * FROM users WHERE id=:id', ['id' => $this->currentId()]);
        $this->view('profile', compact('user'));
    }

    public function update(): void
    {
        $this->requireRole('user');
        try {
            $image = Upload::file('profile_image', 'profiles');
        } catch (\RuntimeException $e) {
            Response::flash('danger', $e->getMessage());
            Response::redirect('/profile');
        }
        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'contact_number' => trim($_POST['contact_number'] ?? ''),
            'city' => trim($_POST['city'] ?? ''),
            'bio' => trim($_POST['bio'] ?? ''),
        ];
        if ($image) {
            $data['profile_image'] = $image;
        }
        $this->repo->update('users', $data, 'id=:id', ['id' => $this->currentId()]);
        $_SESSION['name'] = $data['name'];
        if ($image) {
            $_SESSION['profile_image'] = $image;
        }
        Response::flash('success', 'Profile updated.');
        Response::redirect('/profile');
    }
}
