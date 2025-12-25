@extends('layout2.theme')

@section('title', 'Phân công giáo viên - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Phân công giáo viên</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Danh sách phân công</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="fas fa-clipboard-list me-1"></i>Danh sach</span>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.assignments.create') }}">Thêm phân công</a>
        </div>
        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            <table id="datatablesSimple" class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Giao vien</th>
                        <th>Mon hoc</th>
                        <th>Lop</th>
                        <th>Hoc ky</th>
                        <th>Nam hoc</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($assignments as $assignment)
                        <tr>
                            <td>{{ $assignment->id }}</td>
                            <td>{{ $assignment->teacher?->user?->name }}</td>
                            <td>{{ $assignment->subject?->name }}</td>
                            <td>{{ $assignment->classroom?->name }}</td>
                            <td>{{ $assignment->semester ?? '-' }}</td>
                            <td>{{ $assignment->academic_year ?? '-' }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.assignments.edit', $assignment) }}">Sua</a>
                                <form action="{{ route('admin.assignments.destroy', $assignment) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Xóa phân công này?')">Xóa</button>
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
