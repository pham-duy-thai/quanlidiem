@extends('layout2.theme')

@section('title', 'Thêm phân công - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Thêm phân công</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.assignments.index') }}">Phân công</a></li>
        <li class="breadcrumb-item active">Thêm mới</li>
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

            <form method="POST" action="{{ route('admin.assignments.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Giao vien</label>
                        <select name="teacher_id" class="form-select" required>
                            <option value="">-- Chọn giáo viên --</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}" @selected(old('teacher_id') == $teacher->id)>{{ $teacher->user?->name }} ({{ $teacher->teacher_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Môn học</label>
                        <select name="subject_id" class="form-select" required>
                            <option value="">-- Chọn môn --</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}" @selected(old('subject_id') == $subject->id)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Lớp</label>
                        <select name="class_id" class="form-select" required>
                            <option value="">-- Chọn lớp --</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                    <label class="form-label">Học kỳ</label>
                        <input type="text" name="semester" class="form-control" value="{{ old('semester') }}">
                    </div>
                    <div class="col-md-4">
                    <label class="form-label">Năm học</label>
                        <input type="text" name="academic_year" class="form-control" value="{{ old('academic_year') }}">
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Lưu</button>
                    <a class="btn btn-secondary" href="{{ route('admin.assignments.index') }}">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
