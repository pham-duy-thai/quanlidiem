@extends('layout2.theme')

@section('title', 'Cập nhật phân công - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Cập nhật phân công</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.assignments.index') }}">Phân công</a></li>
        <li class="breadcrumb-item active">Cập nhật</li>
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

            <form method="POST" action="{{ route('admin.assignments.update', $assignment) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Giáo viên</label>
                        <select name="teacher_id" class="form-select" required>
                            @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected(old('teacher_id', $assignment->teacher_id) == $teacher->id)>{{ $teacher->user?->name }} ({{ $teacher->teacher_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Môn học</label>
                        <select name="subject_id" class="form-select" required>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}" @selected(old('subject_id', $assignment->subject_id) == $subject->id)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Lớp</label>
                        <select name="class_id" class="form-select" required>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" @selected(old('class_id', $assignment->class_id) == $class->id)>{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Học kỳ</label>
                        <input type="text" name="semester" class="form-control" value="{{ old('semester', $assignment->semester) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Năm học</label>
                        <input type="text" name="academic_year" class="form-control" value="{{ old('academic_year', $assignment->academic_year) }}">
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Cập nhật</button>
                    <a class="btn btn-secondary" href="{{ route('admin.assignments.index') }}">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
