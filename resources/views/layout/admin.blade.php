<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <base href="{{asset('public/')}}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <title>Quản Lý Nha Khoa</title>
</head>

<body class="bg-light">
    <div class="d-flex vh-100 overflow-hidden">
        <div class="bg-primary d-flex flex-column text-white p-3 flex-shrink-0 sticky-top" style="width: 250px;">
            <div class="border-bottom">
                <a href="{{route('dashboard')}}" class="text-white text-decoration-none">
                    <h5 class="text-center font-weight-bold mb-4">NHA KHOA DENTAL</h5>
                </a>

            </div>
            @if(session('errorLinkHome'))
            <div class="alert alert-danger">
                {{ session('errorLinkHome') }}
            </div>
            @endif
            <div class="nav flex-column">
                <a href="{{route('benhnhan.index')}}" class="nav-link text-white mb-2 border-bottom">
                    <i class="fas fa-users fa-fw me-2"></i> Quản Lý Bệnh Nhân
                </a>
                <a href="{{route('phieukham.index')}}" class="nav-link text-white mb-2 border-bottom">
                    <i class="fa-solid fa-clipboard-list fa-fw me-2"></i> Quản Lý Phiếu Khám
                </a>

                @if(Auth::user()->maVT==0)
                <a href="{{route('letan.index')}}" class="nav-link text-white mb-2 border-bottom">
                    <i class="fa-solid fa-user fa-fw me-2"></i> Quản Lý Lễ Tân
                </a>
                <a href="{{route('bacsi.index')}}" class="nav-link text-white mb-2 border-bottom">
                    <i class="fa-solid fa-user fa-fw me-2"></i> Quản Lý Bác Sĩ
                </a>
                <a href="{{route('dichvu.index')}}" class="nav-link text-white mb-2 border-bottom">
                    <i class="fa-solid fa-hand-holding-medical fa-fw me-2"></i> Quản Lý Dịch Vụ
                </a>
                <a href="{{route('vaitro.index')}}" class="nav-link text-white mb-2 border-bottom">
                    <i class="fa-solid fa-person-military-to-person fa-fw me-3"></i>Quản Lý Vai Trò
                </a>
                @endif
                @if(Auth::user()->maVT==0 || Auth::user()->maVT==2)
                <a href="{{route('hoadon.index')}}" class="nav-link text-white mb-2 border-bottom">
                    <i class="fa-solid fa-money-bills me-3"></i>Quản Lý Hóa Đơn
                </a>
                @endif
            </div>
            <div class="mt-auto dropup">
                <a href="#" class="text-decoration-none text-white dropdown-toggle d-flex align-items-center overflow-hidden" data-bs-toggle="dropdown" style="width: 230px;">
                    <i class="fa-solid fa-circle-user me-2 flex-shrink-0"></i>
                    <span class="text-truncate" style="min-width: 0;">
                        Chào, {{ Auth::user()->name }}
                    </span>
                </a>
                <ul class="dropdown-menu shadow">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Thông cá nhân</a></li>
                    <li class="dropdown-divider"></li>
                    <li>
                        <form action="{{route('logout')}}" method="post">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">Đăng xuất</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
        <div class="container-fluid overflow-y-auto">
            @yield('body')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/js/validation.js"></script>
</body>

</html>