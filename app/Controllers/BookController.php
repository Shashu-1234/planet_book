<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Response;
use App\Models\Repository;

class BookController extends Controller
{
    private Repository $repo;

    public function __construct()
    {
        $this->repo = new Repository();
    }

    public function shop(): void
    {
        $search = '%' . trim($_GET['q'] ?? '') . '%';
        $category = (int) ($_GET['category'] ?? 0);
        $sort = $_GET['sort'] ?? 'latest';
        $order = $sort === 'price' ? 'b.price ASC' : ($sort === 'rating' ? 'avg_rating DESC' : 'b.created_at DESC');
        $params = ['q_title' => $search, 'q_description' => $search, 'q_author' => $search];
        $where = "b.status='published' AND (b.title LIKE :q_title OR b.description LIKE :q_description OR a.name LIKE :q_author)";
        if ($category > 0) {
            $where .= ' AND b.category_id=:category';
            $params['category'] = $category;
        }
        $books = $this->repo->query("SELECT b.*, a.name author_name, c.name category_name, COALESCE(AVG(r.rating),0) avg_rating FROM books b JOIN authors a ON a.id=b.author_id LEFT JOIN categories c ON c.id=b.category_id LEFT JOIN reviews r ON r.book_id=b.id WHERE {$where} GROUP BY b.id ORDER BY {$order}", $params);
        $sellerWhere = 'sb.status="active" AND (sb.title LIKE :q_title OR sb.description LIKE :q_description OR sb.seller_information LIKE :q_seller OR c.name LIKE :q_category)';
        $sellerParams = ['q_title' => $search, 'q_description' => $search, 'q_seller' => $search, 'q_category' => $search];
        if ($category > 0) {
            $sellerWhere .= ' AND sb.category_id=:category';
            $sellerParams['category'] = $category;
        }
        $sellerBooks = $this->repo->query("SELECT sb.*, u.name seller_name, u.city seller_city, c.name category_name FROM seller_books sb JOIN users u ON u.id=sb.seller_user_id LEFT JOIN categories c ON c.id=sb.category_id WHERE {$sellerWhere} ORDER BY sb.created_at DESC", $sellerParams);
        $categories = $this->repo->query('SELECT * FROM categories ORDER BY name');
        $this->view('shop', compact('books', 'sellerBooks', 'categories'));
    }

    public function show(int $id): void
    {
        $book = $this->repo->one('SELECT b.*, a.name author_name, a.bio author_bio, c.name category_name FROM books b JOIN authors a ON a.id=b.author_id LEFT JOIN categories c ON c.id=b.category_id WHERE b.id=:id', ['id' => $id]);
        if (!$book) {
            Response::redirect('/shop');
        }
        $reviews = $this->repo->query('SELECT r.*, u.name user_name FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.book_id=:id AND r.status="approved" ORDER BY r.created_at DESC', ['id' => $id]);
        $discussions = $this->repo->query('SELECT d.*, u.name user_name FROM book_discussions d JOIN users u ON u.id=d.user_id WHERE d.book_id=:id AND d.status="visible" ORDER BY d.created_at DESC', ['id' => $id]);
        $recommendations = $this->repo->query('SELECT b.*, c.name category_name, COALESCE(AVG(r.rating),0) avg_rating FROM books b LEFT JOIN categories c ON c.id=b.category_id LEFT JOIN reviews r ON r.book_id=b.id AND r.status="approved" WHERE b.status="published" AND b.id != :id AND (b.category_id <=> :category_id OR b.author_id=:author_id) GROUP BY b.id ORDER BY avg_rating DESC, b.created_at DESC LIMIT 4', [
            'id' => $id,
            'category_id' => $book['category_id'],
            'author_id' => $book['author_id'],
        ]);
        $inWishlist = false;
        $canRead = auth_check('user') && $this->canReadBook($id, (float) $book['price']);
        if (auth_check('user')) {
            $inWishlist = (bool) $this->repo->one('SELECT id FROM wishlists WHERE user_id=:user_id AND book_id=:book_id', ['user_id' => $this->currentId(), 'book_id' => $id]);
        }
        $this->view('book_details', compact('book', 'reviews', 'discussions', 'recommendations', 'inWishlist', 'canRead'));
    }

    public function read(int $id): void
    {
        $this->requireRole('user');
        $book = $this->repo->one('SELECT * FROM books WHERE id=:id AND status="published"', ['id' => $id]);
        if (!$book) {
            Response::redirect('/shop');
        }
        if (!$this->canReadBook($id, (float) $book['price'])) {
            Response::flash('warning', 'Please purchase this book before reading it online.');
            Response::redirect('/books/' . $id);
        }
        $history = $this->repo->one('SELECT * FROM reading_history WHERE user_id=:user_id AND book_id=:book_id', ['user_id' => $this->currentId(), 'book_id' => $id]);
        $bookmarks = $this->repo->query('SELECT * FROM bookmarks WHERE user_id=:user_id AND book_id=:book_id ORDER BY page_number', ['user_id' => $this->currentId(), 'book_id' => $id]);
        $this->view('reader', compact('book', 'history', 'bookmarks'));
    }

    public function saveProgress(int $id): void
    {
        $this->requireRole('user');
        $page = max(1, (int) ($_POST['page_number'] ?? 1));
        $this->repo->execute('INSERT INTO reading_history (user_id, book_id, last_page, progress_percent) VALUES (:user_id,:book_id,:last_page,:progress) ON DUPLICATE KEY UPDATE last_page=VALUES(last_page), progress_percent=VALUES(progress_percent), updated_at=NOW()', [
            'user_id' => $this->currentId(),
            'book_id' => $id,
            'last_page' => $page,
            'progress' => min(100, (int) ($_POST['progress_percent'] ?? 0)),
        ]);
        if (!empty($_POST['bookmark'])) {
            $this->repo->execute('INSERT IGNORE INTO bookmarks (user_id, book_id, page_number, note) VALUES (:user_id,:book_id,:page_number,:note)', [
                'user_id' => $this->currentId(),
                'book_id' => $id,
                'page_number' => $page,
                'note' => trim($_POST['note'] ?? ''),
            ]);
        }
        Response::flash('success', 'Reading progress saved.');
        Response::redirect('/read/' . $id);
    }

    public function addWishlist(int $id): void
    {
        $this->requireRole('user');
        $book = $this->repo->one('SELECT id FROM books WHERE id=:id AND status="published"', ['id' => $id]);
        if (!$book) {
            Response::flash('danger', 'This book is not available.');
            Response::redirect('/shop');
        }
        $this->repo->execute('INSERT IGNORE INTO wishlists (user_id,book_id) VALUES (:user_id,:book_id)', ['user_id' => $this->currentId(), 'book_id' => $id]);
        Response::flash('success', 'Book saved to your wish list.');
        Response::redirect('/books/' . $id);
    }

    public function removeWishlist(int $id): void
    {
        $this->requireRole('user');
        $this->repo->execute('DELETE FROM wishlists WHERE user_id=:user_id AND book_id=:book_id', ['user_id' => $this->currentId(), 'book_id' => $id]);
        Response::flash('success', 'Book removed from your wish list.');
        Response::redirect('/dashboard');
    }

    private function canReadBook(int $bookId, float $price): bool
    {
        if ($price <= 0) {
            return true;
        }

        return (bool) $this->repo->one('SELECT oi.id FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE o.user_id=:user_id AND oi.book_id=:book_id AND o.order_status != "cancelled" LIMIT 1', [
            'user_id' => $this->currentId(),
            'book_id' => $bookId,
        ]);
    }
}
