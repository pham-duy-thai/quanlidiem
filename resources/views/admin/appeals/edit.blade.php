@extends('layout2.theme')

@section('title', 'Xu ly khieu nai - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Xu ly khieu nai</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.appeals.index') }}">Khieu nai</a></li>
        <li class="breadcrumb-item active">Xu ly</li>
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

            <div class="mb-3">
                <strong>Sinh vien:</strong> {{ $appeal->student?->user?->name }}<br>
                <strong>Mon hoc:</strong> {{ $appeal->score?->exam?->subject?->name }}<br>
                <strong>Hoc ky:</strong> {{ $appeal->score?->exam?->semester }}/{{ $appeal->score?->exam?->academic_year }}
            </div>
            <div class="mb-3">
                <strong>Ly do:</strong>
                <div class="border rounded p-2 bg-light">{{ $appeal->reason }}</div>
            </div>

            <form method="POST" action="{{ route('admin.appeals.update', $appeal) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Trang thai</label>
                    <select name="status" class="form-select" required>
                        <option value="pending" @selected(old('status', $appeal->status) === 'pending')>pending</option>
                        <option value="approved" @selected(old('status', $appeal->status) === 'approved')>approved</option>
                        <option value="rejected" @selected(old('status', $appeal->status) === 'rejected')>rejected</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phan hoi</label>
                    <textarea name="response" class="form-control" rows="4">{{ old('response', $appeal->response) }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Cập nhật</button>
                <a class="btn btn-secondary" href="{{ route('admin.appeals.index') }}">Hủy</a>
            </form>
        </div>
    </div>
</div>
@endsection
