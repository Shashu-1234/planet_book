<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Response;
use App\Models\Repository;

class ReviewController extends Controller
{
    private Repository $repo;

    public function __construct()
    {
        $this->repo = new Repository();
    }

    public function store(int $bookId): void
    {
        $this->requireRole('user');
        $book = $this->repo->one('SELECT id FROM books WHERE id=:id AND status="published"', ['id' => $bookId]);
        if (!$book) {
            Response::flash('danger', 'This book is not available for review.');
            Response::redirect('/shop');
        }
        if (trim($_POST['review'] ?? '') === '') {
            Response::flash('danger', 'Please write a review before submitting.');
            Response::redirect('/books/' . $bookId);
        }
        $this->repo->execute('INSERT INTO reviews (book_id,user_id,rating,review,status) VALUES (:book_id,:user_id,:rating,:review,"pending") ON DUPLICATE KEY UPDATE rating=VALUES(rating), review=VALUES(review), status="pending", updated_at=NOW()', [
            'book_id' => $bookId,
            'user_id' => $this->currentId(),
            'rating' => max(1, min(5, (int) ($_POST['rating'] ?? 5))),
            'review' => trim($_POST['review'] ?? ''),
        ]);
        Response::flash('success', 'Review submitted for moderation.');
        Response::redirect('/books/' . $bookId);
    }

    public function delete(int $id): void
    {
        $this->requireRole('user');
        $review = $this->repo->one('SELECT book_id FROM reviews WHERE id=:id AND user_id=:user_id', ['id' => $id, 'user_id' => $this->currentId()]);
        $this->repo->execute('DELETE FROM reviews WHERE id=:id AND user_id=:user_id', ['id' => $id, 'user_id' => $this->currentId()]);
        Response::redirect('/books/' . (int) ($review['book_id'] ?? 0));
    }

    public function discuss(int $id): void
    {
        $this->requireRole('user');
        $book = $this->repo->one('SELECT id FROM books WHERE id=:id AND status="published"', ['id' => $id]);
        if (!$book) {
            Response::flash('danger', 'This book is not available for discussion.');
            Response::redirect('/shop');
        }
        $comment = trim($_POST['comment'] ?? '');
        if ($comment === '') {
            Response::flash('danger', 'Discussion comment is required.');
            Response::redirect('/books/' . $id);
        }

        $this->repo->insert('book_discussions', [
            'book_id' => $id,
            'user_id' => $this->currentId(),
            'comment' => $comment,
            'status' => 'visible',
        ]);
        Response::flash('success', 'Discussion comment posted.');
        Response::redirect('/books/' . $id);
    }
}
