<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>

<body>
   @include('layouts.navbar') <br><br>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <!-- Heading -->
                <div class="text-center mb-5">
                    <h2 class="fw-bold">📞 Get in Touch</h2>
                    <p class="text-muted">We’d love to hear from you! Reach us through the details below.</p>
                </div>

                <div class="row g-4">

                    <!-- Contact Info -->
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body p-4">
                                <h4 class="fw-bold mb-4">Contact Information</h4>

                                <p><strong>📞 Phone:</strong> +92 300 1234567</p>
                                <p><strong>📧 Email:</strong> info@yourdomain.com</p>
                                <p><strong>📍 Address:</strong> 123 Main Street, Lahore, Pakistan</p>
                                <p><strong>⏰ Hours:</strong> Mon - Fri (9:00 AM - 6:00 PM)</p>

                                <!-- Social Icons -->
                                <div class="mt-4">
                                    <a href="#" class="btn btn-outline-primary btn-sm me-2">Facebook</a>
                                    <a href="#" class="btn btn-outline-dark btn-sm me-2">Instagram</a>
                                    <a href="#" class="btn btn-outline-info btn-sm">Twitter</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Google Map -->
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body p-0">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d13611.324970389054!2d74.3273236!3d31.5820458!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39190f84b83d8b91%3A0xd4aaf2b1a2b775b!2sLahore!5e0!3m2!1sen!2s!4v1674567890123"
                                    width="100%"
                                    height="350"
                                    style="border:0;"
                                    allowfullscreen=""
                                    loading="lazy">
                                </iframe>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>


</body>

</html>