@extends('layout2.theme')

@section('title', 'Ky thi - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Ky thi</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Danh sach ky thi</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="fas fa-clipboard-check me-1"></i>Danh sach</span>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.exams.create') }}">Them ky thi</a>
        </div>
        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            <table id="datatablesSimple" class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Mon</th>
                        <th>Lop</th>
                        <th>Giao vien</th>
                        <th>Hoc ky</th>
                        <th>Nam hoc</th>
                        <th>Mo tu</th>
                        <th>Dong</th>
                        <th>Trang thai</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($exams as $exam)
                        @php
                            $status = $exam->entryStatus();
                        @endphp
                        <tr>
                            <td>{{ $exam->id }}</td>
                            <td>{{ $exam->subject?->name }}</td>
                            <td>{{ $exam->classroom?->name }}</td>
                            <td>{{ $exam->teacher?->user?->name ?? '-' }}</td>
                            <td>{{ $exam->semester }}</td>
                            <td>{{ $exam->academic_year }}</td>
                            <td>{{ $exam->entry_open_at?->format('Y-m-d H:i') ?? '-' }}</td>
                            <td>{{ $exam->entry_close_at?->format('Y-m-d H:i') ?? '-' }}</td>
                            <td>
                                @switch($status)
                                    @case('locked')
                                        <span class="badge bg-secondary">Da khoa</span>
                                        @break
                                    @case('not_started')
                                        <span class="badge bg-info">Chua mo</span>
                                        @break
                                    @case('closed')
                                        <span class="badge bg-warning text-dark">Da dong</span>
                                        @break
                                    @case('open')
                                        <span class="badge bg-success">Mo</span>
                                        @break
                                    @default
                                        <span class="badge bg-primary">Thu cong</span>
                                @endswitch
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.exams.edit', $exam) }}">Sua</a>
                                <a class="btn btn-sm btn-outline-success" href="{{ route('admin.exams.export', $exam) }}">Xuất</a>
                                @if ($exam->is_locked)
                                    <form action="{{ route('admin.exams.unlock', $exam) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-secondary" type="submit">Mo khoa</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.exams.lock', $exam) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-warning" type="submit">Khoa</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.exams.destroy', $exam) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Xóa kỳ thi này?')">Xóa</button>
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
