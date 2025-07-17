<?php $this->load->view('templates/header'); ?>
<div class="container mt-4">
    <h2>Edit Product</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="product_name" class="form-control" value="<?php echo $product['product_name']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" value="<?php echo $product['quantity']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $product['price']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Min Threshold</label>
            <input type="number" name="min_threshold" class="form-control" value="<?php echo $product['min_threshold']; ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?php echo site_url('inventory'); ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php $this->load->view('templates/footer'); ?>
