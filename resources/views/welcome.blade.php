<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>

<body>
    <!-- nav bar  -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <!-- Logo -->

            <img src="{{ asset('images/logo.png') }}" alt="ShopNest" width="100px" class="">


            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Links -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Center Menu -->
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('welcome') }}#products">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('welcome') }}#categories">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/contact') }}">Contact</a>
                    </li>
                </ul>

                <!-- Right Side -->
                <ul class="navbar-nav ms-auto">

                    <!-- Cart -->
                    <li class="nav-item me-3">
                        <a class="nav-link" href="{{ url('/cart') }}">
                            🛒 Cart <span class="badge bg-danger">0</span>
                        </a>
                    </li>

                    @guest
                    <li class="nav-item">
                        <a class="btn btn-outline-primary" href="{{ route('login') }}">Sign In</a>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <form method="post" action="/userlogout">
                            @csrf
                            <button type="submit" class="btn btn-danger ms-2">Logout</button>
                        </form>
                    </li>

                    @endguest
                    <li class="ms-2">
                        <form class="d-flex me-3" role="search" method="GET" action="{{route('products.search') }}">
                            <input class="form-control me-2" type="search" name="q" placeholder="Search..." aria-label="Search">
                            <button class="btn btn-primary" type="submit">Search</button>
                        </form>
                    </li>
                </ul>

            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section relative"
        style="overflow: hidden; width: 100%; height: 100vh; position: relative;">

        <!-- Images container -->
        <div id="slider"
            style="display: flex; transition: transform 0.5s ease; width: 400%; height: 100%;">
            <img src="{{ asset('images/amazon 1.jpg') }}" class="slide-img">
            <img src="{{ asset('images/amazon 2.jpg') }}" class="slide-img">
            <img src="{{ asset('images/amazon3.jpg') }}" class="slide-img">
            <img src="{{ asset('images/amazon4.jpg') }}" class="slide-img">
        </div>

        <!-- Left Arrow -->
        <button onclick="prevSlide()" class="arrow-btn left-btn">
            &#10094;
        </button>

        <!-- Right Arrow -->
        <button onclick="nextSlide()" class="arrow-btn right-btn">
            &#10095;
        </button>
    </div>



    <!-- Features / Highlights Section -->
    <div class="container my-5">
        <div class="row g-4">

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="feature-box text-center p-4 rounded-4 shadow-sm h-100">
                    <div class="fs-1">🚚</div>
                    <h5 class="mt-3 mb-2 fw-bold">Free Shipping</h5>
                    <p class="text-muted small mb-0">Fast & free delivery on minimum order.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="feature-box text-center p-4 rounded-4 shadow-sm h-100">
                    <div class="fs-1">📞</div>
                    <h5 class="mt-3 mb-2 fw-bold">24/7 Support</h5>
                    <p class="text-muted small mb-0">Available anytime — chat, email, or call.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="feature-box text-center p-4 rounded-4 shadow-sm h-100">
                    <div class="fs-1">🔄</div>
                    <h5 class="mt-3 mb-2 fw-bold">Easy Returns</h5>
                    <p class="text-muted small mb-0">Hassle-free return within 7–14 days.</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="feature-box text-center p-4 rounded-4 shadow-sm h-100">
                    <div class="fs-1">💳</div>
                    <h5 class="mt-3 mb-2 fw-bold">Secure Payments</h5>
                    <p class="text-muted small mb-0">SSL secured — your information is safe.</p>
                </div>
            </div>

        </div>
    </div>




    <!-- yaha se age nu productes suru hute he  -->
  <div class="container mt-4">
    @foreach($categories as $category)
        <h3 id="categories" class="mt-4 text-primary fw-bold">{{ $category->name }}</h3>
        <div class="row">
            @forelse($category->products as $product)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm border-0 product-card">

                        <!-- Product Image (Click → Details Page) -->
                        <a href="{{ route('products.show', $product->id) }}">
                            <img src="{{ asset('storage/'.$product->image) }}"
                                class="card-img-top rounded-top"
                                alt="{{ $product->name }}"
                                style="height:300px; object-fit:cover;">
                        </a>

                        <div class="card-body text-start">
                            <h5 class="card-title fw-bold">
                                <a href="{{ route('products.show', $product->id) }}" 
                                   class="text-dark text-decoration-none">
                                   {{ $product->name }}
                                </a>
                            </h5>
                            <p class="card-text text-muted small">
                                {{ Str::limit($product->description, 60) }}
                            </p>
                            <p class="h6 fw-bold text-success">Price: ${{ $product->price }}</p>
                        </div>

                        <!-- ✅ Add to Cart Button (No redirect to details) -->
                        <div class="card-footer bg-white border-0 text-start pb-3">
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">
                                    🛒 Add To Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p>No products in this category.</p>
            @endforelse
        </div>
    @endforeach
