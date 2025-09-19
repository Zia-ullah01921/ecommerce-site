<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
    <div class="container ">
        @if (Session('error'))
        <div class="alert alert-danger">
            <strong>{{session('error')}}</strong>
        </div>
        @endif

        <!-- Logo -->
        <div class="container d-flex justify-content-center">
            <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}" alt="ShopNest" width="200">
            </a>
        </div>
        <div class="row justify-content-center align-items-center">
            <div style="margin-top: 20px;" class="col-lg-4 ">
                <div class="card shadow">
                    <div class="card-header bg-primary text-light">
                        Login User
                    </div>
                    <div class="card-body">
                        <form action="{{route('user.login')}}" method="post">
                            @csrf
                            <div>
                                <label for="email">Email</label>
                                <input class="form-control" type="text" name="email" id="email" placeholder="Enter Email">
                            </div>

                            <div>
                                <label for="password">Password</label>
                                <input class="form-control" type="password" name="password" id="password" placeholder="Enter Password">
                            </div>

                            <div class="card-footer mt-2">
                                <div class="float-end">
                                    <button class="btn btn-outline-primary me-2" type="submit">Login</button>
                                    <a href="/welcome" class="btn btn-primary">Back</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>