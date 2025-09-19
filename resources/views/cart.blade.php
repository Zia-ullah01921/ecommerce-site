<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    
<div class="container mt-5">
    <h2 class="mb-4">🛒 Your Shopping Cart</h2>

    @php $cart = session('cart', []); @endphp

    @if(!empty($cart))
        <div class="card shadow-lg rounded-3">
            <div class="card-body">
                <table class="table align-middle table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $grandTotal = 0; @endphp

                        @foreach($cart as $id => $details)
                            @php
                                $total = $details['price'] * $details['quantity'];
                                $grandTotal += $total;
                            @endphp
                            <tr>
                                <td>
                                    <img src="{{ asset('storage/'.$details['image']) }}" width="60" class="rounded" alt="{{ $details['name'] }}">
                                </td>
                                <td>{{ $details['name'] }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $details['quantity'] }}</span>
                                </td>
                                <td>${{ number_format($details['price'], 2) }}</td>
                                <td><strong>${{ number_format($total, 2) }}</strong></td>
                                <td>
                                    <!-- Buy single item (uses $id from loop) -->
                                    <a href="{{ route('product.buy.form', $id) }}" class="btn btn-sm btn-success mb-1">
                                        🛒 Buy
                                    </a>

                                    <!-- Remove item -->
                                    <form action="{{ route('cart.remove', $id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot class="table-light">
                        <tr>
                            <td colspan="4" class="text-end"><strong>Grand Total:</strong></td>
                            <td><strong>${{ number_format($grandTotal, 2) }}</strong></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>

                <!-- Recommended: Buy All -> send user to checkout page (best practice) -->
               
                {{-- Optional: If you truly want "Buy All" to point to a product.buy.form for the first item,
                     use this safe fallback (it won't throw undefined variable errors) --}}
                @php $firstId = array_key_first($cart); @endphp
                @if($firstId)
                    <div class="text-end mt-2">
                        <a href="{{ route('product.buy.form', $firstId) }}" class="btn btn-outline-primary btn-sm">
                            Buy First Item (alternative)
                        </a>
                    </div>
                @endif

            </div>
        </div>
    @else
        <div class="alert alert-warning text-center">
            <p>Your cart is empty.</p>
        </div>
    @endif
</div>

<style>
    .btn-buy {
      background: linear-gradient(45deg, #007bff, #28a745);
      color: #fff;
      border: none;
      font-size: 1.1rem;
      padding: 10px 20px;
      border-radius: 40px;
      transition: 0.3s;
      text-decoration: none;
      display: inline-block;
    }
    .btn-buy:hover { opacity: 0.9; }
</style>

</body>
</html>