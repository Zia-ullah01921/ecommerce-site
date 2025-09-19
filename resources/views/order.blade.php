<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
    <div class="container my-5">
    <div class="card shadow-lg p-4">
        <h3 class="mb-3">Buy {{ $product->name }}</h3>
        <form action="{{ route('product.buy', $product->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Product Name</label>
                <input type="text" name="product_name" class="form-control" value="{{ $product->name }}" required>
            </div>
            <div class="mb-3">
                <label>Your Name</label>
                <input type="text" name="customer_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Your Email</label>
                <input type="email" name="customer_email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="customer_phone" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Delivery Address</label>
                <textarea name="customer_address" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-success w-100">Confirm Order</button>
        </form>
    </div>
</div>
</body>
</html>