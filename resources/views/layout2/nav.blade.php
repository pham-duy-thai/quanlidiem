<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <a class="navbar-brand ps-3" href="{{ route('dashboard') }}">Quản lý điểm thi</a>

    <button class="btn btn-link btn-sm order-1 order-lg-0 me-3" id="sidebarToggle" type="button"
        aria-label="Toggle sidebar">
        <i class="fas fa-bars"></i>
    </button>

    <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0" role="search"
        action="#" method="get">
        <div class="input-group">
            <input class="form-control" name="q" type="text" placeholder="Tìm kiếm sinh viên, lớp, môn..."
                aria-label="Tìm kiếm" />
            <button class="btn btn-primary" id="btnNavbarSearch" type="submit" aria-label="Nút tìm kiếm">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </form>

    @php
        $notificationCount = $navNotificationCount ?? 0;
    @endphp
    <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4 align-items-center">
        <li class="nav-item dropdown">
            <a class="nav-link position-relative" id="notificationsDropdown" href="#" role="button"
                data-bs-toggle="dropdown" aria-expanded="false" title="Thông báo">
                <i class="fas fa-bell fa-fw"></i>
                @if ($notificationCount > 0)
                    <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle"
                        id="notifBadge">{{ $notificationCount }}</span>
                @endif
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown"
                style="min-width:320px;">
                <li class="dropdown-header">Thông báo</li>
                @forelse ($navNotifications ?? [] as $notification)
                    @php
                        $type = $notification->type ?? 'info';
                        $iconClass = 'fa-info-circle text-primary';
                        if ($type === 'success') {
                            $iconClass = 'fa-check-circle text-success';
                        } elseif ($type === 'warning') {
                            $iconClass = 'fa-exclamation-triangle text-warning';
                        } elseif ($type === 'danger') {
                            $iconClass = 'fa-times-circle text-danger';
                        }
                    @endphp
                    <li>
                        <a class="dropdown-item d-flex align-items-start" href="{{ route('notifications.index') }}">
                            <div class="me-2"><i class="fas {{ $iconClass }}"></i></div>
                            <div>
                                <div><strong>{{ $notification->title }}</strong></div>
                                <small class="text-muted">{{ $notification->created_at?->format('d/m/Y H:i') }}</small>
                            </div>
                        </a>
                    </li>
                @empty
                    <li class="dropdown-item text-muted text-center">Không có thông báo</li>
                @endforelse
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li><a class="dropdown-item text-center" href="{{ route('notifications.index') }}">Xem tất cả thông báo</a></li>
            </ul>
        </li>

        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" id="navbarUserDropdown" href="#" role="button"
                data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user fa-fw"></i>
                <span class="ms-1 d-none d-lg-inline" id="currentUserName">{{ auth()->user()?->name ?? 'User' }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarUserDropdown">
                <li><a class="dropdown-item" href="#"><i class="fas fa-id-badge me-2"></i>Hồ sơ</a></li>
                <li><a class="dropdown-item" href="#"><i class="fas fa-cogs me-2"></i>Cài đặt</a></li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                        </button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>
