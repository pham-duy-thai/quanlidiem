@extends('layout2.theme')

@section('title', 'Nhat ky diem - Quản lý điểm')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Nhat ky diem</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Lich su chinh sua diem</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-history me-1"></i>
            Lich su
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sinh vien</th>
                        <th>Mon hoc</th>
                        <th>Cu</th>
                        <th>Moi</th>
                        <th>Nguoi sua</th>
                        <th>Ghi chu</th>
                        <th>Thoi gian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($histories as $history)
                        <tr>
                            <td>{{ $history->id }}</td>
                            <td>{{ $history->score?->student?->user?->name }}</td>
                            <td>{{ $history->score?->exam?->subject?->name }}</td>
                            <td>
                                GK: {{ $history->old_midterm_score ?? '-' }} /
                                CK: {{ $history->old_final_score ?? '-' }} /
                                TB: {{ $history->old_average_score ?? '-' }}
                            </td>
                            <td>
                                GK: {{ $history->new_midterm_score ?? '-' }} /
                                CK: {{ $history->new_final_score ?? '-' }} /
                                TB: {{ $history->new_average_score ?? '-' }}
                            </td>
                            <td>{{ $history->changer?->name ?? '-' }}</td>
                            <td>{{ $history->note ?? '-' }}</td>
                            <td>{{ $history->created_at?->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-muted text-center">Chua co du lieu</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
