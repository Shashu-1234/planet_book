<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Response;
use App\Models\Repository;

class MessageController extends Controller
{
    private Repository $repo;

    public function __construct()
    {
        $this->repo = new Repository();
    }

    public function index(): void
    {
        if (empty($_SESSION['user_id'])) {
            Response::redirect('/login');
        }
        $type = $_SESSION['role'];
        if (!in_array($type, ['user', 'author'], true)) {
            Response::redirect('/admin');
        }
        $id = $this->currentId();
        $authorConversations = $this->repo->query('SELECT c.*, u.name user_name, a.name author_name FROM conversations c JOIN users u ON u.id=c.user_id JOIN authors a ON a.id=c.author_id WHERE (:type_user="user" AND c.user_id=:user_id) OR (:type_author="author" AND c.author_id=:author_id) ORDER BY c.updated_at DESC', [
            'type_user' => $type,
            'user_id' => $id,
            'type_author' => $type,
            'author_id' => $id,
        ]);
        $marketConversations = $type === 'user' ? $this->repo->query('SELECT mc.*, sb.title book_title, sb.price, sb.image, buyer.name buyer_name, seller.name seller_name FROM marketplace_conversations mc JOIN seller_books sb ON sb.id=mc.seller_book_id JOIN users buyer ON buyer.id=mc.buyer_user_id JOIN users seller ON seller.id=mc.seller_user_id WHERE mc.buyer_user_id=:buyer_id OR mc.seller_user_id=:seller_id ORDER BY mc.updated_at DESC', [
            'buyer_id' => $id,
            'seller_id' => $id,
        ]) : [];

        $threads = [];
        foreach ($authorConversations as $conversation) {
            $threads[] = [
                'key' => 'author-' . $conversation['id'],
                'type' => 'author',
                'id' => (int) $conversation['id'],
                'title' => $type === 'author' ? $conversation['user_name'] : $conversation['author_name'],
                'subtitle' => 'Author conversation',
                'updated_at' => $conversation['updated_at'],
            ];
        }
        foreach ($marketConversations as $conversation) {
            $isSeller = (int) $conversation['seller_user_id'] === $id;
            $threads[] = [
                'key' => 'market-' . $conversation['id'],
                'type' => 'market',
                'id' => (int) $conversation['id'],
                'title' => $conversation['book_title'],
                'subtitle' => ($isSeller ? 'Buyer: ' . $conversation['buyer_name'] : 'Seller: ' . $conversation['seller_name']),
                'updated_at' => $conversation['updated_at'],
            ];
        }
        usort($threads, fn ($a, $b) => strcmp((string) $b['updated_at'], (string) $a['updated_at']));

        $active = $_GET['conversation'] ?? ($threads[0]['key'] ?? '');
        $allowedKeys = array_column($threads, 'key');
        if ($active && !in_array($active, $allowedKeys, true)) {
            $active = (string) ($allowedKeys[0] ?? '');
        }
        $activeThread = null;
        foreach ($threads as $thread) {
            if ($thread['key'] === $active) {
                $activeThread = $thread;
                break;
            }
        }
        if ($activeThread && $activeThread['type'] === 'market') {
            $messages = $this->repo->query('SELECT mm.*, u.name sender_name FROM marketplace_messages mm JOIN users u ON u.id=mm.sender_user_id WHERE mm.conversation_id=:id ORDER BY mm.created_at', ['id' => $activeThread['id']]);
        } else {
            $messages = $activeThread ? $this->repo->query('SELECT * FROM messages WHERE conversation_id=:id ORDER BY created_at', ['id' => $activeThread['id']]) : [];
        }
        $authors = $this->repo->query('SELECT id, name FROM authors WHERE status="active" ORDER BY name');
        $this->view('messages', compact('threads', 'messages', 'active', 'activeThread', 'authors'));
    }

    public function send(): void
    {
        if (empty($_SESSION['user_id'])) {
            Response::redirect('/login');
        }
        if (!in_array($_SESSION['role'] ?? '', ['user', 'author'], true)) {
            Response::redirect('/admin');
        }
        $conversationKey = trim($_POST['conversation_key'] ?? '');
        if (str_starts_with($conversationKey, 'market-')) {
            $conversationId = (int) substr($conversationKey, 7);
            $conversation = $this->repo->one('SELECT * FROM marketplace_conversations WHERE id=:id', ['id' => $conversationId]);
            $ownsConversation = $conversation && (
                (int) $conversation['buyer_user_id'] === $this->currentId() ||
                (int) $conversation['seller_user_id'] === $this->currentId()
            );
            if (!$ownsConversation || trim($_POST['body'] ?? '') === '') {
                Response::flash('danger', 'You cannot post to this marketplace conversation.');
                Response::redirect('/messages');
            }
            $this->repo->insert('marketplace_messages', [
                'conversation_id' => $conversationId,
                'sender_user_id' => $this->currentId(),
                'body' => trim($_POST['body'] ?? ''),
            ]);
            $this->repo->execute('UPDATE marketplace_conversations SET updated_at=NOW() WHERE id=:id', ['id' => $conversationId]);
            Response::redirect('/messages?conversation=market-' . $conversationId);
        }

        $conversationId = str_starts_with($conversationKey, 'author-') ? (int) substr($conversationKey, 7) : (int) ($_POST['conversation_id'] ?? 0);
        if (!$conversationId && ($_SESSION['role'] ?? '') === 'user') {
            $authorId = (int) ($_POST['author_id'] ?? 0);
            if ($authorId <= 0) {
                Response::flash('danger', 'Choose an author before starting a conversation.');
                Response::redirect('/messages');
            }
            $found = $this->repo->one('SELECT id FROM conversations WHERE user_id=:user_id AND author_id=:author_id', ['user_id' => $this->currentId(), 'author_id' => $authorId]);
            $conversationId = $found ? (int) $found['id'] : $this->repo->insert('conversations', ['user_id' => $this->currentId(), 'author_id' => $authorId, 'subject' => 'Reader conversation']);
        }
        if ($conversationId <= 0 || trim($_POST['body'] ?? '') === '') {
            Response::flash('danger', 'Message text is required.');
            Response::redirect('/messages');
        }
        $conversation = $this->repo->one('SELECT * FROM conversations WHERE id=:id', ['id' => $conversationId]);
        $ownsConversation = $conversation && (
            (($_SESSION['role'] ?? '') === 'user' && (int) $conversation['user_id'] === $this->currentId()) ||
            (($_SESSION['role'] ?? '') === 'author' && (int) $conversation['author_id'] === $this->currentId())
        );
        if (!$ownsConversation) {
            Response::flash('danger', 'You cannot post to this conversation.');
            Response::redirect('/messages');
        }
        $this->repo->insert('messages', [
            'conversation_id' => $conversationId,
            'sender_type' => $_SESSION['role'],
            'sender_id' => $this->currentId(),
            'body' => trim($_POST['body'] ?? ''),
        ]);
        $this->repo->execute('UPDATE conversations SET updated_at=NOW() WHERE id=:id', ['id' => $conversationId]);
        Response::redirect('/messages?conversation=author-' . $conversationId);
    }
}
