<?php
require_once __DIR__ . '/security.php';
include('includes/header.php');
include('includes/navbar.php');
?>

  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
  </div>
<?php $flags = require __DIR__ . '/../includes/flags.php'; ?>
<div class="alert alert-info">Staff note: <?= e($flags['c6']) ?></div>
<!-- Begin Page Content -->
<div class="container-fluid">

  <!-- Content Row -->
  <div class="row">


    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Accounts</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">
                
                <?php              

              
                $row =$conn->query('SELECT COUNT(*) FROM admins')->fetchColumn();
                echo'<h3>Admins: '.$row.' </h3>';
               
              
                $row =$conn->query('SELECT COUNT(*) FROM data')->fetchColumn();
                echo'<h3>Members: '.$row.' </h3>';



                ?>


              </div>
            </div>
            <div class="col-auto">
            </div>
          </div>
        </div>
      </div>
    </div>


      <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-info shadow h-100 py-2">
        <div class="card-body">
          <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Products</div>
          <div class="h5 mb-0 font-weight-bold text-gray-800"><?= e($conn->query('SELECT COUNT(*) FROM products')->fetchColumn()) ?></div>
        </div>
      </div>
    </div>


    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-warning shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Orders</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800"><?= e($conn->query("SELECT COUNT(*) FROM `order` WHERE payment_status = 'Pending'")->fetchColumn()) ?></div>
            </div>
            <div class="col-auto">
              <i class="fas fa-comments fa-2x text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php
  include('includes/scripts.php');
  include('includes/footer.php');
  ?>