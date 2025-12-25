@extends('layout2.theme')

@section('title', 'Khieu nai diem - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Khieu nai diem</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Danh sach khieu nai</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="fas fa-comment-dots me-1"></i>Danh sach</span>
            <a class="btn btn-primary btn-sm" href="{{ route('student.appeals.create') }}">Tao khieu nai</a>
        </div>
        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Mon hoc</th>
                        <th>Hoc ky</th>
                        <th>Nam hoc</th>
                        <th>Trang thai</th>
                        <th>Phan hoi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($appeals as $appeal)
                        <tr>
                            <td>{{ $appeal->score?->exam?->subject?->name }}</td>
                            <td>{{ $appeal->score?->exam?->semester }}</td>
                            <td>{{ $appeal->score?->exam?->academic_year }}</td>
                            <td>{{ $appeal->status }}</td>
                            <td>{{ $appeal->response ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-muted text-center">Chua co khieu nai</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
