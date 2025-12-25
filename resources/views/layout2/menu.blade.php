<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading">Quản lý điểm</div>

                <a class="nav-link" href="{{ route('dashboard') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Tổng quan
                </a>
                <a class="nav-link" href="{{ route('notifications.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-bell"></i></div>
                    Thông báo
                </a>

                @if (auth()->user()?->role === \App\Models\User::ROLE_ADMIN)
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                        data-bs-target="#collapseMasterData">
                        <div class="sb-nav-link-icon"><i class="fas fa-database"></i></div>
                        Dữ liệu nền
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapseMasterData">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link" href="{{ route('admin.students.index') }}">Sinh viên</a>
                            <a class="nav-link" href="{{ route('admin.teachers.index') }}">Giáo viên</a>
                            <a class="nav-link" href="{{ route('admin.subjects.index') }}">Môn học</a>
                            <a class="nav-link" href="{{ route('admin.classes.index') }}">Lớp học</a>
                        </nav>
                    </div>

                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                        data-bs-target="#collapseExams">
                        <div class="sb-nav-link-icon"><i class="fas fa-clipboard-check"></i></div>
                        Kỳ thi & Điểm
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapseExams">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link" href="{{ route('admin.exams.index') }}">Kỳ thi</a>
                            <a class="nav-link" href="{{ route('admin.assignments.index') }}">Phân công giáo viên</a>
                            <a class="nav-link" href="{{ route('admin.appeals.index') }}">Khiếu nại điểm</a>
                            <a class="nav-link" href="{{ route('admin.score_histories.index') }}">Nhật ký điểm</a>
                            <a class="nav-link" href="{{ route('admin.grading-rules.index') }}">Cong thuc tinh diem</a>
                        </nav>
                    </div>

                    <a class="nav-link" href="{{ route('admin.reports.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-chart-line"></i></div>
                        Báo cáo & Thống kê
                    </a>
                @endif

                @if (auth()->user()?->role === \App\Models\User::ROLE_TEACHER)
                    <div class="sb-sidenav-menu-heading">Giáo viên</div>
                    <a class="nav-link" href="{{ route('teacher.scores.index') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                        Lớp giảng dạy
                    </a>
                    <a class="nav-link" href="{{ route('teacher.scores.index') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-pen"></i></div>
                        Nhập điểm
                    </a>
                    <a class="nav-link" href="{{ route('notifications.create') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-paper-plane"></i></div>
                        Tao thong bao
                    </a>
                @endif

                @if (auth()->user()?->role === \App\Models\User::ROLE_STUDENT)
                    <div class="sb-sidenav-menu-heading">Sinh vien</div>
                    <a class="nav-link" href="{{ route('student.transcript') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-user-graduate"></i></div>
                        Bảng điểm cá nhân
                    </a>
                    <a class="nav-link" href="{{ route('student.appeals.index') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-comment-dots"></i></div>
                        Khiếu nại điểm
                    </a>
                @endif

                @if (auth()->user()?->role === \App\Models\User::ROLE_ADMIN)
                    <div class="sb-sidenav-menu-heading">Hệ thống</div>
                    <a class="nav-link" href="{{ route('notifications.create') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-paper-plane"></i></div>
                        Tao thong bao
                    </a>
                @endif
            </div>
        </div>

        <div class="sb-sidenav-footer">
            <div class="small">Đăng nhập:</div>
            {{ auth()->user()?->name ?? 'User' }}
        </div>
    </nav>
</div>
