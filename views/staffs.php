<?php ob_start(); ?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Staffs</h2>
        <p class="text-muted mb-0">Manage and track all your staff members</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-person-badge text-primary me-2"></i>
                    <?= isset($staff) ? "Edit Staff" : "Staff Form" ?>
                </h5>
                <p class="text-muted small mb-0">Fill in the details of a staff member</p>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">Required fields</span>
            </div>
        </div>

       <form method="post" action="<?= BASE_URL ?>staffcontroller/save" class="needs-validation" novalidate>
            <div class="row g-3 mb-4">
                <div class="col">
                    <label class="form-label">Staff ID *</label>
                    <input type="text" name="fld_staff_num" id="fld_staff_num" class="form-control" placeholder="Enter Staff ID"
                           value="<?= @$staff['fld_staff_num'] ?>"
                           <?= isset($staff) ? "readonly" : "" ?> required>
                    <div class="invalid-feedback">
                        Please enter the Staff ID.
                    </div>
                </div>
               <div class="col">
                    <label class="form-label">Name *</label>
                    <input type="text" name="fld_staff_name" id="fld_staff_name" class="form-control" placeholder="Enter Staff Name"
                           value="<?= @$staff['fld_staff_name'] ?>" required>
                    <div class="invalid-feedback">
                        Please enter the Staff Name.
                    </div>
                </div>
                <div class="col">
                    <label class="form-label">Phone Number *</label>
                    <input type="text" name="fld_staff_phone" id="fld_staff_phone" class="form-control" placeholder="Enter Phone Number"
                           value="<?= @$staff['fld_staff_phone'] ?>" required>
                    <div class="invalid-feedback">
                        Please enter the Phone Number.
                    </div>
                </div>
                <div class="col">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="fld_staff_email" id="fld_staff_email" class="form-control" placeholder="Enter Email Address"
                           value="<?= @$staff['fld_staff_email'] ?>" required>
                    <div class="invalid-feedback">
                        Please enter a valid Email Address.
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-<?= isset($staff) ? "arrow-clockwise" : "plus-square" ?> me-1"></i>
                <?= isset($staff) ? "Update" : "Create" ?>
            </button>
            <?php if (isset($staff)): ?>
                <a href="<?= BASE_URL ?>staffcontroller" class="btn btn-secondary">Cancel</a>
            <?php else: ?>
                <button type="reset" class="btn btn-secondary"><i class="bi bi-arrow-counterclockwise me-1"></i> Clear</button>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Staff List
                </h5>
                <p class="text-muted small mb-0">View and manage all staff members</p>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">Total: <?= count($staffs) ?> Items</span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>Staff ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($staffs)): ?>
                        <tr>
                            <td colspan="5" class="text-center">No staff members found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($staffs as $s): ?>
                            <tr>
                                <td><?= $s['fld_staff_num'] ?></td>
                                <td><?= $s['fld_staff_name'] ?></td>
                                <td><?= $s['fld_staff_phone'] ?></td>
                                <td><?= $s['fld_staff_email'] ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>staffcontroller/edit/<?= $s['fld_staff_num'] ?>" class="btn btn-warning btn-sm text-dark">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>staffcontroller/delete/<?= $s['fld_staff_num'] ?>"
                                       class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this staff?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (!empty($flash)): ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="staffToast" class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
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
    const toastEl = document.getElementById('staffToast');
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
