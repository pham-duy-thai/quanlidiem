@extends('layout2.theme')

@section('title', 'Môn học - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Môn học</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Danh sách môn học</li>
    </ol>

    <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="fas fa-book me-1"></i>Danh sách</span>
                <div class="d-flex align-items-center gap-2">
                <a class="btn btn-outline-success btn-sm" href="{{ route('admin.subjects.export') }}">Xuất</a>
                <form method="POST" action="{{ route('admin.subjects.import') }}" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
                    @csrf
                    <input type="file" name="file" class="form-control form-control-sm" accept=".xlsx,.xls" required>
                    <button class="btn btn-outline-primary btn-sm" type="submit">Nhập</button>
                </form>
                <a class="btn btn-primary btn-sm" href="{{ route('admin.subjects.create') }}">Thêm môn học</a>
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
                        <th>Mã môn</th>
                        <th>Tên môn học</th>
                        <th>Số tín chỉ</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($subjects as $subject)
                        <tr>
                            <td>{{ $subject->id }}</td>
                            <td>{{ $subject->code }}</td>
                            <td>{{ $subject->name }}</td>
                            <td>{{ $subject->credits }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.subjects.edit', $subject) }}">Sửa</a>
                                <form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Xóa môn học này?')">Xóa</button>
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
