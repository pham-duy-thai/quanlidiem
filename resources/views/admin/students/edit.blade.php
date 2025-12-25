@extends('layout2.theme')

@section('title', 'Cập nhật sinh viên - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Cập nhật sinh viên</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.students.index') }}">Sinh viên</a></li>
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

            <form method="POST" action="{{ route('admin.students.update', $student) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Họ tên</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $student->user?->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $student->user?->email) }}" required>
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
                        <label class="form-label">Mã sinh viên</label>
                        <input type="text" name="student_code" class="form-control" value="{{ old('student_code', $student->student_code) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Lop</label>
                        <select name="class_id" class="form-select">
                        <option value="">-- Chọn lớp --</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" @selected(old('class_id', $student->class_id) == $class->id)>{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Ngay sinh</label>
                        <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Gioi tinh</label>
                        <input type="text" name="gender" class="form-control" value="{{ old('gender', $student->gender) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $student->phone) }}">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Dia chi</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address', $student->address) }}">
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Cập nhật</button>
                    <a class="btn btn-secondary" href="{{ route('admin.students.index') }}">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
