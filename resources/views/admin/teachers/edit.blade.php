@extends('layout2.theme')

@section('title', 'Cập nhật giáo viên - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Cập nhật giáo viên</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.teachers.index') }}">Giáo viên</a></li>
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

            <form method="POST" action="{{ route('admin.teachers.update', $teacher) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Họ tên</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $teacher->user?->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $teacher->user?->email) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Mật khẩu (để trống nếu không đổi)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nhập lại mật khẩu</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Mã giáo viên</label>
                        <input type="text" name="teacher_code" class="form-control" value="{{ old('teacher_code', $teacher->teacher_code) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Khoa/Bộ môn</label>
                        <input type="text" name="department" class="form-control" value="{{ old('department', $teacher->department) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $teacher->phone) }}">
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Cập nhật</button>
                    <a class="btn btn-secondary" href="{{ route('admin.teachers.index') }}">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
