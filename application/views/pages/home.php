<style>
    h5,
    p {
        font-family: 'Roboto Condensed', sans-serif;
    }

    .custom-btn {
        padding: 10px 20px;
        border: 2px solid white;
        background-color: transparent;
        color: white;
        font-family: 'Roboto Condensed', sans-serif;
        font-weight: bold;
        text-decoration: none;
        transition: all 0.3s ease;
        border-radius: 0;
    }

    .custom-btn:hover {
        background-color: rgba(255, 255, 255, 0.2);
        color: #fff;
        transform: scale(1.05);
    }
</style>


<main>
    <!-- -------------------------------------------SECTION 1------------------------------------------- -->
    <section style="height:100vh; background:url('<?php echo base_url('uploads/background7.avif'); ?>') center center/cover no-repeat; display:flex; align-items:center; justify-content:center;">
        <a href="<?php echo site_url('shop'); ?>" class="custom-btn"
            style="text-decoration: none; font-family: 'Roboto Condensed', sans-serif; font-weight: bold;">
            GET STARTED
        </a>
    </section>


    <!-- -------------------------------------------SECTION 2------------------------------------------- -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Products</h2>
            <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php
                    if (isset($products) && count($products) > 0):
                        $chunks = array_chunk($products, 5);
                        foreach ($chunks as $i => $group):
                    ?>
                            <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>">
                                <div class="row justify-content-center">
                                    <?php foreach ($group as $product): ?>
                                        <div class="col-md-2 d-flex">
                                            <div class="card mb-2 w-100 d-flex flex-column align-items-stretch product-card-hover" style="height: 300px; background: transparent; border: none; box-shadow: none; cursor:pointer;" data-bs-toggle="modal" data-bs-target="#productModal<?php echo $product['ID']; ?>">
                                                <img src="<?php echo base_url('uploads/' . $product['image']); ?>" alt="Product Image" style="display: block; margin: 0 auto; max-height: 160px; max-width: 100%; object-fit: contain; background: none; box-shadow: none;">
                                                <div class="card-body text-center p-2" style="padding-bottom: 0.5rem !important;">
                                                    <h5 class="card-title mb-1" style="min-height: 32px; font-size: 0.9rem; display: flex; align-items: center; justify-content: center; text-transform: uppercase; font-weight: 0.8rem;">
                                                        <?php echo htmlspecialchars($product['product_name']); ?>
                                                        <?php if (isset($hot_products) && in_array($product['ID'], $hot_products)): ?>
                                                            <span class="badge bg-danger ms-2">Hot</span>
                                                        <?php endif; ?>
                                                    </h5>
                                                    <p class="card-text mb-0" style="font-size: 0.7rem;">&#8369;<?php echo $product['price']; ?></p>
                                                </div>
                                            </div>

                                            <!-- Product Modal -->
                                            <div class="modal fade" id="productModal<?php echo $product['ID']; ?>" tabindex="-1" aria-labelledby="productModalLabel<?php echo $product['ID']; ?>" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                                    <div class="modal-content rounded-4 shadow">
                                                        <div class="modal-header border-0">
                                                            <h5 class="modal-title text-uppercase fw-bold" id="productModalLabel<?php echo $product['ID']; ?>">
                                                                <?php echo htmlspecialchars($product['product_name']); ?>
                                                            </h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>

                                                        <div class="modal-body p-4">
                                                            <div class="row">
                                                                <!-- Product Image -->
                                                                <div class="col-md-5 text-center mb-3 mb-md-0">
                                                                    <img src="<?php echo base_url('uploads/' . $product['image']); ?>" alt="Product Image" class="img-fluid rounded shadow-sm" style="max-height: 300px; object-fit: contain;">
                                                                </div>

                                                                <!-- Product Info -->
                                                                <div class="col-md-7">
                                                                    <p><strong>Price:</strong> <span class="text-success fw-bold">&#8369;<?php echo number_format($product['price'], 2); ?></span></p>
                                                                    <p><?php echo !empty($product['details']) ? htmlspecialchars($product['details']) : 'N/A'; ?></p>

                                                                    <?php if ($product['quantity'] > 0) { ?>
                                                                        <form method="post" action="<?php echo site_url('cart/add/' . $product['ID']); ?>">
                                                                            <!-- Color Options -->
                                                                            <div class="mb-3">
                                                                                <label class="form-label fw-semibold">Color:</label><br>
                                                                                <?php
                                                                                $colors = [];
                                                                                if (!empty($product['color_qty'])) {
                                                                                    $decoded = json_decode($product['color_qty'], true);
                                                                                    if (is_array($decoded)) {
                                                                                        foreach ($decoded as $color => $qty) {
                                                                                            if ($qty > 0) $colors[] = trim($color);
                                                                                        }
                                                                                    }
                                                                                }
                                                                                if (!empty($colors)) {
                                                                                    foreach ($colors as $i => $color) {
                                                                                        echo '<input type="radio" class="btn-check" name="color" id="color' . $product['ID'] . '_' . $i . '" value="' . htmlspecialchars($color) . '" ' . ($i == 0 ? 'checked' : '') . '>';
                                                                                        echo '<label class="btn btn-outline-primary btn-sm me-1 mb-1" for="color' . $product['ID'] . '_' . $i . '">' . htmlspecialchars($color) . '</label>';
                                                                                    }
                                                                                } else {
                                                                                    echo '<span class="text-muted">N/A</span>';
                                                                                }
                                                                                ?>
                                                                            </div>

                                                                            <!-- Size Options -->
                                                                            <div class="mb-3">
                                                                                <label class="form-label fw-semibold">Size:</label><br>
                                                                                <?php
                                                                                $sizes = [];
                                                                                if (!empty($product['size_qty'])) {
                                                                                    $decoded = json_decode($product['size_qty'], true);
                                                                                    if (is_array($decoded)) {
                                                                                        foreach ($decoded as $size => $qty) {
                                                                                            if ($qty > 0) $sizes[] = strtoupper(trim($size));
                                                                                        }
                                                                                    }
                                                                                }
                                                                                if (!empty($sizes)) {
                                                                                    foreach ($sizes as $i => $size) {
                                                                                        echo '<input type="radio" class="btn-check" name="size" id="size' . $product['ID'] . '_' . $i . '" value="' . htmlspecialchars($size) . '" ' . ($i == 0 ? 'checked' : '') . '>';
                                                                                        echo '<label class="btn btn-outline-secondary btn-sm me-1 mb-1" for="size' . $product['ID'] . '_' . $i . '">' . htmlspecialchars($size) . '</label>';
                                                                                    }
                                                                                } else {
                                                                                    echo '<span class="text-muted">N/A</span>';
                                                                                }
                                                                                ?>
                                                                            </div>

                                                                            <!-- Quantity -->
                                                                            <div class="mb-3">
                                                                                <label for="quantity<?php echo $product['ID']; ?>" class="form-label fw-semibold">Quantity</label>
                                                                                <input type="number" name="quantity" id="quantity<?php echo $product['ID']; ?>" class="form-control form-control-sm w-50" value="1" min="1">
                                                                            </div>

                                                                            <button type="submit" class="btn btn-success w-100 mt-2">Add to Cart</button>
                                                                        </form>
                                                                    <?php } else { ?>
                                                                        <span class="badge bg-secondary">Not Available</span>
                                                                    <?php } ?>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer border-0 justify-content-between">
                                                            <small class="text-muted">Product ID: <?php echo $product['ID']; ?></small>
                                                            <button type="button" class="btn btn-outline-dark btn-sm" data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach;
                    else: ?>
                        <div class="carousel-item active">
                            <div class="d-flex justify-content-center">
                                <div class="card" style="width: 18rem;">
                                    <div class="card-body">
                                        <h5 class="card-title">No products available</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon custom-arrow" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon custom-arrow" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        <!-- -------------------------------------------ADD TO CART MODAL------------------------------------------- -->
        <div class="modal fade" id="addToCartModal" tabindex="-1" aria-labelledby="addToCartModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow rounded-4">
                    <div class="modal-header border-0">
                        <h5 class="modal-title" id="addToCartModalLabel">Confirm Add to Cart</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <p>Are you sure you want to add this item to your cart?</p>
                    </div>
                    <div class="modal-footer border-0 justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success" id="confirmAddToCart">Yes, Add</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- -------------------------------------------SECTION 3------------------------------------------- -->
    <section class="py-5">
        <div class="container position-relative">
            <h2 class="text-center mb-4">Gallery</h2>
            <div id="imageSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                <div class="carousel-indicators z-5">
                    <button type="button" data-bs-target="#imageSlider" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#imageSlider" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    <button type="button" data-bs-target="#imageSlider" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    <button type="button" data-bs-target="#imageSlider" data-bs-slide-to="3" aria-label="Slide 4"></button>
                    <button type="button" data-bs-target="#imageSlider" data-bs-slide-to="4" aria-label="Slide 5"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="row g-2">
                            <div class="col-12 col-md-6">
                                <img src="<?php echo base_url('uploads/aiah1.jpg'); ?>" class="d-block w-100 rounded" alt="Image 1">
                            </div>
                            <div class="d-none d-md-block col-md-6">
                                <img src="<?php echo base_url('uploads/aiah1.jpg'); ?>" class="d-block w-100 rounded" alt="Image 1">
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row g-2">
                            <div class="col-12 col-md-6">
                                <img src="<?php echo base_url('uploads/aiah2.jpg'); ?>" class="d-block w-100 rounded" alt="Image 2">
                            </div>
                            <div class="d-none d-md-block col-md-6">
                                <img src="<?php echo base_url('uploads/aiah2.jpg'); ?>" class="d-block w-100 rounded" alt="Image 2">
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row g-2">
                            <div class="col-12 col-md-6">
                                <img src="<?php echo base_url('uploads/mikha1.jpg'); ?>" class="d-block w-100 rounded" alt="Image 3">
                            </div>
                            <div class="d-none d-md-block col-md-6">
                                <img src="<?php echo base_url('uploads/mikha1.jpg'); ?>" class="d-block w-100 rounded" alt="Image 3">
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row g-2">
                            <div class="col-12 col-md-6">
                                <img src="<?php echo base_url('uploads/mikha2.jpg'); ?>" class="d-block w-100 rounded" alt="Image 4">
                            </div>
                            <div class="d-none d-md-block col-md-6">
                                <img src="<?php echo base_url('uploads/mikha2.jpg'); ?>" class="d-block w-100 rounded" alt="Image 4">
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row g-2">
                            <div class="col-12 col-md-6">
                                <img src="<?php echo base_url('uploads/mikha3.jpg'); ?>" class="d-block w-100 rounded" alt="Image 5">
                            </div>
                            <div class="d-none d-md-block col-md-6">
                                <img src="<?php echo base_url('uploads/mikha3.jpg'); ?>" class="d-block w-100 rounded" alt="Image 5">
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#imageSlider" data-bs-slide="prev" style="width:48px;height:48px;top:50%;transform:translateY(-50%);">
                    <span class="carousel-control-prev-icon" aria-hidden="true" style="background-color:#fff;border-radius:50%;box-shadow:0 2px 8px rgba(0,0,0,0.1);border:1px solid #ddd;"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#imageSlider" data-bs-slide="next" style="width:48px;height:48px;top:50%;transform:translateY(-50%);">
                    <span class="carousel-control-next-icon" aria-hidden="true" style="background-color:#fff;border-radius:50%;box-shadow:0 2px 8px rgba(0,0,0,0.1);border:1px solid #ddd;"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 1080">
            <div id="cartToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body" id="cartToastMessage">
                        Item added to cart.
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
            <div id="removeToast" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body" id="removeToastMessage">
                        Item removed from cart.
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>
    </section>
    <script src="<?php echo base_url('assets/js/gallery.js'); ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let pendingAddToCartForm = null;
            document.querySelectorAll('form[action*="cart/add/"]').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    pendingAddToCartForm = form;
                    var addModal = new bootstrap.Modal(document.getElementById('addToCartModal'));
                    addModal.show();
                });
            });
            
            document.getElementById('confirmAddToCart').addEventListener('click', function() {
                if (pendingAddToCartForm) {
                    showToast('Item added to cart!', 'success');
                    setTimeout(() => {
                        pendingAddToCartForm.submit();
                        pendingAddToCartForm = null;
                        var addModalEl = document.getElementById('addToCartModal');
                        var addModal = bootstrap.Modal.getInstance(addModalEl);
                        addModal.hide();
                    }, 800);
                }
            });
        function showToast(message, type = 'success') {
            let toastId = type === 'danger' ? 'removeToast' : 'cartToast';
            let toastMsgId = type === 'danger' ? 'removeToastMessage' : 'cartToastMessage';
            document.getElementById(toastMsgId).textContent = message;
            let toastEl = document.getElementById(toastId);
            let toast = bootstrap.Toast.getOrCreateInstance(toastEl);
            toast.show();
        }
            var gallery = document.getElementById('imageSlider');
            if (gallery && typeof bootstrap !== 'undefined') {
                var carousel = bootstrap.Carousel.getOrCreateInstance(gallery, {
                    interval: 3000,
                    ride: 'carousel'
                });
            }


        });
        
    </script>


    </script>
</main>