<!-- Google Fonts: Roboto Condensed -->
<link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:400,700&display=swap" rel="stylesheet">
<?php $this->load->view('templates/header'); ?>

<style>
  body {
    font-family: 'Roboto Condensed', sans-serif;
  }

  p {
    font-family: 'Roboto Condensed', sans-serif;
  }

  .product-card {
    border: none;
    background: transparent;
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.12);
    transition: box-shadow 0.2s, transform 0.2s;
    height: 100%;
    display: flex;
    flex-direction: column;
    margin-bottom: 1.5rem;
    border-radius: 1rem;
    overflow: visible;
    z-index: 1;
  }

  .product-card:hover {
    box-shadow: 0 16px 40px 0 rgba(31, 38, 135, 0.18);
    transform: translateY(-6px) scale(1.03);
  }

  .product-card:hover {
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.13);
  }

  .product-card .card-img-top {
    object-fit: contain;
    width: 100%;
    height: 180px;
    border-radius: 0.5rem 0.5rem 0 0;
    background: #f8f9fa;
  }

  .product-card .product-info {
    flex: 1 1 auto;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    align-items: center;
    padding: 1rem 0.75rem 0.75rem 0.75rem;
    background: none;
    border: none;
  }

  .product-card h6,
  .product-card small {
    text-align: center;
    margin: 0;
    padding: 0;
    width: 100%;
    display: block;
  }

  .product-card h6 {
    text-align: center;
    margin: 0 0 0.25rem 0;
    padding: 0;
    width: 100%;
    display: block;
  }

  .product-card .badge {
    align-self: flex-start;
  }

  .hero-section {
    position: relative;
    height: 50vh;
    background: url('<?php echo base_url('uploads/background4.jpg'); ?>') center center/cover no-repeat;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
  }

  .hero-section::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    width: 100%;
    background-color: rgba(0, 0, 0, 0.3);

    z-index: 1;
  }

  .hero-section h1 {
    position: relative;
    z-index: 2;
    color: white;
    font-family: 'Roboto Condensed', sans-serif;
  }
</style>

<section class="hero-section">
  <h1>PRODUCTS</h1>
</section>
<div class="container my-5">
  <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">

    <?php if (isset($products) && count($products) > 0) {
      foreach ($products as $product) {
    ?>
        <div class="col">
          <div class="card product-card" style="cursor:pointer;" data-bs-toggle="modal" data-bs-target="#productModal<?php echo $product['ID']; ?>">
            <img src="<?php echo base_url('uploads/' . $product['image']); ?>" class="card-img-top" alt="Product">
            <div class="product-info">
              <h6 class="mb-1 text-uppercase">
                <?php echo htmlspecialchars($product['product_name']); ?>
                <?php if (isset($hot_products) && in_array($product['ID'], $hot_products)): ?>
                  <span class="badge bg-danger ms-2">Hot</span>
                <?php endif; ?>
              </h6>
              <small>₱<?php echo number_format($product['price'], 2); ?></small>
              <?php if ($product['quantity'] > 0) { ?>
                <span class="badge bg-success mt-2">Available</span>
              <?php } else { ?>
                <span class="badge bg-secondary mt-2">Not Available</span>
              <?php } ?>
            </div>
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
                    <p><strong>Price:</strong> <span class="text-success fw-bold">₱<?php echo number_format($product['price'], 2); ?></span></p>
                    <p><?php echo !empty($product['details']) ? htmlspecialchars($product['details']) : 'N/A'; ?></p>

                    <?php if ($product['quantity'] > 0) { ?>
                      <form method="post" action="<?php echo site_url('cart/add/' . $product['ID']); ?>" class="add-to-cart-form">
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
      <?php }
    } else { ?>
      <div class="col">
        <div class="alert alert-warning">No products available.</div>
      </div>
    <?php } ?>
    <!-- Add to Cart Confirmation Modal -->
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

<script>
  function showToast(message = 'Success', type = 'success') {
    const toastEl = document.getElementById('cartToast');
    const toastMsg = document.getElementById('cartToastMessage');

    toastEl.classList.remove('bg-success', 'bg-danger');
    toastEl.classList.add(type === 'danger' ? 'bg-danger' : 'bg-success');

    toastMsg.textContent = message;

    const toast = bootstrap.Toast.getOrCreateInstance(toastEl);
    toast.show();
  }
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

      function showRemoveToast(message = 'Item removed from cart.') {
        const toastEl = document.getElementById('removeToast');
        const toastMsg = document.getElementById('removeToastMessage');

        toastMsg.textContent = message;

        const toast = bootstrap.Toast.getOrCreateInstance(toastEl);
        toast.show();
      }
    });
  });
</script>

<?php $this->load->view('templates/footer'); ?>