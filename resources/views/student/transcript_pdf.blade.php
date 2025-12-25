<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Bảng điểm cá nhân</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        h1 { font-size: 18px; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background: #f2f2f2; }
        .meta { margin-bottom: 12px; }
    </style>
</head>
<body>
    <h1>Bảng điểm cá nhân</h1>
    <div class="meta">
        GPA: {{ $gpa !== null ? $gpa : '-' }} |
        Tổng tín chỉ: {{ $totalCredits }}
        | Xếp loại: {{ $standing }}
    </div>
    <table>
        <thead>
            <tr>
                <th>Mon hoc</th>
                <th>Tin chi</th>
                <th>Hoc ky</th>
                <th>Nam hoc</th>
                <th>Giua ky</th>
                <th>Cuoi ky</th>
                <th>Trung binh</th>
                <th>Xep loai</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($scores as $score)
                <tr>
                    <td>{{ $score->exam?->subject?->name }}</td>
                    <td>{{ $score->exam?->subject?->credits }}</td>
                    <td>{{ $score->exam?->semester }}</td>
                    <td>{{ $score->exam?->academic_year }}</td>
                    <td>{{ $score->midterm_score ?? '-' }}</td>
                    <td>{{ $score->final_score ?? '-' }}</td>
                    <td>{{ $score->average_score ?? '-' }}</td>
                    <td>{{ $score->grade ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Chưa có điểm</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
