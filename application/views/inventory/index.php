<?php $this->load->view('templates/header'); ?>
<div class="container mt-4">
    <h2>Inventory List</h2>
    <a href="<?php echo site_url('inventory/add'); ?>" class="btn btn-success mb-2">Add Product</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
            <tr>
                <td><?php echo $product['ID']; ?></td>
                <td><?php echo $product['product_name']; ?></td>
                <td><?php echo $product['quantity']; ?></td>
                <td><?php echo $product['price']; ?></td>
                <td><?php echo $product['min_threshold']; ?></td>
                <td>
                    <?php
                        if ($product['quantity'] <= 0) {
                            echo '<span class="badge bg-danger">Out of Stock</span>';
                        } elseif ($product['quantity'] <= $product['min_threshold']) {
                            echo '<span class="badge bg-warning text-dark">Low on Stock</span>';
                        } else {
                            echo '<span class="badge bg-success">In Stock</span>';
                        }
                    ?>
                </td>
                <td>
                    <a href="<?php echo site_url('inventory/edit/'.$product['ID']); ?>" class="btn btn-primary btn-sm">Edit</a>
                    <a href="<?php echo site_url('inventory/delete/'.$product['ID']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php $this->load->view('templates/footer'); ?>
