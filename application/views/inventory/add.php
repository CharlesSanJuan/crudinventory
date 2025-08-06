<link href="https://bootswatch.com/5/litera/bootstrap.min.css" rel="stylesheet">
<?php $this->load->view('admin/sidebar'); ?>
<div class="container mt-4 flex grow-1 p-4">
    <h2>Add Product</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="product_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Min Threshold</label>
            <input type="number" name="min_threshold" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Product Image</label>
            <input type="file" name="image" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Add</button>
        <a href="<?php echo site_url('inventory'); ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<!-- Toast Notification -->
<?php if ($this->session->flashdata('success')): ?>
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1080">
  <div id="addToast" class="toast align-items-center text-white bg-success border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        <?php echo $this->session->flashdata('success'); ?>
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    var toastEl = document.getElementById('addToast');
    if (toastEl && typeof bootstrap !== 'undefined') {
      var toast = bootstrap.Toast.getOrCreateInstance(toastEl);
      toast.show();
    }
  });
</script>
<?php endif; ?>
<?php $this->load->view('templates/footer'); ?>
