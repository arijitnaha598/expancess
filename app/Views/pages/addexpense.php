<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Daily Expenses</title>

    <link rel="icon" type="image/x-icon" href="<?= base_url('public/assets/icons/expancessfavicon.png'); ?>">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="<?= base_url('public/assets/css/styles.css') ?>" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">

<div id="layoutSidenav_content">
<main>

<div class="container-fluid px-4">

    <h1 class="mt-4">Add Expense</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Expense Management</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-wallet me-1"></i>
            Add New Expense
        </div>

        <div class="card-body">

            <form action="<?= base_url('expense/saveexpense'); ?>" method="POST">

                <div class="row">

                    <!-- Expense Title -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Expense Title<span style="color:red">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="Enter title" required>
                    </div>

                    <!-- Amount -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Amount<span style="color:red">*</span></label>
                        <input type="number" name="amount" class="form-control" placeholder="Enter amount" required>
                    </div>

                    <!-- Category -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category<span style="color:red">*</span></label>
                        <select name="category_id" class="form-select select2" required>
                            <option value="">Select Category</option>
                            <?php foreach($categories as $category): ?>
                                <option value="<?= $category['id']; ?>">
                                    <?= $category['category_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Expense Date -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Expense Date<span style="color:red">*</span></label>
                        <input type="date" name="expense_date" class="form-control" required>
                    </div>

                    <!-- Notes -->
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" rows="4" class="form-control" placeholder="Write notes..."></textarea>
                    </div>

                    <!-- Submit -->
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Expense
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

</div>

</main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('public/assets/js/scripts.js') ?>"></script>

</body>
</html>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Select Category",
        allowClear: true,
        width: '100%'
    });
});
</script>