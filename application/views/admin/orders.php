<link href="https://bootswatch.com/5/litera/bootstrap.min.css" rel="stylesheet">
<div class="container my-5">
    <style>
        .orders-scroll-area {
            max-height: 70vh;
            overflow-y: auto;
            padding-right: 8px;
        }
        .orders-scroll-area::-webkit-scrollbar {
            width: 8px;
        }
        .orders-scroll-area::-webkit-scrollbar-thumb {
            background: #dee2e6;
            border-radius: 4px;
        }
    </style>
    <h2 class="mb-4">All Orders</h2>
    <?php if (empty($orders)): ?>
        <div class="alert alert-info">No orders found.</div>
    <?php else: ?>
    <div class="orders-scroll-area">
        <?php foreach ($orders as $order): ?>
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <span>Order #<?php echo $order['id']; ?> &mdash; <?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?> (<?php echo htmlspecialchars($order['email']); ?>)</span>
                    <span class="fw-bold">₱<?php echo number_format($order['total'], 2); ?></span>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?> &nbsp; <strong>Address:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                    <td>₱<?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="text-end mt-2">
                        <span class="badge bg-secondary">Ordered on: <?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <a href="<?php echo site_url('inventory'); ?>" class="btn btn-secondary mt-3">Back to Dashboard</a>
</div>