</div>


    <!-- Testimonials / Reviews Section -->
    <div class="container my-5">
        <h2 class="mb-4 text-center fw-bold">What Our Customers Say</h2>
        <div class="row g-4">

            <!-- Review 1 -->
            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm border-0 p-4 text-center">
                    <div class="fs-4 text-warning mb-2">⭐⭐⭐⭐⭐</div>
                    <p class="text-muted">“Best shopping experience ever! The quality is amazing and delivery was super fast.”</p>
                    <h6 class="mt-3 mb-0 fw-bold">– Sarah M.</h6>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm border-0 p-4 text-center">
                    <div class="fs-4 text-warning mb-2">⭐⭐⭐⭐</div>
                    <p class="text-muted">“Fast delivery and great quality! Definitely shopping again.”</p>
                    <h6 class="mt-3 mb-0 fw-bold">– John D.</h6>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="col-12 col-md-4">
                <div class="card h-100 shadow-sm border-0 p-4 text-center">
                    <div class="fs-4 text-warning mb-2">⭐⭐⭐⭐⭐</div>
                    <p class="text-muted">“Customer support was really helpful. 100% recommended!”</p>
                    <h6 class="mt-3 mb-0 fw-bold">– Emma W.</h6>
                </div>
            </div>

        </div>
    </div>


    <!-- Call to Action Section -->
    <div class="cta-section text-center text-white py-5 my-5">
        <h2 class="fw-bold mb-3">🔥 Big Sale! Up to 50% OFF 🔥</h2>
        <p class="mb-4 fs-5">Limited time only. Don’t miss out on our best deals.</p>
        <a href="{{ route('products.all') }}" class="btn btn-lg btn-light px-5 py-3 fw-bold rounded-pill shadow-sm">
            Shop Now
        </a>
    </div>


    <!-- Footer Section -->
    <footer class="footer bg-dark text-light pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row">

                <!-- Company Info -->
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">Our Company</h5>
                    <p class="small">
                        We provide the best online shopping experience with secure payments and fast delivery.
                    </p>
                    <ul class="list-unstyled small">
                        <li><a href="#" class="text-light text-decoration-none">About Us</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Contact</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Privacy Policy</a></li>
                    </ul>
                </div>

                <!-- Social Media -->
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">Follow Us</h5>
                    <div class="d-flex gap-3 fs-4">
                        <a href="#" class="text-light"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>

                <!-- Newsletter -->
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">Newsletter</h5>
                    <p class="small">Subscribe to get the latest updates and offers.</p>
                    <form class="d-flex">
                        <input type="email" class="form-control me-2" placeholder="Enter your email">
                        <button class="btn btn-warning fw-bold">Subscribe</button>
                    </form>
                </div>

            </div>

            <hr class="border-light">

            <!-- Bottom -->
            <div class="text-center small">
                © {{ date('Y') }} YourCompany. All Rights Reserved.
            </div>
        </div>
    </footer>

    <!-- Bootstrap Icons CDN (required for social icons) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">






    <script src="{{ asset('js/welcome.js') }}"></script>

</body>

</html>