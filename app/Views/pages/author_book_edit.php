<?php use App\Core\Security; ?>
<section class="container py-5">
    <h1>Edit Book</h1>
    <form class="narrow-form" method="post" action="<?= url('/author/books/update/' . $book['id']) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input class="form-control" name="title" value="<?= Security::e($book['title']) ?>" required>
        <input class="form-control" name="publisher" value="<?= Security::e($book['publisher']) ?>" placeholder="Publisher">
        <select class="form-select" name="category_id"><?php foreach ($categories as $category): ?><option value="<?= $category['id'] ?>" <?= (int) $book['category_id'] === (int) $category['id'] ? 'selected' : '' ?>><?= Security::e($category['name']) ?></option><?php endforeach; ?></select>
        <textarea class="form-control" name="description" rows="5" required><?= Security::e($book['description']) ?></textarea>
        <input class="form-control" type="number" step="0.01" min="0" name="price" value="<?= Security::e((string) $book['price']) ?>">
        <input class="form-control" type="date" name="publication_date" value="<?= Security::e($book['publication_date']) ?>">
        <input class="form-control" name="language" value="<?= Security::e($book['language']) ?>">
        <input class="form-control" type="file" name="cover_image" accept="image/*">
        <input class="form-control" type="file" name="pdf_file" accept="application/pdf">
        <button class="btn btn-primary">Submit Changes</button>
    </form>
</section>
