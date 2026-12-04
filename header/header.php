
<header id="header">
    <nav class="topnav">
      <ul>
        <li> <a href="home.php">Home</a> </li>
      </ul>
      <ul class="name">
        <li>
          <div class="dd">
            <button class="dropbtn">Instruments
              <i class="fa fa-caret-down"></i>
            </button>
            <div class="ddc">
              <a href="category.php?category=Guitar">Guitars</a>
              <a href="category.php?category=Violin">Violins</a>
              <a href="category.php?category=Percussion">Percussion</a>
            </div>
          </div>
        </li>
        <li> <a href="products.php">Shop Now</a> </li>
        <?php if(isset($_SESSION['user_id'])): ?>
          <li> Hi, <?= e($_SESSION['username'] ?? '') ?> </li>
          <li> <a href="my_orders.php">My Orders</a> </li>
          <li> <a href="account.php">My Account</a> </li>
          <li><form action="member_logout.php" method="post" class="nav-logout"><button type="submit">Logout</button></form></li>
          <?php else: ?>
          <li> <a href="member_login.php">Member Login</a> </li>
          <?php endif; ?>
        <li> <a href="cart.php">Cart</a> </li>
      </ul>
    </nav>
  </header> 
