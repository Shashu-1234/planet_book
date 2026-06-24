<?php

require __DIR__ . '/../app/Core/helpers.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $file = __DIR__ . '/../app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\AuthorController;
use App\Controllers\BookController;
use App\Controllers\CartController;
use App\Controllers\EventController;
use App\Controllers\HomeController;
use App\Controllers\MessageController;
use App\Controllers\ProfileController;
use App\Controllers\ReviewController;
use App\Controllers\SellerController;
use App\Core\Router;

$router = new Router();

$router->get('/', [HomeController::class, 'index']);
$router->get('/about', [HomeController::class, 'about']);
$router->get('/contact', [HomeController::class, 'contact']);
$router->post('/contact', [HomeController::class, 'sendContact']);

$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'authenticate']);
$router->get('/auth/google', [AuthController::class, 'googleRedirect']);
$router->get('/auth/google/callback', [AuthController::class, 'googleCallback']);
$router->get('/register', [AuthController::class, 'register']);
$router->post('/register', [AuthController::class, 'store']);
$router->get('/forgot-password', [AuthController::class, 'forgot']);
$router->post('/forgot-password', [AuthController::class, 'sendReset']);
$router->get('/reset-password/{token}', [AuthController::class, 'reset']);
$router->post('/reset-password/{token}', [AuthController::class, 'updatePassword']);
$router->get('/verify-email/{token}', [AuthController::class, 'verifyEmail']);
$router->get('/logout', [AuthController::class, 'logout']);

$router->get('/shop', [BookController::class, 'shop']);
$router->get('/books/{id}', [BookController::class, 'show']);
$router->get('/read/{id}', [BookController::class, 'read']);
$router->post('/read/{id}', [BookController::class, 'saveProgress']);

$router->get('/cart', [CartController::class, 'index']);
$router->post('/cart/add/{id}', [CartController::class, 'add']);
$router->post('/cart/update/{id}', [CartController::class, 'update']);
$router->post('/cart/remove/{id}', [CartController::class, 'remove']);
$router->get('/checkout', [CartController::class, 'checkout']);
$router->post('/checkout', [CartController::class, 'placeOrder']);
$router->get('/orders', [CartController::class, 'orders']);

$router->get('/dashboard', [ProfileController::class, 'dashboard']);
$router->get('/reading-history', [ProfileController::class, 'readingHistory']);
$router->get('/recent-orders', [ProfileController::class, 'recentOrders']);
$router->get('/wishlist', [ProfileController::class, 'wishlist']);
$router->get('/profile', [ProfileController::class, 'profile']);
$router->post('/profile', [ProfileController::class, 'update']);
$router->get('/seller-books', [SellerController::class, 'index']);
$router->post('/seller-books', [SellerController::class, 'store']);
$router->post('/seller-books/delete/{id}', [SellerController::class, 'delete']);
$router->get('/marketplace/{id}', [SellerController::class, 'show']);
$router->post('/marketplace/{id}/contact', [SellerController::class, 'contact']);

$router->post('/reviews/{id}', [ReviewController::class, 'store']);
$router->post('/reviews/delete/{id}', [ReviewController::class, 'delete']);
$router->post('/discussions/{id}', [ReviewController::class, 'discuss']);
$router->post('/wishlist/{id}', [BookController::class, 'addWishlist']);
$router->post('/wishlist/remove/{id}', [BookController::class, 'removeWishlist']);

$router->get('/messages', [MessageController::class, 'index']);
$router->post('/messages', [MessageController::class, 'send']);

$router->get('/events', [EventController::class, 'index']);
$router->get('/events/register/{id}', [EventController::class, 'registerForm']);
$router->post('/events/register/{id}', [EventController::class, 'register']);
$router->post('/authors/follow/{id}', [AuthorController::class, 'follow']);
$router->post('/authors/support/{id}', [AuthorController::class, 'support']);

$router->get('/author', [AuthorController::class, 'dashboard']);
$router->get('/author/profile', [AuthorController::class, 'profile']);
$router->post('/author/profile', [AuthorController::class, 'updateProfile']);
$router->get('/author/publish', [AuthorController::class, 'publishForm']);
$router->get('/author/books', [AuthorController::class, 'books']);
$router->get('/author/reviews', [AuthorController::class, 'reviews']);
$router->post('/author/books', [AuthorController::class, 'publish']);
$router->get('/author/books/edit/{id}', [AuthorController::class, 'editBook']);
$router->post('/author/books/update/{id}', [AuthorController::class, 'updateBook']);
$router->post('/author/books/delete/{id}', [AuthorController::class, 'deleteBook']);

$router->get('/admin', [AdminController::class, 'dashboard']);
$router->get('/admin/books', [AdminController::class, 'books']);
$router->get('/admin/events', [AdminController::class, 'events']);
$router->get('/admin/reviews', [AdminController::class, 'reviews']);
$router->get('/admin/analytics', [AdminController::class, 'analytics']);
$router->get('/admin/users', [AdminController::class, 'users']);
$router->get('/admin/authors', [AdminController::class, 'authors']);
$router->get('/admin/orders', [AdminController::class, 'orders']);
$router->get('/admin/settings', [AdminController::class, 'settingsPage']);
$router->get('/admin/contacts', [AdminController::class, 'contacts']);
$router->post('/admin/contacts/read/{id}', [AdminController::class, 'markContactRead']);
$router->post('/admin/books/moderate/{id}', [AdminController::class, 'moderateBook']);
$router->post('/admin/reviews/moderate/{id}', [AdminController::class, 'moderateReview']);
$router->post('/admin/users/status/{id}', [AdminController::class, 'updateUserStatus']);
$router->post('/admin/authors/status/{id}', [AdminController::class, 'updateAuthorStatus']);
$router->post('/admin/orders/status/{id}', [AdminController::class, 'updateOrderStatus']);
$router->post('/admin/events', [AdminController::class, 'storeEvent']);
$router->post('/admin/settings', [AdminController::class, 'settings']);

$router->dispatch();
