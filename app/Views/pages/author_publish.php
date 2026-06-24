<?php use App\Core\Security; ?>
<section class="container py-5">
    <div class="section-title"><h1>Publish Book</h1></div>
    <form class="narrow-form" method="post" action="<?= url('/author/books') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input class="form-control" name="title" placeholder="Title" required>
        <input class="form-control" name="publisher" placeholder="Publisher">
        <select class="form-select" name="category_id"><?php foreach ($categories as $category): ?><option value="<?= $category['id'] ?>"><?= Security::e($category['name']) ?></option><?php endforeach; ?></select>
        <textarea class="form-control" name="description" rows="4" placeholder="Description" required></textarea>
        <input class="form-control" type="number" step="0.01" min="0" name="price" placeholder="Price">
        <input class="form-control" type="date" name="publication_date">
        <input class="form-control" name="language" placeholder="Language" value="English">
        <input class="form-control" type="file" name="cover_image" accept="image/*">
        <input class="form-control" type="file" name="pdf_file" accept="application/pdf">
        <button class="btn btn-primary">Submit for Approval</button>
    </form>
</section>
