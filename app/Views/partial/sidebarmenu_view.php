<!-- Side Menu area -->
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <?= session('menuData'); ?>
        
        <!-- Add Purchase Order link manually -->
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('inventory/purchaseOrder'); ?>">
                <span class="menu-title">Purchase Order</span>
                <i class="mdi mdi-cart-outline menu-icon"></i>
            </a>
        </li>
    </ul>
</nav>

<script>
function toggleCollapse(id) {
  var collapseElement = document.getElementById(id);
  if (collapseElement.classList.contains("show")) {
    //collapseElement.classList.remove("show");
  } else {
    //collapseElement.classList.add("show");
  }
}
</script>
