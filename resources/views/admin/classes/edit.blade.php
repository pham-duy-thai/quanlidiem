@extends('layout2.theme')

@section('title', 'Cập nhật lop hoc - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Cập nhật lop hoc</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.classes.index') }}">Lop hoc</a></li>
        <li class="breadcrumb-item active">Cập nhật</li>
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

            <form method="POST" action="{{ route('admin.classes.update', $class) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Ma lop</label>
                        <input type="text" name="code" class="form-control" value="{{ old('code', $class->code) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Ten lop</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $class->name) }}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Nam hoc</label>
                        <input type="text" name="academic_year" class="form-control" value="{{ old('academic_year', $class->academic_year) }}">
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Cập nhật</button>
                    <a class="btn btn-secondary" href="{{ route('admin.classes.index') }}">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
