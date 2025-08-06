<link href="https://bootswatch.com/5/litera/bootstrap.min.css" rel="stylesheet">
<style>
    table {
        width: 1px solid black;
        margin-left: auto;
        margin-right: auto;
        background-color: #f4f1d6;
        font-family: 'Roboto Condensed', sans-serif;
    }

    #calcu input[type="button"] {
        width: 100%;
        padding: 20px 40px;
        background-color: white;
        font-size: 20px;
        font-weight: bold;
        border: none;
        border-radius: 5px;
        transition: background-color 0.3s ease-in-out;
    }

    #calcu input[type="button"]:hover {
        background-color: gray;
        cursor: pointer;
    }

    #calcu input[type="text"] {
        padding: 20px 30px;
        font-size: 24px;
        font-weight: bold;
        border: none;
        border-radius: 5px;
        border: 2px solid black;
    }
</style>
    <?php $this->load->view('admin/sidebar'); ?>
    <div class="container mt-4 flex grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2>Inventory List</h2>
        </div>

        <!-- IN STOCK, OUT OF STOCK, LOW ON STOCK FILTER &RESET-->
        <form class="row g-3 mb-3" method="get" action="">
            <div class="col-md-2">
                <input type="text" name="name" class="form-control" placeholder="Product Name" value="<?php echo isset($_GET['name']) ? htmlspecialchars($_GET['name']) : ''; ?>">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="in_stock" <?php if (isset($_GET['status']) && $_GET['status'] === 'in_stock') echo 'selected'; ?>>In Stock</option>
                    <option value="low_stock" <?php if (isset($_GET['status']) && $_GET['status'] === 'low_stock') echo 'selected'; ?>>Low on Stock</option>
                    <option value="out_stock" <?php if (isset($_GET['status']) && $_GET['status'] === 'out_stock') echo 'selected'; ?>>Out of Stock</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="start_date" class="form-control" value="<?php echo isset($_GET['start_date']) ? htmlspecialchars($_GET['start_date']) : ''; ?>" placeholder="Start Date">
            </div>
            <div class="col-md-2">
                <input type="date" name="end_date" class="form-control" value="<?php echo isset($_GET['end_date']) ? htmlspecialchars($_GET['end_date']) : ''; ?>" placeholder="End Date">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
            <div class="col-md-2">
                <a href="<?php echo site_url('inventory'); ?>" class="btn btn-secondary w-100">Reset</a>
            </div>
        </form>
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <!-- END IN STOCK, OUT OF STOCK, LOW ON STOCK FILTER &RESET-->

        <!-- TABLE -->
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle mb-0">
                <thead class="table-light">
                    <tr class="align-middle text-center">
                        <th style="width:3rem;"></th>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Image</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Stocks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $rowIdx = 0;
                    foreach ($products as $product):
                        $rowIdx++;
                        $collapseId = 'collapseRow' . $product['ID'];
                    ?>
                        <tr class="align-middle text-center" data-bs-toggle="collapse" data-bs-target="#<?php echo $collapseId; ?>" aria-expanded="false" aria-controls="<?php echo $collapseId; ?>" style="cursor:pointer;">
                            <td><i class="bi bi-chevron-down"></i></td>
                            <td><?php echo $product['ID']; ?></td>
                            <td><?php echo $product['product_name']; ?></td>
                            <td>
                                <?php if (!empty($product['image'])): ?>
                                    <img src="<?php echo base_url('uploads/' . $product['image']); ?>" alt="Image" style="width:60px;height:60px;object-fit:cover;cursor:pointer;">
                                <?php else: ?>
                                    <span class="text-muted">No Image</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $product['quantity']; ?></td>
                            <td><?php echo $product['price']; ?></td>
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
                        </tr>
                        <tr class="collapse bg-light" id="<?php echo $collapseId; ?>">
                            <td colspan="8" class="p-4">
                                <div class="row align-items-center gy-4">
                                    <div class="col-12 col-md-3 text-center mb-3 mb-md-0">
                                        <?php if (!empty($product['image'])): ?>
                                            <img src="<?php echo base_url('uploads/' . $product['image']); ?>" alt="Image" style="max-width:100%;max-height:200px;box-shadow:0 2px 8px rgba(0,0,0,0.08);border-radius:0.5rem;">
                                        <?php else: ?>
                                            <span class="text-muted">No Image</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-12 col-md-6 text-start">
                                        <div class="mb-2"><strong>Product Name:</strong> <?php echo htmlspecialchars($product['product_name']); ?></div>
                                        <div class="mb-2">
                                            <strong>Quantity:</strong>
                                            <input type="text" id="main-qty-<?php echo $product['ID']; ?>" name="main_qty[<?php echo $product['ID']; ?>]" class="form-control form-control-sm d-inline-block" style="width:100px;" value="<?php echo $product['quantity']; ?>" readonly>
                                        </div>
                                        <div class="mb-2"><strong>Price:</strong> ₱<?php echo number_format($product['price'], 2); ?></div>
                                        <div class="mb-2"><strong>Stock Status:</strong>
                                            <?php
                                            if ($product['quantity'] <= 0) {
                                                echo '<span class="badge bg-danger">Out of Stock</span>';
                                            } elseif ($product['quantity'] <= $product['min_threshold']) {
                                                echo '<span class="badge bg-warning text-dark">Low on Stock</span>';
                                            } else {
                                                echo '<span class="badge bg-success">In Stock</span>';
                                            }
                                            ?>
                                        </div>
                                        <form class="row g-2 mt-3" method="post" action="<?php echo site_url('inventory/update_details/' . $product['ID']); ?>">
                                            <input type="hidden" name="product_id" value="<?php echo $product['ID']; ?>">
                                            <div class="col-12 mb-2">
                                                <label class="form-label mb-1"><strong>Details</strong></label>
                                                <input type="text" name="details[<?php echo $product['ID']; ?>]" class="form-control" placeholder="Enter product details" value="<?php echo isset($product['details']) ? htmlspecialchars($product['details']) : ''; ?>">
                                            </div>
                                            <div class="col-12 mb-2">
                                                <label class="form-label mb-1"><strong>Size-Color</strong></label>
                                                <?php
                                                $sizes = isset($product['sizes']) ? explode(',', $product['sizes']) : ['S', 'M', 'L', 'XL'];
                                                $colors = isset($product['color']) ? explode(',', $product['color']) : ['White', 'Black'];
                                                $matrix = isset($product['matrix_qty']) ? json_decode($product['matrix_qty'], true) : [];
                                                ?>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-sm align-middle mb-0" style="min-width:320px;">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th style="width:70px;">Size \\ Color</th>
                                                                <?php foreach ($colors as $color): ?>
                                                                    <th><?php echo htmlspecialchars(trim($color)); ?></th>
                                                                <?php endforeach; ?>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($sizes as $size): ?>
                                                                <tr>
                                                                    <th><?php echo htmlspecialchars(trim($size)); ?></th>
                                                                    <?php foreach ($colors as $color): ?>
                                                                        <?php
                                                                        $size = trim($size);
                                                                        $color = trim($color);
                                                                        $val = isset($matrix[$size][$color]) ? (int)$matrix[$size][$color] : '';
                                                                        ?>
                                                                        <td>
                                                                            <input type="text" class="form-control form-control-sm text-center matrix-cell" style="min-width:50px;" name="matrix_qty[<?php echo $product['ID']; ?>][<?php echo $size; ?>][<?php echo $color; ?>]" placeholder="0" value="<?php echo $val; ?>" data-product-id="<?php echo $product['ID']; ?>">
                                                                        </td>
                                                                    <?php endforeach; ?>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <script>
                                                    document.addEventListener('DOMContentLoaded', function() {
                                                        var cells = document.querySelectorAll('input.matrix-cell[data-product-id="<?php echo $product['ID']; ?>"]');
                                                        var qtyInput = document.getElementById('main-qty-<?php echo $product['ID']; ?>');

                                                        function updateQty() {
                                                            var sum = 0;
                                                            cells.forEach(function(cell) {
                                                                var val = parseInt(cell.value, 10);
                                                                if (!isNaN(val)) sum += val;
                                                            });
                                                            if (qtyInput) qtyInput.value = sum;
                                                        }
                                                        cells.forEach(function(cell) {
                                                            cell.addEventListener('input', updateQty);
                                                        });
                                                        updateQty();
                                                    });
                                                </script>
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-outline-primary btn-sm w-100">Save</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-12 col-md-3 text-center">
                                        <a href="<?php echo site_url('inventory/edit/' . $product['ID']); ?>" class="btn btn-primary btn-sm mb-2 w-100">Edit</a>
                                        <button type="button" class="btn btn-danger btn-sm mb-2 w-100" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $product['ID']; ?>">Delete</button>
                                        <div class="modal fade" id="deleteModal<?php echo $product['ID']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $product['ID']; ?>" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title" id="deleteModalLabel<?php echo $product['ID']; ?>">Confirm Delete</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body text-center">
                                                        <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size:2rem;"></i>
                                                        <p class="mt-3">Are you sure you want to delete <strong><?php echo htmlspecialchars($product['product_name']); ?></strong>?</p>
                                                    </div>
                                                    <div class="modal-footer justify-content-center">
                                                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancel</button>
                                                        <a href="<?php echo site_url('inventory/delete/' . $product['ID']); ?>" class="btn btn-danger">Delete</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="d-flex justify-content-center">
                <?php if (!empty($pagination)) echo $pagination; ?>
            </div>

            <!-- CALCULATOR -->
            <button class="btn btn-primary rounded-circle shadow-lg"
                style="position: fixed; bottom: 20px; right: 20px; width: 60px; height: 60px; font-size: 24px; z-index: 1050;"
                data-bs-toggle="modal" data-bs-target="#calculatorModal">
                <i class="bi bi-calculator"></i>
            </button>

            <!-- CALCULATOR -->
            <div class="modal fade" id="calculatorModal" tabindex="-1" aria-labelledby="customModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="customModalLabel">Calculator</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <table id="calcu">

                                <tr>
                                    <td colspan="5" class="text-end"><input type="text" id="result" class="form-control text-end" onkeydown="myFunction(event)" tabindex="1"></td>
                                </tr>

                                <tr>
                                    <td><input type="button" value="&#8730;" onclick="addSqrt()"></td>
                                    <td><input type="button" value="%" onclick="dis('%')"
                                            onkeydown="myFunction(event)"> </td>
                                    <td><input type="button" value="C" onclick="clr()"></td>
                                    <td><input type="button" value="&#x232B;" onclick="backspace()"></td>
                                </tr>

                                <tr>
                                    <td><input type="button" value="7" onclick="dis('7')"
                                            onkeydown="myFunction(event)"> </td>
                                    <td><input type="button" value="8" onclick="dis('8')"
                                            onkeydown="myFunction(event)"> </td>
                                    <td><input type="button" value="9" onclick="dis('9')"
                                            onkeydown="myFunction(event)"> </td>
                                    <td><input type="button" value="&#247;" onclick="dis('/')"
                                            onkeydown="myFunction(event)"> </td>
                                </tr>
                                <tr>
                                    <td><input type="button" value="4" onclick="dis('4')"
                                            onkeydown="myFunction(event)"> </td>
                                    <td><input type="button" value="5" onclick="dis('5')"
                                            onkeydown="myFunction(event)"> </td>
                                    <td><input type="button" value="6" onclick="dis('6')"
                                            onkeydown="myFunction(event)"> </td>
                                    <td><input type="button" value="&#215;" onclick="dis('*')"
                                            onkeydown="myFunction(event)"> </td>
                                </tr>
                                <tr>
                                    <td><input type="button" value="1" onclick="dis('1')"
                                            onkeydown="myFunction(event)"> </td>
                                    <td><input type="button" value="2" onclick="dis('2')"
                                            onkeydown="myFunction(event)"> </td>
                                    <td><input type="button" value="3" onclick="dis('3')"
                                            onkeydown="myFunction(event)"> </td>
                                    <td><input type="button" value="+" onclick="dis('+')"
                                            onkeydown="myFunction(event)"> </td>
                                </tr>
                                <tr>
                                    <td><input type="button" value="." onclick="dis('.')"
                                            onkeydown="myFunction(event)"> </td>
                                    <td><input type="button" value="0" onclick="dis('0')"
                                            onkeydown="myFunction(event)"> </td>
                                    <td><input type="button" value="=" onclick="solve()"
                                            onkeydown="myFunction(event)"> </td>
                                    <td><input type="button" value="-" onclick="dis('-')"
                                            onkeydown="myFunction(event)"> </td>
                                </tr>
                            </table>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container my-5">
                <h3 class="mb-4">Product Sales Chart</h3>
                <?php
                $start = isset($_GET['start_date']) && $_GET['start_date'] ? $_GET['start_date'] : '';
                $end = isset($_GET['end_date']) && $_GET['end_date'] ? $_GET['end_date'] : '';
                if ($start && $end) {
                    $rangeMsg = 'Showing sales from <strong>' . htmlspecialchars($start) . '</strong> to <strong>' . htmlspecialchars($end) . '</strong>';
                } elseif ($start) {
                    $rangeMsg = 'Showing sales from <strong>' . htmlspecialchars($start) . '</strong> onwards';
                } elseif ($end) {
                    $rangeMsg = 'Showing sales up to <strong>' . htmlspecialchars($end) . '</strong>';
                } else {
                    $rangeMsg = 'Showing sales for <strong>all time</strong>';
                }
                ?>
                <div class="mb-2 text-secondary small"><?php echo $rangeMsg; ?></div>
                <canvas id="productSalesChart" height="100"></canvas>
            </div>

        </div>
    </div> 
</div> 
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<?php $this->load->view('templates/footer'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const labels = <?php echo json_encode(array_column($all_products, 'product_name')); ?>;
        const ids = <?php echo json_encode(array_column($all_products, 'ID')); ?>;
        const salesData = <?php echo json_encode($product_sales); ?>;
        const sales = ids.map(function(id) {
            return salesData[id] ? salesData[id] : 0;
        });

        const ctx = document.getElementById('productSalesChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Sold',
                    data: sales,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Total Items Sold Per Product'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        precision: 0
                    }
                }
            }
        });
    });
</script>