@extends('layout2.theme')

@section('title', 'Lop hoc - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Lớp học</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Danh sách lớp</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="fas fa-users me-1"></i>Danh sách</span>
                <div class="d-flex align-items-center gap-2">
                    <a class="btn btn-outline-success btn-sm" href="{{ route('admin.classes.export') }}">Xuất</a>
                    <form method="POST" action="{{ route('admin.classes.import') }}" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
                        @csrf
                        <input type="file" name="file" class="form-control form-control-sm" accept=".xlsx,.xls" required>
                        <button class="btn btn-outline-primary btn-sm" type="submit">Nhập</button>
                    </form>
                    <a class="btn btn-primary btn-sm" href="{{ route('admin.classes.create') }}">Thêm lớp</a>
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
                        <th>Ma lop</th>
                        <th>Ten lop</th>
                        <th>Nam hoc</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($classes as $class)
                        <tr>
                            <td>{{ $class->id }}</td>
                            <td>{{ $class->code }}</td>
                            <td>{{ $class->name }}</td>
                            <td>{{ $class->academic_year ?? '-' }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.classes.edit', $class) }}">Sua</a>
                                <form action="{{ route('admin.classes.destroy', $class) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Xóa lớp này?')">Xóa</button>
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
