<!-- Sidebar -->
    <div id="sidebar" class="sidebar d-flex flex-column">
        <!-- Header (Logo + Menu Icon) -->
        <div class="sidebar-header d-flex align-items-center justify-content-between px-2" style="width: 100%;">
            <div class="logo-container">
                <img src="{{ asset('images/logo.png') }}"alt="VU Logo"class="logo-img bg-light" />
            </div>
            <span class="toggle-btn" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </span>
        </div>

        <!-- Sidebar Menu -->
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-home"></i> <span class="link-text">Home</span></a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('category')}}"><i class="fas fa-folder-plus"></i><span class="link-text">Add Categories</span></a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('categories.all')}}"><i class="fas fa-tags"></i><span class="link-text"></span>Categories List</a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('product')}}"><i class="fas fa-cart-plus"></i><span class="link-text">Add Products</span></a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('products.all')}}"><i class="fas fa-boxes"></i><span class="link-text">Products List</span></a></li>
            <li class="nav-item"><a class="nav-link" href="{{route('order.list')}}"><i class="fas fa-video"></i> <span class="link-text">Order List</span></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-envelope"></i> <span class="link-text">Mail</span></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-phone-alt"></i> <span class="link-text">Contact Us</span></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-question-circle"></i> <span class="link-text">Help</span></a></li>
        </ul>
    </div>

    <script>
        // Toggle Sidebar
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('collapsed');
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>