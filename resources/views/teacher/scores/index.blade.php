@extends('layout2.theme')

@section('title', 'Nhập điểm - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Nhập điểm</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Danh sách lớp/môn được phân công</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-pen me-1"></i>
            Phân công giảng dạy
        </div>
        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Mon hoc</th>
                        <th>Lop</th>
                        <th>Hoc ky</th>
                        <th>Nam hoc</th>
                        <th>Si so</th>
                        <th>Diem TB</th>
                        <th>Trang thai</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($assignments as $assignment)
                        @php
                            $key = $assignment->subject_id.'|'.$assignment->class_id.'|'.$assignment->semester.'|'.$assignment->academic_year;
                            $exam = $exams->get($key);
                            $studentCount = $studentCounts[$assignment->class_id] ?? 0;
                            $avgScore = $exam ? ($examAverages[$exam->id] ?? null) : null;
                            $status = $exam ? $exam->entryStatus() : 'no_exam';
                        @endphp
                        <tr>
                            <td>{{ $assignment->subject?->name }}</td>
                            <td>{{ $assignment->classroom?->name }}</td>
                            <td>{{ $assignment->semester ?? '-' }}</td>
                            <td>{{ $assignment->academic_year ?? '-' }}</td>
                            <td>{{ $studentCount }}</td>
                            <td>{{ $avgScore !== null ? round($avgScore, 2) : '-' }}</td>
                            <td>
                                @switch($status)
                                    @case('locked')
                                        <span class="badge bg-secondary">Da khoa</span>
                                        @break
                                    @case('not_started')
                                        <span class="badge bg-info">Chưa mở</span>
                                        @break
                                    @case('closed')
                                        <span class="badge bg-warning text-dark">Đã đóng</span>
                                        @break
                                    @case('open')
                                        <span class="badge bg-success">Mo</span>
                                        @break
                                    @case('manual')
                                        <span class="badge bg-primary">Thu cong</span>
                                        @break
                                    @default
                                        <span class="text-muted">Chưa có</span>
                                @endswitch
                            </td>
                            <td class="text-end">
                                @if ($exam)
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('teacher.scores.edit', $exam) }}">Nhập điểm</a>
                                @else
                                    <span class="text-muted">Cho admin tao ky thi</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
