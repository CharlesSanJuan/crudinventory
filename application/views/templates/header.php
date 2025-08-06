 <!DOCTYPE html>
 <html lang="en">

 <head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
   <link href="https://bootswatch.com/5/litera/bootstrap.min.css" rel="stylesheet">
   <title>Document</title>

   <!-- Bootstrap 5 JS Bundle -->
   <style>
     /* NAVBAR */
     .navbar-action-link {
       text-decoration: none;
       font-family: 'Roboto Condensed', sans-serif;
       color: #000;
       background: none;
       border: none;
       font-weight: 400;
       position: relative;
       padding: 8px 0;
       transition: all 0.3s ease;
       font-size: 13px;

     }

     .navbar-action-link:after {
       content: '';
       position: absolute;
       left: 0;
       bottom: 0;
       width: 0%;
       height: 2px;
       background-color: currentColor;
       transition: width 0.3s ease;
     }

     .navbar-action-link:hover::after {
       width: 50%;
     }

     .cart-btn {
       position: relative;
       font-size: 1.4rem;
       color: #198754;
       /* Bootstrap's success color */
       text-decoration: none;
     }

     .cart-btn .badge {
       position: absolute;
       top: -5px;
       right: -10px;
       font-size: 0.65rem;
     }


     /* SECTION 3 CSS */

     .slider-dots {
       display: flex;
       justify-content: center;
       margin-top: 15px;
       gap: 8px;
     }

     .dot {
       width: 12px;
       height: 12px;
       border-radius: 50%;
       background-color: #ccc;
       position: relative;
     }

     .dot.loading::before {
       content: '';
       position: absolute;
       top: -3px;
       left: -3px;
       width: 18px;
       height: 18px;
       border: 2px solid #007bff;
       border-top: transparent;
       border-radius: 50%;
       animation: spin 5s linear infinite;
     }

     @keyframes spin {
       from {
         transform: rotate(0deg);
       }

       to {
         transform: rotate(360deg);
       }
     }

     /* SHOP CSS */
     .product-card {
       position: relative;
       overflow: hidden;
       transition: transform 0.3s ease;
     }

     .product-card img {
       width: 100%;
       height: auto;
       object-fit: cover;
     }

     .product-info {
       padding: 15px;
       text-align: center;
     }

     .hover-overlay {
       position: absolute;
       inset: 0;
       background-color: rgba(0, 0, 0, 0.6);
       opacity: 0;
       display: flex;
       justify-content: center;
       align-items: center;
       transition: opacity 0.3s ease;
     }

     .product-card:hover .hover-overlay {
       opacity: 1;
     }

     .hover-overlay button {
       background-color: #fff;
       border: none;
       padding: 10px 20px;
       font-weight: bold;
       border-radius: 4px;
       color: #000;
     }

     .cart-modal-content {
       min-width: 400px;
       max-width: 500px;
       border-radius: 0;
     }

     .cart-empty {
       display: flex;
       flex-direction: column;
       align-items: center;
       justify-content: center;
       min-height: 300px;
     }

     .custom-square-btn {
       background-color: transparent;
       border: 2px solid white;
       color: black;
       font-weight: bold;
     }

     .custom-square-btn:hover {
       background-color: black;
       color: white;
     }
   </style>
 </head>

 <body>

   <nav class="navbar navbar-expand-lg bg-light" data-bs-theme="light">
     <div class="container">
       <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor03" aria-controls="navbarColor03" aria-expanded="false" aria-label="Toggle navigation">
         <span class="navbar-toggler-icon"></span>
       </button>
       
       <div class="collapse navbar-collapse" id="navbarColor03">
         <ul class="navbar-nav me-auto gap-2">
           <li class="nav-item">
             <a class="navbar-action-link px-2" href="home">HOME
               <span class="visually-hidden">(current)</span>
             </a>
           </li>
           <li class="nav-item">
             <a class="navbar-action-link px-2" href="shop">SHOP</a>
           </li>
         </ul>
         <div class="d-flex align-items-center gap-2">
           <a href="#" class="cart-btn" data-bs-toggle="modal" data-bs-target="#cartModal">
             🛒
             <?php
              $cart_count = 0;
              if ($this->session->userdata('customer_id')) {
                $cart = $this->Cart_model->get_cart($this->session->userdata('customer_id'));
                foreach ($cart as $item) {
                  $cart_count += $item['quantity'];
                }
              }
              ?>
             <span class="badge rounded-pill bg-danger">
               <?php echo $cart_count; ?>
             </span>
             <span class="visually-hidden">items in cart</span>

           </a>

           <!-- Cart Modal -->
           <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
             <div class="modal-dialog modal-dialog-end">
               <div class="modal-content cart-modal-content">
                 <div class="modal-header border-0">
                   <h5 class="modal-title fw-bold" id="cartModalLabel">CART</h5>
                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                 </div>
                 <div class="modal-body text-center">
                   <?php if ($this->session->userdata('customer_id')): ?>
                     <?php $cart = $this->Cart_model->get_cart($this->session->userdata('customer_id')); ?>
                     <?php if (!empty($cart)): ?>
                       <ul class="list-group mb-3">
                         <?php foreach ($cart as $item): ?>
                           <li class="list-group-item d-flex justify-content-between align-items-center">
                             <img src="<?php echo base_url('uploads/' . $item['image']); ?>" width="40">
                             <span><?php echo htmlspecialchars($item['product_name']); ?></span>
                             <span class="badge bg-primary rounded-pill"><?php echo $item['quantity']; ?></span>
                             <span>₱<?php echo number_format($item['price'], 2); ?></span>
                             <a href="<?= site_url('cart/remove/' . $item['product_id'] . '/' . urlencode($item['size'] ?? '') . '/' . urlencode($item['color'] ?? '')) ?>" class="btn btn-outline-danger remove-from-cart">Remove</a>


                           </li>
                         <?php endforeach; ?>
                       </ul>
                       <a href="<?php echo site_url('cart/checkout'); ?>" class="btn btn-success w-100">Checkout</a>
                     <?php else: ?>
                       <div class="cart-empty">

                         <svg width="80" height="80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                           <circle cx="12" cy="12" r="10" stroke="#222" />
                           <path d="M8 12h8M12 8v8" stroke="#222" />
                           <rect x="7" y="10" width="10" height="7" rx="2" stroke="#222" />
                         </svg>
                         <p class="mt-3 mb-2">Your cart is currently empty.</p>
                         <a href="<?php echo site_url('shop'); ?>" class="btn btn-dark fw-bold">START SHOPPING</a>
                       </div>
                     <?php endif; ?>
                   <?php else: ?>
                     <div class="cart-empty">
                       <svg width="80" height="80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                         <circle cx="12" cy="12" r="10" stroke="#222" />
                         <path d="M8 12h8M12 8v8" stroke="#222" />
                         <rect x="7" y="10" width="10" height="7" rx="2" stroke="#222" />
                       </svg>
                       <p class="mt-3 mb-2">Please log in to view your cart.</p>
                       <a href="<?php echo site_url('auth/login'); ?>" class="btn btn-dark fw-bold">LOGIN</a>
                     </div>
                   <?php endif; ?>
                 </div>
               </div>
             </div>
           </div>
           <div class="d-flex align-items-center gap-2">
             <?php if ($this->session->userdata('customer_id')): ?>
               <a href="<?php echo site_url('profile'); ?>" class="navbar-action-link">PROFILE</a>
               <a href="#" class="navbar-action-link" data-bs-toggle="modal" data-bs-target="#logoutModal">LOGOUT</a>
               <!-- Logout Confirmation Modal -->
               <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
                 <div class="modal-dialog modal-dialog-centered">
                   <div class="modal-content">
                     <div class="modal-header">
                       <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                       <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                     </div>
                     <div class="modal-body">
                       Are you sure you want to log out?
                     </div>
                     <div class="modal-footer">
                       <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                       <a href="<?php echo site_url('auth/logout'); ?>" class="btn btn-danger">Logout</a>
                     </div>
                   </div>
                 </div>
               </div>
             <?php else: ?>
               <a href="<?php echo site_url('auth/login'); ?>" class="navbar-action-link">LOGIN</a>
               <a href="<?php echo site_url('auth/signup'); ?>" class="navbar-action-link">SIGN UP</a>
             <?php endif; ?>
           </div>
         </div>
       </div>
     </div>
   </nav>

   <!-- Remove from Cart Confirmation Modal -->
   <div class="modal fade" id="removeFromCartModal" tabindex="-1" aria-labelledby="removeFromCartLabel" aria-hidden="true">
     <div class="modal-dialog modal-dialog-centered">
       <div class="modal-content shadow rounded-4 border-danger">
         <div class="modal-header bg-danger text-white">
           <h5 class="modal-title" id="removeFromCartLabel">Remove Item</h5>
           <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body text-center">
           Are you sure you want to remove this item from your cart?
         </div>
         <div class="modal-footer justify-content-between border-0">
           <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
           <button type="button" class="btn btn-danger" id="confirmRemoveBtn">Yes, Remove</button>
         </div>
       </div>
     </div>
   </div>

   <script>
     let pendingRemoveFromCartBtn = null;
     document.addEventListener('click', function(e) {
       let btn = e.target;
       while (btn && btn !== document && !btn.classList.contains('remove-from-cart')) {
         btn = btn.parentElement;
       }

       if (btn && btn.classList.contains('remove-from-cart')) {
         e.preventDefault();
         pendingRemoveFromCartBtn = btn;

         const removeModal = new bootstrap.Modal(document.getElementById('removeFromCartModal'));
         removeModal.show();
       }
     });

     document.getElementById('confirmRemoveBtn').addEventListener('click', function() {
       if (pendingRemoveFromCartBtn) {
         const toastEl = document.getElementById('removeToast');
         const toast = new bootstrap.Toast(toastEl);
         toast.show();

         const cartModalEl = document.getElementById('cartModal');
         if (cartModalEl && bootstrap?.Modal) {
           const cartModalInstance = bootstrap.Modal.getInstance(cartModalEl) || bootstrap.Modal.getOrCreateInstance(cartModalEl);
           cartModalInstance.hide();
         }

         const href = pendingRemoveFromCartBtn.getAttribute('href');
         const form = pendingRemoveFromCartBtn.closest('form');

         setTimeout(() => {
           if (href) {
             window.location.href = href;
           } else if (form) {
             form.submit();
           }

           setTimeout(() => {
             window.location.reload();
           }, 1200);
         }, 800);

         const removeModalEl = document.getElementById('removeFromCartModal');
         const removeModalInstance = bootstrap.Modal.getInstance(removeModalEl);
         if (removeModalInstance) {
           removeModalInstance.hide();
         }

         pendingRemoveFromCartBtn = null;
       }
     });
   </script>