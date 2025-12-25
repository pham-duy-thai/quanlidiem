@extends('layout2.theme')

@section('title', 'Bao cao - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Báo cáo & Thống kê</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Tong quan theo lop va hoc ky</li>
    </ol>

    <div class="card mb-4">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="row g-3 align-items-end">
                <div class="col-lg-8">
                    <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label">Hoc ky</label>
                            <input type="text" name="semester" class="form-control" list="semesterList"
                                value="{{ $selectedSemester }}" placeholder="VD: HK1">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nam hoc</label>
                            <input type="text" name="academic_year" class="form-control" list="yearList"
                                value="{{ $selectedAcademicYear }}" placeholder="VD: 2024-2025">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn btn-outline-primary w-100" type="submit">Loc bao cao</button>
                        </div>
                    </form>
                </div>
                <div class="col-lg-4 d-flex justify-content-lg-end">
                    <form method="POST" action="{{ route('admin.reports.recalculate') }}"
                        onsubmit="return confirm('Recalculate tat ca diem theo cong thuc dang su dung?')">
                        @csrf
                        <button class="btn btn-outline-danger" type="submit">Recalculate diem</button>
                    </form>
                </div>
            </div>
            <datalist id="semesterList">
                @foreach ($terms as $term)
                    <option value="{{ $term->semester }}"></option>
                @endforeach
            </datalist>
            <datalist id="yearList">
                @foreach ($terms as $term)
                    <option value="{{ $term->academic_year }}"></option>
                @endforeach
            </datalist>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-1"></i>
                    GPA trung binh theo lop
                </div>
                <div class="card-body">
                    <canvas id="classChart" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-line me-1"></i>
                    Diem trung binh theo hoc ky
                </div>
                <div class="card-body">
                    <canvas id="termChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-users me-1"></i>
            Bang xep hang lop theo GPA
        </div>
        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Lop</th>
                        <th>GPA trung binh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($classGpa as $row)
                        <tr>
                            <td>{{ $row->name }}</td>
                            <td>{{ $row->gpa !== null ? round($row->gpa, 2) : '-' }}</td>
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

    <div class="row">
        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-pie me-1"></i>
                    Phan bo xep loai ({{ $selectedSemester ?? '-' }}/{{ $selectedAcademicYear ?? '-' }})
                </div>
                <div class="card-body">
                    <canvas id="gradeChart" height="180"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-trophy me-1"></i>
                    Top sinh vien theo GPA
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>SV</th>
                                <th>GPA</th>
                                <th>TC</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($studentRankings as $row)
                                <tr>
                                    <td>{{ $row->student_code }} - {{ $row->student_name }}</td>
                                    <td>{{ $row->gpa !== null ? round($row->gpa, 2) : '-' }}</td>
                                    <td>{{ $row->total_credits }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Chua co du lieu</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-book me-1"></i>
            Ty le dat theo mon ({{ $selectedSemester ?? '-' }}/{{ $selectedAcademicYear ?? '-' }})
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-lg-6">
                    <canvas id="subjectChart" height="220"></canvas>
                </div>
                <div class="col-lg-6">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Mon</th>
                                <th>Diem TB</th>
                                <th>Dat</th>
                                <th>Tong</th>
                                <th>Ty le</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($subjectStats as $row)
                                @php
                                    $rate = $row->total_count > 0 ? round(($row->pass_count / $row->total_count) * 100, 2) : 0;
                                @endphp
                                <tr>
                                    <td>{{ $row->code }} - {{ $row->name }}</td>
                                    <td>{{ $row->avg_score !== null ? round($row->avg_score, 2) : '-' }}</td>
                                    <td>{{ $row->pass_count }}</td>
                                    <td>{{ $row->total_count }}</td>
                                    <td>{{ $rate }}%</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Chua co du lieu</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-file-excel me-1"></i>
            Bang diem tong hop theo lop va hoc ky
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="GET" action="{{ route('admin.reports.transcript.export') }}" class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Lop</label>
                    <select name="class_id" class="form-select" required>
                        <option value="">Chon lop</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Hoc ky</label>
                    <input type="text" name="semester" class="form-control" list="semesterList" placeholder="VD: HK1"
                        required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nam hoc</label>
                    <input type="text" name="academic_year" class="form-control" list="yearList"
                        placeholder="VD: 2024-2025" required>
                </div>
                <div class="col-12">
                    <button class="btn btn-outline-success" type="submit">Xuất Excel</button>
                </div>
            </form>

            <form method="POST" action="{{ route('admin.reports.transcript.import') }}" enctype="multipart/form-data"
                class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label class="form-label">Lop</label>
                    <select name="class_id" class="form-select" required>
                        <option value="">Chon lop</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Hoc ky</label>
                    <input type="text" name="semester" class="form-control" list="semesterList"
                        placeholder="VD: HK1" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nam hoc</label>
                    <input type="text" name="academic_year" class="form-control" list="yearList"
                        placeholder="VD: 2024-2025" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">File Excel</label>
                    <input type="file" name="file" class="form-control" accept=".xlsx,.xls" required>
                </div>
                <div class="col-12">
                    <small class="text-muted">Dinh dang: Ma sinh vien, Ho ten, Ma mon, Ten mon, Giua ky, Cuoi ky, Diem TB, Xep loai, Hoc ky, Nam hoc</small>
                </div>
                <div class="col-12">
                    <button class="btn btn-outline-primary" type="submit">Nhap Excel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    window.addEventListener('load', function() {
        if (!window.Chart) {
            return;
        }
        const classLabels = @json($classLabels ?? []);
        const classData = @json($classData ?? []);
        const termLabels = @json($termLabels ?? []);
        const termData = @json($termData ?? []);

        const classCtx = document.getElementById('classChart');
        if (classCtx) {
            new Chart(classCtx, {
                type: 'bar',
                data: {
                    labels: classLabels,
                    datasets: [{
                        label: 'GPA',
                        data: classData,
                        backgroundColor: 'rgba(75, 192, 192, 0.5)',
                        borderColor: 'rgba(75, 192, 192, 1)',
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
        }

        const termCtx = document.getElementById('termChart');
        if (termCtx) {
            new Chart(termCtx, {
                type: 'line',
                data: {
                    labels: termLabels,
                    datasets: [{
                        label: 'Diem TB',
                        data: termData,
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 2,
                        fill: true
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
        }

        const subjectLabels = @json($subjectLabels ?? []);
        const subjectPassRates = @json($subjectPassRates ?? []);
        const subjectAverages = @json($subjectAverages ?? []);
        const subjectCtx = document.getElementById('subjectChart');
        if (subjectCtx) {
            new Chart(subjectCtx, {
                type: 'bar',
                data: {
                    labels: subjectLabels,
                    datasets: [{
                            label: 'Ty le dat (%)',
                            data: subjectPassRates,
                            backgroundColor: 'rgba(255, 159, 64, 0.5)',
                            borderColor: 'rgba(255, 159, 64, 1)',
                            borderWidth: 1,
                            yAxisID: 'y-axis-pass'
                        },
                        {
                            label: 'Diem TB',
                            data: subjectAverages,
                            backgroundColor: 'rgba(54, 162, 235, 0.3)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1,
                            type: 'line',
                            yAxisID: 'y-axis-avg'
                        }
                    ]
                },
                options: {
                    scales: {
                        yAxes: [{
                                id: 'y-axis-pass',
                                position: 'left',
                                ticks: {
                                    beginAtZero: true,
                                    max: 100
                                }
                            },
                            {
                                id: 'y-axis-avg',
                                position: 'right',
                                ticks: {
                                    beginAtZero: true,
                                    max: 10
                                }
                            }
                        ]
                    }
                }
            });
        }

        const gradeData = @json([
            $gradeDistribution?->a_count ?? 0,
            $gradeDistribution?->b_count ?? 0,
            $gradeDistribution?->c_count ?? 0,
            $gradeDistribution?->d_count ?? 0,
            $gradeDistribution?->f_count ?? 0,
        ]);
        const gradeCtx = document.getElementById('gradeChart');
        if (gradeCtx) {
            new Chart(gradeCtx, {
                type: 'doughnut',
                data: {
                    labels: ['A', 'B', 'C', 'D', 'F'],
                    datasets: [{
                        data: gradeData,
                        backgroundColor: [
                            'rgba(40, 167, 69, 0.7)',
                            'rgba(23, 162, 184, 0.7)',
                            'rgba(255, 193, 7, 0.7)',
                            'rgba(255, 159, 64, 0.7)',
                            'rgba(220, 53, 69, 0.7)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    legend: {
                        position: 'bottom'
                    }
                }
            });
        }
    });
</script>
@endsection
