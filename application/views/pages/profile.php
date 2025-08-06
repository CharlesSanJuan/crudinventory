<div class="container mt-5">
  <h2>My Profile</h2>
  <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
  <?php endif; ?>

  <form method="post" action="<?php echo site_url('profile/update'); ?>">
    <div class="row">
      <div class="col-md-6 mb-3">
        <label>First Name</label>
        <input type="text" name="first_name" class="form-control" value="<?php echo $customer->first_name; ?>" required>
      </div>
      <div class="col-md-6 mb-3">
        <label>Last Name</label>
        <input type="text" name="last_name" class="form-control" value="<?php echo $customer->last_name; ?>" required>
      </div>
      <input type="hidden" name="full_name" id="full_name" value="<?php echo trim($customer->first_name . ' ' . $customer->last_name); ?>">
      <div class="col-md-6 mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?php echo $customer->email; ?>">
      </div>
      <div class="col-md-6 mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="<?php echo $customer->phone; ?>">
      </div>
      <div class="col-md-12 mb-3">
        <label>Address</label>
        <textarea name="address" class="form-control"><?php echo $customer->address; ?></textarea>
      </div>
      <div class="col-md-6 mb-3">
        <label>Username</label>
        <input type="text" name="customer_username" class="form-control" value="<?php echo $customer->customer_username; ?>" required>
      </div>
    </div>
    <button type="submit" class="btn btn-primary">Update Profile</button>
  </form>
</div>
