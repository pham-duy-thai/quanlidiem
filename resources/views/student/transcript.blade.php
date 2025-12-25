@extends('layout2.theme')

@section('title', 'Bảng điểm - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Bảng điểm</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Bảng điểm cá nhân</li>
    </ol>

    @php
        $semesterOptions = $terms->pluck('semester')->unique()->filter();
        $yearOptions = $terms->pluck('academic_year')->unique()->filter();
    @endphp

    <form class="row g-2 align-items-end mb-4" method="GET" action="{{ route('student.transcript') }}">
        <div class="col-md-3">
            <label class="form-label">Hoc ky</label>
            <select name="semester" class="form-select">
                <option value="">Tat ca</option>
                @foreach ($semesterOptions as $option)
                    <option value="{{ $option }}" @selected($semester === $option)>{{ $option }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Nam hoc</label>
            <select name="academic_year" class="form-select">
                <option value="">Tat ca</option>
                @foreach ($yearOptions as $option)
                    <option value="{{ $option }}" @selected($academicYear === $option)>{{ $option }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 d-flex gap-2">
            <button class="btn btn-primary mt-3" type="submit">Lọc</button>
            <a class="btn btn-outline-secondary mt-3" href="{{ route('student.transcript') }}">Đặt lại</a>
            <a class="btn btn-outline-success mt-3"
                href="{{ route('student.transcript.pdf', ['semester' => $semester, 'academic_year' => $academicYear]) }}">
                Xuất PDF
            </a>
        </div>
    </form>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted">GPA</div>
                    <div class="h3 mb-0">{{ $gpa !== null ? $gpa : '-' }}</div>
                    <small class="text-muted">Tong tin chi: {{ $totalCredits }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted">Xep loai</div>
                    <div class="h3 mb-0">{{ $standing }}</div>
                    <small class="text-muted">Danh gia theo GPA hien tai</small>
                </div>
            </div>
        </div>
    </div>

    @if ($failedScores->isNotEmpty())
        <div class="alert alert-warning">
            <strong>Canh bao:</strong> Ban dang co mon hoc duoi 4.0:
            {{ $failedScores->pluck('exam.subject.name')->filter()->unique()->join(', ') }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-list me-1"></i>
            Chi tiet mon hoc
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Mon hoc</th>
                        <th>Tin chi</th>
                        <th>Hoc ky</th>
                        <th>Nam hoc</th>
                        <th>Giua ky</th>
                        <th>Cuoi ky</th>
                        <th>Trung binh</th>
                        <th>Xep loai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($scores as $score)
                        <tr>
                            <td>{{ $score->exam?->subject?->name }}</td>
                            <td>{{ $score->exam?->subject?->credits }}</td>
                            <td>{{ $score->exam?->semester }}</td>
                            <td>{{ $score->exam?->academic_year }}</td>
                            <td>{{ $score->midterm_score ?? '-' }}</td>
                            <td>{{ $score->final_score ?? '-' }}</td>
                            <td>{{ $score->average_score ?? '-' }}</td>
                            <td>{{ $score->grade ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-muted text-center">Chưa có điểm</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
