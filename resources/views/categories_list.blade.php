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
                    <h4 class="mb-0">All Categories</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ $category->status }}</td>
                                    <td>
                                       <a href="{{route('category.edit',$category->id)}}" class="btn btn-outline-primary">Edit</a> 
                                       <a href="{{route('category.delete',$category->id)}}" class="btn btn-danger">Delete</a> 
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
