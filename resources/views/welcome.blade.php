<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <base href="{{asset('public/')}}">
    <title>Dental Clinic</title>
    
</head>
<body class="bg-custom d-flex flex-column min-vh-100">
    <nav class="navbar navbar-light bg-white px-4">
        <a href="/" class="navbar-brand">Nha Khoa Dental</a>
        <div class="d-flex">
            @if (Route::has('login'))
                @auth
                    <a href="{{route('dashboard')}}" class="btn btn-primary btn-sm">Quản Lý</a>
                @else
                    <a href="{{route('login')}}" class="btn btn-secondary btn-sm">Đăng Nhập</a>
                @endauth
            @endif
        </div>
    </nav>
    <div class="flex-grow-1 d-flex flex-column align-items-center justify-content-center" style="min-width: 100px;">
        <p class="h1 text-center">Dental Clinic xin chào!</p>
        <div>
        <a href="{{route('login')}}" class="btn btn-secondary">Đăng nhập ngay</a>
        </div>
    </div>
    <footer class="text-secondary bg-black text-center mt-auto pt-2" style="min-height: 50px;">
        <small>&copy; 2026 Phần mềm Nha Khoa Dental Clinic</small>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>