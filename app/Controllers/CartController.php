<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Response;
use App\Models\Repository;

class CartController extends Controller
{
    private Repository $repo;

    public function __construct()
    {
        $this->repo = new Repository();
    }

    private function cartId(): int
    {
        $this->requireRole('user');
        $cart = $this->repo->one('SELECT id FROM carts WHERE user_id=:id AND status="active"', ['id' => $this->currentId()]);
        return $cart ? (int) $cart['id'] : $this->repo->insert('carts', ['user_id' => $this->currentId(), 'status' => 'active']);
    }

    public function index(): void
    {
        $cartId = $this->cartId();
        $items = $this->repo->query('SELECT ci.*, b.title, b.price, b.cover_image FROM cart_items ci JOIN books b ON b.id=ci.book_id WHERE ci.cart_id=:id', ['id' => $cartId]);
        $this->view('cart', compact('items'));
    }

    public function add(int $id): void
    {
        $cartId = $this->cartId();
        $book = $this->repo->one('SELECT id FROM books WHERE id=:id AND status="published"', ['id' => $id]);
        if (!$book) {
            Response::flash('danger', 'This book is not available for purchase.');
            Response::redirect('/shop');
        }
        $this->repo->execute('INSERT INTO cart_items (cart_id, book_id, quantity) VALUES (:cart_id,:book_id,1) ON DUPLICATE KEY UPDATE quantity=quantity+1', ['cart_id' => $cartId, 'book_id' => $id]);
        Response::flash('success', 'Book added to cart.');
        Response::redirect('/cart');
    }

    public function update(int $id): void
    {
        $cartId = $this->cartId();
        $qty = max(1, (int) ($_POST['quantity'] ?? 1));
        $this->repo->execute('UPDATE cart_items SET quantity=:quantity WHERE cart_id=:cart_id AND book_id=:book_id', ['quantity' => $qty, 'cart_id' => $cartId, 'book_id' => $id]);
        Response::redirect('/cart');
    }

    public function remove(int $id): void
    {
        $this->repo->execute('DELETE FROM cart_items WHERE cart_id=:cart_id AND book_id=:book_id', ['cart_id' => $this->cartId(), 'book_id' => $id]);
        Response::redirect('/cart');
    }

    public function checkout(): void
    {
        $items = $this->repo->query('SELECT ci.*, b.title, b.price FROM cart_items ci JOIN books b ON b.id=ci.book_id WHERE ci.cart_id=:id', ['id' => $this->cartId()]);
        if (!$items) {
            Response::flash('warning', 'Your cart is empty.');
        }
        $this->view('checkout', compact('items'));
    }

    public function placeOrder(): void
    {
        $cartId = $this->cartId();
        $items = $this->repo->query('SELECT ci.*, b.price FROM cart_items ci JOIN books b ON b.id=ci.book_id WHERE ci.cart_id=:id', ['id' => $cartId]);
        if (!$items) {
            Response::flash('warning', 'Your cart is empty.');
            Response::redirect('/shop');
        }
        if (trim($_POST['shipping_name'] ?? '') === '' || trim($_POST['shipping_address'] ?? '') === '') {
            Response::flash('danger', 'Shipping name and address are required.');
            Response::redirect('/checkout');
        }
        $total = array_reduce($items, fn ($sum, $item) => $sum + ((float) $item['price'] * (int) $item['quantity']), 0.0);
        $orderId = $this->repo->insert('orders', [
            'user_id' => $this->currentId(),
            'invoice_number' => 'PB-' . date('Ymd') . '-' . random_int(1000, 9999),
            'total_amount' => $total,
            'payment_status' => 'pending',
            'order_status' => 'placed',
            'shipping_name' => trim($_POST['shipping_name'] ?? ''),
            'shipping_address' => trim($_POST['shipping_address'] ?? ''),
        ]);
        foreach ($items as $item) {
            $this->repo->insert('order_items', [
                'order_id' => $orderId,
                'book_id' => $item['book_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }
        $this->repo->execute('UPDATE carts SET status="ordered" WHERE id=:id', ['id' => $cartId]);
        Response::flash('success', 'Order placed. Invoice generated in your orders page.');
        Response::redirect('/orders');
    }

    public function orders(): void
    {
        $this->requireRole('user');
        $orders = $this->repo->query('SELECT * FROM orders WHERE user_id=:id ORDER BY created_at DESC', ['id' => $this->currentId()]);
        $this->view('orders', compact('orders'));
    }
}
