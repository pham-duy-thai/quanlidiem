@extends('layout2.theme')

@section('title', 'Bảng điều khiển quản trị - Quản lý điểm thi')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Bảng điều khiển quản trị</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Tong quan he thong</li>
    </ol>

    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="small text-white-50">Sinh vien</div>
                    <div class="h4 mb-0">{{ $counts['students'] ?? 0 }}</div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ route('admin.students.index') }}">Xem chi tiet</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="small text-white-50">Giao vien</div>
                    <div class="h4 mb-0">{{ $counts['teachers'] ?? 0 }}</div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ route('admin.teachers.index') }}">Xem chi tiet</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">
                    <div class="small text-white-50">Mon hoc</div>
                    <div class="h4 mb-0">{{ $counts['subjects'] ?? 0 }}</div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ route('admin.subjects.index') }}">Xem chi tiet</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4">
                <div class="card-body">
                    <div class="small text-white-50">Lop hoc</div>
                    <div class="h4 mb-0">{{ $counts['classes'] ?? 0 }}</div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ route('admin.classes.index') }}">Xem chi tiet</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-secondary text-white mb-4">
                <div class="card-body">
                    <div class="small text-white-50">Khieu nai cho</div>
                    <div class="h4 mb-0">{{ $counts['appeals_pending'] ?? 0 }}</div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ route('admin.appeals.index') }}">Xem chi tiet</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-chart-area me-1"></i>
            Thống kê điểm trung bình theo môn
        </div>
        <div class="card-body">
            <canvas id="myAreaChart" width="100%" height="30"></canvas>
        </div>
        <div class="card-footer small text-muted">Cập nhật gan day</div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-medal me-1"></i>
            Top sinh vien theo GPA
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Ho ten</th>
                        <th>GPA</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($topStudents as $student)
                        <tr>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->gpa !== null ? round($student->gpa, 2) : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-muted text-center">Chua co du lieu</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    window.addEventListener('load', function() {
        if (!window.Chart) {
            return;
        }
        const labels = @json($chartLabels ?? []);
        const data = @json($chartData ?? []);
        const ctx = document.getElementById('myAreaChart');
        if (!ctx) {
            return;
        }
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Diem trung binh',
                    data: data,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                legend: { display: false },
                scales: {
                    yAxes: [{
                        ticks: { beginAtZero: true, max: 10 }
                    }]
                }
            }
        });
    });
</script>
@endsection
