@extends('layout2.theme')

@section('title', 'Tạo thông báo - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Tạo thông báo</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('notifications.index') }}">Thông báo</a></li>
        <li class="breadcrumb-item active">Tạo mới</li>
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

            <form method="POST" action="{{ route('notifications.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Tiêu đề</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Loại</label>
                        <select name="type" class="form-select">
                            <option value="info" {{ old('type') === 'info' ? 'selected' : '' }}>Thông tin</option>
                            <option value="success" {{ old('type') === 'success' ? 'selected' : '' }}>Thành công</option>
                            <option value="warning" {{ old('type') === 'warning' ? 'selected' : '' }}>Cảnh báo</option>
                            <option value="danger" {{ old('type') === 'danger' ? 'selected' : '' }}>Nguy hiểm</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Nội dung</label>
                        <textarea name="body" class="form-control" rows="4">{{ old('body') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Chọn sinh viên</label>
                        <select name="student_ids[]" class="form-select" multiple size="8" required>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}"
                                    {{ in_array($student->id, old('student_ids', []), true) ? 'selected' : '' }}>
                                    {{ $student->student_code }} - {{ $student->user?->name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Giữ Ctrl (Windows) để chọn nhiều sinh viên.</small>
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Gửi thông báo</button>
                    <a class="btn btn-secondary" href="{{ route('notifications.index') }}">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
