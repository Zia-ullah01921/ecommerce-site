<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container my-5">
    <h3 class="mb-4">Search Results for "{{ $query }}"</h3>

    @if($products->isEmpty())
        <div class="alert alert-warning">No products found.</div>
    @else
        <div class="row g-4"> <!-- g-4 = gap between cards -->
            @foreach($products as $product)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             class="card-img-top" 
                             alt="{{ $product->name }}" 
                             style="height:200px; object-fit:cover;">
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted mb-2">${{ $product->price }}</p>
                            
                            <a href="{{ url('/products/'.$product->id) }}" class="btn btn-primary mt-auto">
                                View Product
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

</body>
</html>