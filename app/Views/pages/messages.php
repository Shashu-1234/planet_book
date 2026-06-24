<?php use App\Core\Security; ?>
<section class="message-app container-fluid">
    <div class="threads">
        <div class="thread-heading"><strong>Messages</strong><span>Author and marketplace chats</span></div>
        <?php foreach($threads as $thread): ?><a class="thread <?= $active===$thread['key']?'active':'' ?>" href="<?= url('/messages?conversation='.$thread['key']) ?>"><strong><?= Security::e($thread['title']) ?></strong><span><?= Security::e($thread['subtitle']) ?></span><small><?= $thread['type'] === 'market' ? 'Marketplace' : 'Author' ?></small></a><?php endforeach; ?>
        <?php if (auth_check('user')): ?><form method="post" class="new-thread"><?= csrf_field() ?><label>Message an author</label><select class="form-select" name="author_id"><?php foreach($authors as $author): ?><option value="<?= $author['id'] ?>"><?= Security::e($author['name']) ?></option><?php endforeach; ?></select><input class="form-control" name="body" placeholder="Start a message" required><button class="btn btn-primary">Send</button></form><?php endif; ?>
    </div>
    <div class="chat">
        <?php if (!$activeThread): ?><div class="empty-state">No conversation selected.</div><?php endif; ?>
        <?php if ($activeThread): ?><div class="chat-title"><span class="section-kicker"><?= $activeThread['type'] === 'market' ? 'Marketplace chat' : 'Author chat' ?></span><h1><?= Security::e($activeThread['title']) ?></h1><p><?= Security::e($activeThread['subtitle']) ?></p></div><?php endif; ?>
        <div class="chat-stream">
            <?php foreach($messages as $message): ?>
                <?php $mine = $activeThread && $activeThread['type'] === 'market' ? ((int) $message['sender_user_id'] === (int) $_SESSION['user_id']) : ($message['sender_type'] === $_SESSION['role']); ?>
                <div class="bubble <?= $mine ? 'mine' : '' ?>"><?= Security::e($message['body']) ?><small><?= date('h:i A', strtotime($message['created_at'])) ?></small></div>
            <?php endforeach; ?>
        </div>
        <?php if ($activeThread): ?><form class="chat-box" method="post"><?= csrf_field() ?><input type="hidden" name="conversation_key" value="<?= Security::e($activeThread['key']) ?>"><input class="form-control" name="body" placeholder="Type a reply" required><button class="btn btn-primary">Reply</button></form><?php endif; ?>
    </div>
</section>
