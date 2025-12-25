@extends('layout2.theme')

@section('title', 'Giao vien - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Giáo viên</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Danh sách giáo viên</li>
    </ol>

    <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="fas fa-chalkboard-teacher me-1"></i>Danh sách</span>
            <div class="d-flex align-items-center gap-2">
                <a class="btn btn-outline-success btn-sm" href="{{ route('admin.teachers.export') }}">Xuất</a>
                <form method="POST" action="{{ route('admin.teachers.import') }}" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
                    @csrf
                    <input type="file" name="file" class="form-control form-control-sm" accept=".xlsx,.xls" required>
                    <button class="btn btn-outline-primary btn-sm" type="submit">Nhap</button>
                </form>
                <a class="btn btn-primary btn-sm" href="{{ route('admin.teachers.create') }}">Them giao vien</a>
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
                        <th>Ho ten</th>
                        <th>Email</th>
                        <th>Ma GV</th>
                        <th>Khoa/Bo mon</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($teachers as $teacher)
                        <tr>
                            <td>{{ $teacher->id }}</td>
                            <td>{{ $teacher->user?->name }}</td>
                            <td>{{ $teacher->user?->email }}</td>
                            <td>{{ $teacher->teacher_code }}</td>
                            <td>{{ $teacher->department ?? '-' }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.teachers.edit', $teacher) }}">Sua</a>
                                <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Xóa giáo viên này?')">Xóa</button>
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
