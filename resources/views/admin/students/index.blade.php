@extends('layout2.theme')

@section('title', 'Sinh viên - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Sinh viên</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Danh sách sinh viên</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="fas fa-user-graduate me-1"></i>Danh sách</span>
                <div class="d-flex align-items-center gap-2">
                    <a class="btn btn-outline-success btn-sm" href="{{ route('admin.students.export') }}">Xuất</a>
                    <form method="POST" action="{{ route('admin.students.import') }}" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
                        @csrf
                        <input type="file" name="file" class="form-control form-control-sm" accept=".xlsx,.xls" required>
                        <button class="btn btn-outline-primary btn-sm" type="submit">Nhập</button>
                    </form>
                    <a class="btn btn-primary btn-sm" href="{{ route('admin.students.create') }}">Thêm sinh viên</a>
                </div>
        </div>
        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            <table id="datatablesSimple" class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Mã SV</th>
                        <th>Lop</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->user?->name }}</td>
                            <td>{{ $student->user?->email }}</td>
                            <td>{{ $student->student_code }}</td>
                            <td>{{ $student->classroom?->name ?? '-' }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.students.edit', $student) }}">Sửa</a>
                                <form action="{{ route('admin.students.destroy', $student) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Xóa sinh viên này?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
