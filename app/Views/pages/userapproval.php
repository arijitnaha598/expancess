<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Daily Expenses</title>
        <link rel="icon" type="image/x-icon" href="<?= base_url('public/assets/icons/expancessfavicon.png'); ?>">
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="<?= base_url('public/assets/css/styles.css') ?>" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
    
        
            <div id="layoutSidenav_content">
                <main>
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Users Approval for Login
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>payment_image</th>
                                            <th>transaction_number</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>

<?php foreach($userdata as $row){ ?>

<tr>
    <td><?= $row['fullname']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><img src="<?= base_url('public/assets/payment/'.$row['payment_image']); ?>" width="80"></td>
    <td><?= $row['transaction_number']; ?></td>
    <td><?= $row['status']; ?></td>

    <td>
        <a href="<?= base_url('admin/approveuserforlogin/'.$row['user_id']); ?>" class="btn btn-success btn-sm">
            Approve
        </a>

        <a href="<?= base_url('admin/userapprovereject/'.$row['user_id']); ?>" class="btn btn-danger btn-sm">
            Reject
        </a>
    </td>
</tr>

<?php } ?>

</tbody>
                                </table>
                            </div>
                        </div>
                </main>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="<?php echo base_url('public/assets/js/scripts.js') ?>"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="<?php echo base_url('public/assets/assets/demo/chart-area-demo.js') ?>"></script>
        <script src="<?php echo base_url('public/assets/assets/demo/chart-bar-demo.js') ?>"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="<?php echo base_url('public/assets/js/datatables-simple-demo.js') ?>"></script>
    </body>
</html>
