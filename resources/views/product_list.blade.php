@include('layouts.navbar')
<br><br><br><br>

<div class="container mt-4">
    <div class="row">
        
        <!-- Sidebar -->
        <div class="col-lg-3">
            @include('layouts.sidebar')
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            @if ($message = Session::get('success'))
                <div class="alert alert-success text-dark">
                    <strong>{{ $message }}</strong>
                </div>
            @endif

            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">All Products</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Image</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->price }}</td>
                                    <td>{{ $product->quantity }}</td>
                                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                                    <td>
                                        @if($product->status == 1)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <img src="{{ asset('/storage/'.$product->image) }}" width="50" height="50" class="rounded">
                                    </td>
                                    <td>
                                       <a href="{{route('product.edit',$product->id)}}" class="btn btn-outline-primary">Edit</a> 
                                       <a href="{{route('product.delete',$product->id)}}" class="btn btn-danger">Delete</a> 
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
