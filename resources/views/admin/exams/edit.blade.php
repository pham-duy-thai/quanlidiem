@extends('layout2.theme')

@section('title', 'Cập nhật ky thi - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Cập nhật ky thi</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.exams.index') }}">Ky thi</a></li>
        <li class="breadcrumb-item active">Cập nhật</li>
    </ol>

    <div class="card mb-4">
        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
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
                <a class="btn btn-sm btn-outline-success" href="{{ route('admin.exams.export', $exam) }}">Xuất Excel</a>
                <form method="POST" action="{{ route('admin.exams.import', $exam) }}" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
                    @csrf
                    <input type="file" name="file" class="form-control form-control-sm" accept=".xlsx,.xls" required>
                    <button class="btn btn-sm btn-outline-primary" type="submit" @disabled($exam->is_locked)>Nhập Excel</button>
                </form>
                <span class="text-muted small">Mẫu: A=Mã sinh viên, C=Giữa kỳ, D=Cuối kỳ</span>
            </div>

            <form method="POST" action="{{ route('admin.exams.update', $exam) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Mon hoc</label>
                        <select name="subject_id" class="form-select" required>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}" @selected(old('subject_id', $exam->subject_id) == $subject->id)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Lop</label>
                        <select name="class_id" class="form-select" required>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" @selected(old('class_id', $exam->class_id) == $class->id)>{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Giao vien</label>
                        <select name="teacher_id" class="form-select">
                            <option value="">-- Chưa phân công --</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}" @selected(old('teacher_id', $exam->teacher_id) == $teacher->id)>{{ $teacher->user?->name }} ({{ $teacher->teacher_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Hoc ky</label>
                        <input type="text" name="semester" class="form-control" value="{{ old('semester', $exam->semester) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nam hoc</label>
                        <input type="text" name="academic_year" class="form-control" value="{{ old('academic_year', $exam->academic_year) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Ngay thi</label>
                        <input type="date" name="exam_date" class="form-control" value="{{ old('exam_date', $exam->exam_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Mo nhap diem</label>
                        <input type="datetime-local" name="entry_open_at" class="form-control"
                            value="{{ old('entry_open_at', $exam->entry_open_at?->format('Y-m-d\\TH:i')) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Dong nhap diem</label>
                        <input type="datetime-local" name="entry_close_at" class="form-control"
                            value="{{ old('entry_close_at', $exam->entry_close_at?->format('Y-m-d\\TH:i')) }}">
                    </div>
                    <div class="col-md-4">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" name="is_locked" value="1" id="is_locked" @checked(old('is_locked', $exam->is_locked))>
                            <label class="form-check-label" for="is_locked">Khoa diem</label>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Cập nhật</button>
                    <a class="btn btn-secondary" href="{{ route('admin.exams.index') }}">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
