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

            @if ($message = Session::get('danger'))
            <div class="alert alert-danger text-dark">
                <strong>{{ $message }}</strong>
            </div>
            @endif

            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">All orders</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped mt-3">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>User Name</th>
                                <th>User Email</th>
                                <th>User Phone</th>
                                <th>Delivery Address</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td>{{ $order->product_name}}</td>
                                <td>{{ $order->customer_name}}</td>
                                <td>{{ $order->customer_email }}</td>
                                <td>{{ $order->customer_phone }}</td>
                                <td>{{ $order-> customer_address }}</td>
                                <td>{{ ucfirst($order->status) }}</td>
                                <td>
                                    @if($order->status == 'pending')
                                    <a href="{{ route('admin.orders.delivered', $order->id) }}" class="btn btn-sm btn-success">Mark as Delivered</a>
                                    @else
                                    <span class="text-success">Delivered</span>
                                    @endif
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