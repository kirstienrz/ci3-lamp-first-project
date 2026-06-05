<h1>Products</h1>

<a href="<?php echo base_url('products/create'); ?>">Add Product</a>

<ul>
<?php foreach($products as $p): ?>
    <li>
        <?= $p->name ?> - ₱<?= $p->price ?>
    </li>
<?php endforeach; ?>
</ul>