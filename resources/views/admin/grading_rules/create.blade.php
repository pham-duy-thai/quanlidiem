@extends('layout2.theme')

@section('title', 'Them cong thuc - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Them cong thuc tinh diem</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.grading-rules.index') }}">Cong thuc</a></li>
        <li class="breadcrumb-item active">Them moi</li>
    </ol>

    <div class="card mb-4">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.grading-rules.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Ten cong thuc</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Trong so giua ky</label>
                        <input type="number" name="midterm_weight" class="form-control" step="0.01" min="0" max="100"
                            value="{{ old('midterm_weight', 0.4) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Trong so cuoi ky</label>
                        <input type="number" name="final_weight" class="form-control" step="0.01" min="0" max="100"
                            value="{{ old('final_weight', 0.6) }}" required>
                    </div>
                    <div class="col-12">
                        <small class="text-muted">Trong so co the nhap 0-1 hoac 0-100 (vi du 0.4 hoac 40).</small>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nguong A</label>
                        <input type="number" name="grade_a_min" class="form-control" step="0.01" min="0" max="10"
                            value="{{ old('grade_a_min', 8.5) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nguong B</label>
                        <input type="number" name="grade_b_min" class="form-control" step="0.01" min="0" max="10"
                            value="{{ old('grade_b_min', 7.0) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nguong C</label>
                        <input type="number" name="grade_c_min" class="form-control" step="0.01" min="0" max="10"
                            value="{{ old('grade_c_min', 5.5) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nguong D</label>
                        <input type="number" name="grade_d_min" class="form-control" step="0.01" min="0" max="10"
                            value="{{ old('grade_d_min', 4.0) }}" required>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                {{ old('is_active') ? 'checked' : '' }}>
                            <label class="form-check-label">Dat lam cong thuc dang su dung</label>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Lưu</button>
                    <a class="btn btn-secondary" href="{{ route('admin.grading-rules.index') }}">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
