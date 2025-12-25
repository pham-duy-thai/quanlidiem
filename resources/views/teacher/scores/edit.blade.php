@extends('layout2.theme')

@section('title', 'Nhap diem - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Nhap diem</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('teacher.scores.index') }}">Danh sach</a></li>
        <li class="breadcrumb-item active">Nhap diem</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-clipboard-check me-1"></i>
            {{ $exam->subject?->name }} - {{ $exam->classroom?->name }} ({{ $exam->semester }} / {{ $exam->academic_year }})
        </div>
        <div class="card-body">
            <div class="mb-2 text-muted small">
                Mo nhap diem: {{ $exam->entry_open_at?->format('Y-m-d H:i') ?? '-' }} |
                Dong nhap diem: {{ $exam->entry_close_at?->format('Y-m-d H:i') ?? '-' }}
            </div>
            @if (! $isEditable)
                <div class="alert alert-warning">Khong the cap nhat do het thoi gian nhap diem hoac da khoa.</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="d-flex align-items-center gap-2 mb-3">
                <a class="btn btn-sm btn-outline-success" href="{{ route('teacher.scores.export', $exam) }}">Xuất Excel</a>
                <form method="POST" action="{{ route('teacher.scores.import', $exam) }}" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
                    @csrf
                    <input type="file" name="file" class="form-control form-control-sm" accept=".xlsx,.xls" required>
                    <button class="btn btn-sm btn-outline-primary" type="submit" @disabled(! $isEditable)>Nhap</button>
                </form>
            </div>

            <form method="POST" action="{{ route('teacher.scores.update', $exam) }}">
                @csrf
                @method('PUT')
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>MSSV</th>
                                <th>Ho ten</th>
                                <th>Giua ky</th>
                                <th>Cuoi ky</th>
                                <th>Trung binh</th>
                                <th>Xep loai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $student)
                                @php
                                    $score = $scores->get($student->id);
                                @endphp
                                <tr>
                                    <td>{{ $student->student_code }}</td>
                                    <td>{{ $student->user?->name }}</td>
                                    <td style="max-width:140px;">
                                        <input type="number" step="0.01" min="0" max="10"
                                            name="scores[{{ $student->id }}][midterm_score]"
                                            class="form-control"
                                            value="{{ old('scores.'.$student->id.'.midterm_score', $score?->midterm_score) }}">
                                    </td>
                                    <td style="max-width:140px;">
                                        <input type="number" step="0.01" min="0" max="10"
                                            name="scores[{{ $student->id }}][final_score]"
                                            class="form-control"
                                            value="{{ old('scores.'.$student->id.'.final_score', $score?->final_score) }}">
                                    </td>
                                    <td>{{ $score?->average_score ?? '-' }}</td>
                                    <td>{{ $score?->grade ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ghi chu (tuy chon)</label>
                    <input type="text" class="form-control" name="note" value="{{ old('note') }}">
                </div>

                <button class="btn btn-primary" type="submit" @disabled(! $isEditable)>Lưu diem</button>
                <a class="btn btn-secondary" href="{{ route('teacher.scores.index') }}">Quay lai</a>
            </form>
        </div>
    </div>
</div>
@endsection
