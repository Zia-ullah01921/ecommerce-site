<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Details</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f4f6f9;
    }
    .product-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      padding: 30px;
    }
    .main-img {
      width: 100%;
      max-height: 450px;
      object-fit: cover;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.15);
      transition: transform 0.3s ease;
    }
    .main-img:hover {
      transform: scale(1.03);
    }
    .thumbs img {
      width: 70px;
      height: 70px;
      object-fit: cover;
      border-radius: 10px;
      cursor: pointer;
      border: 2px solid transparent;
      transition: 0.3s;
    }
    .thumbs img:hover {
      border: 2px solid #007bff;
    }
    .product-title {
      font-size: 2rem;
      font-weight: 700;
    }
    .product-price {
      font-size: 1.6rem;
      font-weight: bold;
      color: #28a745;
    }
    .rating {
      color: #ffc107;
      font-size: 1.2rem;
    }
    .btn-buy {
      background: linear-gradient(45deg, #007bff, #28a745);
      color: #fff;
      border: none;
      font-size: 1.2rem;
      padding: 12px 30px;
      border-radius: 50px;
      transition: 0.3s;
    }
    .btn-buy:hover {
      opacity: 0.9;
    }
  </style>
</head>
<body>
  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="product-card row g-4">
          
          <!-- Product Images -->
          <div class="col-md-6">
            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="main-img mb-3">
            <div class="thumbs d-flex gap-2">
              <img src="{{ asset('storage/'.$product->image) }}" alt="thumb1">
              <img src="{{ asset('storage/'.$product->image) }}" alt="thumb2">
              <img src="{{ asset('storage/'.$product->image) }}" alt="thumb3">
            </div>
          </div>

          <!-- Product Info -->
          <div class="col-md-6">
            <h2 class="product-title">{{ $product->name }}</h2>
            <div class="rating mb-2">⭐⭐⭐⭐☆ (120 reviews)</div>
            <p class="text-muted">{{ $product->description }}</p>
            <p class="product-price">💲{{ $product->price }}</p>
            
            <a href="{{ route('product.buy.form', $product->id) }}" class="btn btn-buy">
              🛒 Buy Now
            </a>
          </div>

        </div>
      </div>
    </div>
  </div>
</body>
</html>
