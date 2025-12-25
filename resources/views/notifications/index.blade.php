@extends('layout2.theme')

@section('title', 'Thông báo - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Thông báo</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Danh sách thông báo</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="fas fa-bell me-1"></i>Thông báo</span>
            @if (in_array(auth()->user()?->role, [\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_TEACHER], true))
                <a class="btn btn-primary btn-sm" href="{{ route('notifications.create') }}">Tạo thông báo</a>
            @endif
        </div>
        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Tiêu đề</th>
                        <th>Gửi bởi</th>
                        <th>Trạng thái</th>
                        <th>Thời gian</th>
                        <th>Nội dung</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($notifications as $notification)
                        <tr>
                            <td>{{ $notification->title }}</td>
                            <td>{{ $notification->sender?->name ?? 'System' }}</td>
                            <td>
                                @if ($notification->read_at)
                                <span class="badge bg-success">Đã đọc</span>
                                @else
                                    <span class="badge bg-warning text-dark">Chưa đọc</span>
                                @endif
                            </td>
                            <td>{{ $notification->created_at?->format('d/m/Y H:i') }}</td>
                            <td>{{ $notification->body }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Không có thông báo</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
