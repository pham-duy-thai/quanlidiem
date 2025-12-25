@extends('layout2.theme')

@section('title', 'Bảng điều khiển giáo viên - Quản lý điểm thi')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Bảng điều khiển giáo viên</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Lớp giảng dạy</li>
    </ol>

    <div class="row">
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chalkboard-teacher me-1"></i>
                    Lớp đang phụ trách
                </div>
                <div class="card-body text-muted">
                    Xem danh sách phân công và kỳ thi theo lớp.
                </div>
                <div class="card-footer">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('teacher.scores.index') }}">Xem phân công</a>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-pen me-1"></i>
                    Nhập điểm
                </div>
                <div class="card-body text-muted">
                    Nhập điểm giữa kỳ/cuối kỳ theo môn và lớp.
                </div>
                <div class="card-footer">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('teacher.scores.index') }}">Nhập điểm</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
