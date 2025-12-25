@extends('layout2.theme')

@section('title', 'Khieu nai diem - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Khieu nai diem</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Danh sach khieu nai</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-comment-dots me-1"></i>
            Danh sach
        </div>
        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sinh vien</th>
                        <th>Mon hoc</th>
                        <th>Hoc ky</th>
                        <th>Trang thai</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($appeals as $appeal)
                        <tr>
                            <td>{{ $appeal->id }}</td>
                            <td>{{ $appeal->student?->user?->name }}</td>
                            <td>{{ $appeal->score?->exam?->subject?->name }}</td>
                            <td>{{ $appeal->score?->exam?->semester }}/{{ $appeal->score?->exam?->academic_year }}</td>
                            <td>{{ $appeal->status }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.appeals.edit', $appeal) }}">Xu ly</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-muted text-center">Chua co du lieu</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
