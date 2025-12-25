@extends('layout2.theme')

@section('title', 'Bảng điều khiển sinh viên - Quản lý điểm thi')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Bảng điều khiển sinh viên</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Bảng điểm cá nhân</li>
    </ol>

    <div class="row">
        <div class="col-lg-6">
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-user-graduate me-1"></i>
            Bảng điểm
        </div>
        <div class="card-body text-muted">
            Xem điểm từng môn, GPA và xếp loại.
        </div>
        <div class="card-footer">
            <a class="btn btn-sm btn-outline-primary" href="{{ route('student.transcript') }}">Xem bảng điểm</a>
        </div>
    </div>
        </div>
        <div class="col-lg-6">
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-comment-dots me-1"></i>
            Khiếu nại điểm
        </div>
        <div class="card-body text-muted">
            Gửi yêu cầu khiếu nại nếu có sai sót.
        </div>
        <div class="card-footer">
            <a class="btn btn-sm btn-outline-primary" href="{{ route('student.appeals.index') }}">Xem khiếu nại</a>
        </div>
    </div>
        </div>
    </div>
</div>
@endsection
