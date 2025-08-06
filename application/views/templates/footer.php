<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php
if (!isset($is_admin_dashboard)) {
  $CI = &get_instance();
  $uri0 = isset($CI) ? $CI->uri->segment(1) : '';
  $is_admin_dashboard = ($uri0 === 'inventory' || $uri0 === 'admin');
}

if (!$is_admin_dashboard) : ?>
  <!-- Shop Footer -->
  <footer class="bg-dark text-light pt-4 pb-2 mt-5 border-top shadow-sm" style="font-family: 'Roboto Condensed', sans-serif;">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 mb-3 mb-md-0">
          <h5 class="fw-bold mb-2">CRUD Activity</h5>
          <p class="mb-1">Your one-stop shop for the latest and trendiest products. We offer a wide range of items with various sizes and colors to fit your style.</p>
          <p class="mb-0"><i class="bi bi-geo-alt-fill"></i> 123 Main Street, Bacoor City, Cavite Philippines</p>
          <p class="mb-0"><i class="bi bi-telephone-fill"></i> +63 912 345 6789</p>
          <p class="mb-0"><i class="bi bi-envelope-fill"></i> support@crudactivity.shop</p>
        </div>
        <div class="col-md-6 text-md-end">
          <p class="mb-1">&copy; <?php echo date('Y'); ?> CRUD Activity. All rights reserved.</p>
          <div class="d-flex justify-content-md-end gap-2">
            <a href="#" class="text-light text-decoration-none"><i class="bi bi-facebook"></i> Facebook</a>
            <a href="#" class="text-light text-decoration-none"><i class="bi bi-instagram"></i> Instagram</a>
            <a href="#" class="text-light text-decoration-none"><i class="bi bi-twitter-x"></i> Twitter</a>
          </div>
        </div>
      </div>
    </div>
  </footer>
<?php endif; ?>


<script>
  var calculatorModal = document.getElementById('calculatorModal');

  calculatorModal.addEventListener('shown.bs.modal', function() {
    setTimeout(function() {
      document.getElementById('result').focus();
    }, 250);
  });


  const navbar = document.querySelector('.navbar');

  navbar.classList.add('custom-navbar');

  navbar.addEventListener('mouseenter', () => {
    navbar.classList.add('hovered');
  });

  navbar.addEventListener('mouseleave', () => {
    navbar.classList.remove('hovered');
  });

  document.addEventListener('DOMContentLoaded', function() {
    var carousel = document.getElementById('imageSlider');
    var bsCarousel = bootstrap.Carousel.getOrCreateInstance(carousel);

    var indicators = document.querySelectorAll('.gallery-indicator');
    carousel.addEventListener('slid.bs.carousel', function(e) {
      indicators.forEach(function(ind, idx) {
        ind.classList.toggle('active', idx === e.to);
      });
    });

    indicators.forEach(function(ind, idx) {
      ind.addEventListener('click', function() {
        bsCarousel.to(idx);
      });
    });

    var prevBtn = carousel.querySelector('.carousel-control-prev');
    var nextBtn = carousel.querySelector('.carousel-control-next');

    if (prevBtn) {
      prevBtn.addEventListener('click', function() {
        bsCarousel.prev();
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function() {
        bsCarousel.next();
      });
    }

    if (indicators.length) indicators[0].classList.add('active');

  });

  // SCRIPT FOR CALCULATOR
  function dis(val) {
    document.getElementById("result").value += val;
  }

  function backspace() {
    return document.getElementById('result').value = document.getElementById('result').value.slice(0, -1);
  }

  function myFunction(event) {
    const key = event.key;

    if (key === 'Enter') {
      event.preventDefault();
      solve();
    } else if (key === 'Backspace') {
      backspace();
    } else if (key === 'Escape' || key === 'c' || key === 'C') {
      event.preventDefault();
      clr();
    } else if (key === ' ') {
      event.preventDefault();
    } else if (key === '√') {
      event.preventDefault();
      addSqrt();
    } else if ('0123456789+-*/.%()'.includes(key)) {
      // document.getElementById("result").value += key;
      return;
    } else {
      event.preventDefault();
    }
  }

  // let cal = document.getElementById('calcu');
  // cal.onkeyup = function(event) {
  //   if (event.key === 'Enter') {
  //     console.log("Enter");
  //     let x = document.getElementById('result').value;
  //     console.log(x);
  //     solve();
  //   }
  // };



  function solve() {
    let x = document.getElementById('result').value;

    try {

      x = x.replace(/√\(/g, 'Math.sqrt(');
      x = x.replace(/(\d+(\.\d+)?)%(\d+(\.\d+)?)/g, '($1/100)*$3');
      x = x.replace(/(\d+(\.\d+)?)%/g, (_, num) => (parseFloat(num) / 100));

      let y = eval(x);
      document.getElementById('result').value = y;
    } catch (error) {
      document.getElementById('result').value = 'Error';
    }
  }

  function addSqrt() {
    let input = document.getElementById('result');
    let value = input.value.trim();

    if (!value.startsWith('√(')) {
      if (value) {
        input.value = '√(' + value + ')';
      } else {
        input.value = '√()';
      }
    }
  }


  function clr() {
    document.getElementById('result').value = '';
  }



  // JS FOR NOTIF
  // function showToast(message, type = 'success') {
  //     let toastId = type === 'danger' ? 'removeToast' : 'cartToast';
  //     let toastMsgId = type === 'danger' ? 'removeToastMessage' : 'cartToastMessage';
  //     document.getElementById(toastMsgId).textContent = message;
  //     let toastEl = document.getElementById(toastId);
  //     let toast = bootstrap.Toast.getOrCreateInstance(toastEl);
  //     toast.show();
  // }

  // document.querySelectorAll('.add-to-cart-form').forEach(function(form) {
  //     form.addEventListener('submit', function(e) {
  //         e.preventDefault();
  //         if (confirm('Add this item to your cart?')) {
  //             showToast('Item added to cart!', 'success');
  //             setTimeout(() => form.submit(), 800);
  //         }
  //     });
  // });

  // document.addEventListener('click', function(e) {
  //         let btn = e.target;
  //         while (btn && btn !== document && !btn.classList.contains('remove-from-cart')) {
  //             btn = btn.parentElement;
  //         }
  //         if (btn && btn.classList && btn.classList.contains('remove-from-cart')) {
  //             e.preventDefault();
  //             if (confirm('Remove this item from your cart?')) {
  //                 showToast('Item removed from cart!', 'danger');
  //                 var cartModal = document.getElementById('cartModal');
  //                 if (cartModal && typeof bootstrap !== 'undefined') {
  //                     var modalInstance = bootstrap.Modal.getInstance(cartModal) || bootstrap.Modal.getOrCreateInstance(cartModal);
  //                     modalInstance.hide();
  //                 }
  //                 let href = btn.getAttribute('href');
  //                 if (href) {
  //                     setTimeout(() => { window.location.href = href; }, 800);
  //                 } else {
  //                     let form = btn.closest('form');
  //                     if (form) {
  //                         setTimeout(() => form.submit(), 800);
  //                     }
  //                 }
  //             }
  //         }
  //     });
</script>

<?php if ($this->session->flashdata('open_cart')): ?>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      var cartModal = new bootstrap.Modal(document.getElementById('cartModal'));
      cartModal.show();
    });
  </script>
<?php endif; ?>


</body>

</html>