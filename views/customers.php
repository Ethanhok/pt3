<?php ob_start(); ?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Customers</h2>
        <p class="text-muted mb-0">Manage and track all your customers</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-person-add text-primary me-2"></i>
                    Customer Form
                </h5>
                <p class="text-muted small mb-0">Fill in the details of a customer</p>
            </div>
        </div>

       <?php if(isset($acustomer)): ?>
            <form action="<?= BASE_URL ?>customercontroller/update" method="post" class="needs-validation" novalidate>
        <?php else: ?>
            <form action="<?= BASE_URL ?>customercontroller/save" method="post" class="needs-validation" novalidate>
        <?php endif; ?>

            <div class="row g-3 mb-3">
                <div class="col">
                    <label class="form-label">Customer ID *</label>
                    <input 
                        type="text" 
                        name="fld_customer_num" 
                        id="customer_num" 
                        class="form-control" 
                        placeholder="Enter Customer ID"
                        value="<?= isset($acustomer) ? $acustomer['fld_customer_num'] : '' ?>"
                        <?php if(isset($acustomer)) echo " readonly"; ?>
                        required
                     >
                        <div class="invalid-feedback">
                        Please enter the Customer ID.
                        </div>
                   
                </div>
                <div class="col">
                    <label class="form-label">Name *</label>
                    <input 
                        type="text" 
                        name="fld_customer_name" 
                        id="customer_name" 
                        class="form-control" 
                        placeholder="Enter Customer Name"
                        value="<?= isset($acustomer) ? $acustomer['fld_customer_name'] : '' ?>"
                        required
                    >
                    <div class="invalid-feedback">
                        Please enter the Customer Name.
                    </div>
                </div>

                <div class="col">
                    <label class="form-label">Gender *</label>
                    <select name="fld_customer_gender" id="customer_gender" class="form-control" required>
                        <option value="">Select Gender</option>
                        <option value="Male" <?= (isset($acustomer) && $acustomer['fld_customer_gender'] == 'Male') ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= (isset($acustomer) && $acustomer['fld_customer_gender'] == 'Female') ? 'selected' : '' ?>>Female</option>
                    </select>
                    <div class="invalid-feedback">
                        Please select a gender.
                    </div>
                </div>

                <div class="col">
                    <label class="form-label">Phone Number *</label>
                    <input 
                        type="text" 
                        name="fld_customer_phone" 
                        id="customer_phone" 
                        class="form-control" 
                        placeholder="Enter Phone Number"
                        value="<?= isset($acustomer) ? $acustomer['fld_customer_phone'] : '' ?>"
                        required
                    >
                    <div class="invalid-feedback">
                        Please enter the Phone Number.
                    </div>
                </div>

            </div>

            <div class="col">
                    <label class="form-label">Register Date *</label>
                    <input 
                        type="date" 
                        name="fld_register_date" 
                        id="register_date" 
                        class="form-control"
                        value="<?= isset($acustomer) ? $acustomer['fld_register_date'] : '' ?>"
                        required
                    >
                    <div class="invalid-feedback">
                        Please select a register date.
                    </div>
                </div>
                
            <?php if(isset($acustomer)): ?>
                <button type="submit" class="btn btn-warning text-dark"><i class="bi bi-pencil-square me-1"></i> Update</button>
            <?php else: ?>
                <button type="submit" class="btn btn-primary"><i class="bi bi-plus-square me-1"></i> Create</button>
            <?php endif; ?>
            <button type="reset" class="btn btn-secondary"><i class="bi bi-arrow-counterclockwise me-1"></i> Clear</button>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Customer List
                </h5>
                <p class="text-muted small mb-0">View and manage all customers</p>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>Customer ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Register Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($customers)): ?>
                        <?php foreach ($customers as $cust): ?>
                            <tr>
                                <td><?= htmlspecialchars($cust['fld_customer_num']) ?></td>
                                <td><?= htmlspecialchars($cust['fld_customer_name']) ?></td>
                                <td><?= htmlspecialchars($cust['fld_customer_gender']) ?></td>
                                <td><?= htmlspecialchars($cust['fld_customer_phone']) ?></td>
                                <td><?= htmlspecialchars($cust['fld_register_date']) ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>customercontroller/edit/<?= $cust['fld_customer_num'] ?>" class="btn btn-warning btn-sm text-dark">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>customercontroller/delete/<?= $cust['fld_customer_num'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No customers found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php

if (!empty($flash)): ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="customerToast" class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toastEl = document.getElementById('customerToast');
    if (toastEl) {
        const toast = new bootstrap.Toast(toastEl, {
            autohide: true,
            delay: 4000
        });
        toast.show();
    }
});
</script>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
