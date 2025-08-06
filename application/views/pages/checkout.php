<div class="container my-5">
    <h2 class="mb-4">Checkout</h2>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>

    <?php if (!empty($cart_items)): ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Image</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                            <td>
                                <img src="<?php echo base_url('uploads/' . $item['image']); ?>" alt="" width="60">
                            </td>
                            <td>₱<?php echo number_format($item['price'], 2); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td class="text-end">₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total:</th>
                        <th class="text-end">₱<?php echo number_format($total, 2); ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <form method="post" action="<?php echo site_url('cart/place_order'); ?>">
            <button type="submit" class="btn btn-success btn-lg w-100 mt-3">Place Order</button>
        </form>
    <?php else: ?>
        <div class="alert alert-info">Your cart is empty.</div>
        <a href="<?php echo site_url('shop'); ?>" class="btn btn-primary">Back to Shop</a>
    <?php endif; ?>
</div>
