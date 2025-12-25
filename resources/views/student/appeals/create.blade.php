@extends('layout2.theme')

@section('title', 'Tao khieu nai - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Tao khieu nai</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('student.appeals.index') }}">Khieu nai</a></li>
        <li class="breadcrumb-item active">Tao moi</li>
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

            <form method="POST" action="{{ route('student.appeals.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Chon mon hoc</label>
                    <select name="score_id" class="form-select" required>
                        <option value="">-- Chon mon --</option>
                        @foreach ($scores as $score)
                            <option value="{{ $score->id }}" @selected(old('score_id') == $score->id)>
                                {{ $score->exam?->subject?->name }} ({{ $score->exam?->semester }}/{{ $score->exam?->academic_year }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ly do khieu nai</label>
                    <textarea name="reason" class="form-control" rows="4" required>{{ old('reason') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Gui khieu nai</button>
                <a class="btn btn-secondary" href="{{ route('student.appeals.index') }}">Hủy</a>
            </form>
        </div>
    </div>
</div>
@endsection
