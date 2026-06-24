<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Response;
use App\Core\Upload;
use App\Models\Repository;

class SellerController extends Controller
{
    private Repository $repo;

    public function __construct()
    {
        $this->repo = new Repository();
    }

    public function index(): void
    {
        $this->requireRole('user');
        $listings = $this->repo->query('SELECT sb.*, c.name category_name FROM seller_books sb LEFT JOIN categories c ON c.id=sb.category_id WHERE sb.seller_user_id=:id ORDER BY sb.created_at DESC', ['id' => $this->currentId()]);
        $categories = $this->repo->query('SELECT id, name FROM categories ORDER BY name');
        $this->view('seller_books', compact('listings', 'categories'));
    }

    public function store(): void
    {
        $this->requireRole('user');
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $category = $categoryId > 0 ? $this->repo->one('SELECT id FROM categories WHERE id=:id', ['id' => $categoryId]) : null;
        if (trim($_POST['title'] ?? '') === '' || (float) ($_POST['price'] ?? 0) <= 0 || !$category) {
            Response::flash('danger', 'Book title, category, and a valid price are required.');
            Response::redirect('/seller-books');
        }
        try {
            $image = Upload::file('image', 'covers');
        } catch (\RuntimeException $e) {
            Response::flash('danger', $e->getMessage());
            Response::redirect('/seller-books');
        }
        $this->repo->insert('seller_books', [
            'seller_user_id' => $this->currentId(),
            'category_id' => $categoryId,
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'book_condition' => trim($_POST['book_condition'] ?? 'Good'),
            'price' => (float) ($_POST['price'] ?? 0),
            'image' => $image,
            'seller_information' => trim($_POST['seller_information'] ?? ''),
        ]);
        Response::flash('success', 'Listing published.');
        Response::redirect('/seller-books');
    }

    public function show(int $id): void
    {
        $listing = $this->repo->one('SELECT sb.*, u.name seller_name, u.city seller_city, u.profile_image seller_image, c.name category_name FROM seller_books sb JOIN users u ON u.id=sb.seller_user_id LEFT JOIN categories c ON c.id=sb.category_id WHERE sb.id=:id AND sb.status="active"', ['id' => $id]);
        if (!$listing) {
            Response::flash('danger', 'This second-hand book is no longer available.');
            Response::redirect('/shop?view=second-hand');
        }
        $this->view('seller_book_details', compact('listing'));
    }

    public function contact(int $id): void
    {
        $this->requireRole('user');
        $listing = $this->repo->one('SELECT * FROM seller_books WHERE id=:id AND status="active"', ['id' => $id]);
        if (!$listing) {
            Response::flash('danger', 'This second-hand book is no longer available.');
            Response::redirect('/shop?view=second-hand');
        }
        if ((int) $listing['seller_user_id'] === $this->currentId()) {
            Response::flash('warning', 'This is your own listing.');
            Response::redirect('/marketplace/' . $id);
        }
        $conversation = $this->repo->one('SELECT id FROM marketplace_conversations WHERE seller_book_id=:book_id AND buyer_user_id=:buyer_id', [
            'book_id' => $id,
            'buyer_id' => $this->currentId(),
        ]);
        if ($conversation) {
            $conversationId = (int) $conversation['id'];
        } else {
            $conversationId = $this->repo->insert('marketplace_conversations', [
                'seller_book_id' => $id,
                'buyer_user_id' => $this->currentId(),
                'seller_user_id' => (int) $listing['seller_user_id'],
                'subject' => 'Second-hand book: ' . $listing['title'],
            ]);
        }
        $body = trim($_POST['body'] ?? '');
        if ($body !== '') {
            $this->repo->insert('marketplace_messages', [
                'conversation_id' => $conversationId,
                'sender_user_id' => $this->currentId(),
                'body' => $body,
            ]);
            $this->repo->execute('UPDATE marketplace_conversations SET updated_at=NOW() WHERE id=:id', ['id' => $conversationId]);
        }
        Response::redirect('/messages?conversation=market-' . $conversationId);
    }

    public function delete(int $id): void
    {
        $this->requireRole('user');
        $this->repo->execute('DELETE FROM seller_books WHERE id=:id AND seller_user_id=:user_id', ['id' => $id, 'user_id' => $this->currentId()]);
        Response::redirect('/seller-books');
    }
}
