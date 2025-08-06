<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">


<style>
    nav .nav-link {
        color: #333;
        transition: all 0.2s ease-in-out;
    }

    nav .nav-link:hover {
        color: #0d6efd;
        background-color: #f8f9fa;
    }

    nav .nav-link.active {
        background-color: #e9ecef;
        border-left: 3px solid #0d6efd;
    }
</style>
<!-- ------------------------- SIDEBAR ------------------------- -->
<div class="d-flex" style="min-height: 100vh;">

    <nav class="bg-light border-end p-3" style="width: 240px;">
        <h4 class="mb-4">Dashboard</h4>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo (uri_string() == 'inventory') ? 'active fw-bold' : ''; ?>" href="<?php echo site_url('inventory'); ?>">
                    <i class="bi bi-box-seam me-2"></i>Inventory
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo (uri_string() == 'inventory/add') ? 'active fw-bold' : ''; ?>" href="<?php echo site_url('inventory/add'); ?>">
                    <i class="bi bi-plus-square me-2"></i>Add Product
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo (uri_string() == 'admin/orders') ? 'active fw-bold' : ''; ?>" href="<?php echo site_url('admin/orders'); ?>">
                    <i class="bi bi-receipt me-2"></i>View All Orders
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                </a>
            </li>
        </ul>
    </nav>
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