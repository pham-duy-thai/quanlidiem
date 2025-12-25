@extends('layout2.theme')

@section('title', 'Cong thuc tinh diem - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Cong thuc tinh diem</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Danh sach cong thuc</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="fas fa-calculator me-1"></i>Danh sach</span>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.grading-rules.create') }}">Them cong thuc</a>
        </div>
        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Ten</th>
                        <th>Trong so</th>
                        <th>Nguong diem</th>
                        <th>Trang thai</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rules as $rule)
                        <tr>
                            <td>{{ $rule->name }}</td>
                            <td>
                                Giua ky {{ number_format(((float) $rule->midterm_weight) * 100, 0) }}% -
                                Cuoi ky {{ number_format(((float) $rule->final_weight) * 100, 0) }}%
                            </td>
                            <td>
                                A >= {{ $rule->grade_a_min }},
                                B >= {{ $rule->grade_b_min }},
                                C >= {{ $rule->grade_c_min }},
                                D >= {{ $rule->grade_d_min }}
                            </td>
                            <td>
                                @if ($rule->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary"
                                    href="{{ route('admin.grading-rules.edit', $rule) }}">Sua</a>
                                <form action="{{ route('admin.grading-rules.destroy', $rule) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit"
                                        onclick="return confirm('Xóa công thức này?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Chua co cong thuc</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
