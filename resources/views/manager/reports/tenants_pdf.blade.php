<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tenants Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        h2 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #333; padding: 6px 8px; text-align: left; }
        th { background-color: #eee; }
        .text-center { text-align: center; }
        p { margin: 2px 0; }
    </style>
</head>
<body>
    <h2>Tenants Report</h2>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Property</th>
                 <th>Unit</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tenants as $i => $t)
            <tr>
                <td class="text-center">{{ $i+1 }}</td>
                <td>{{ $t->user->name ?? 'N/A' }}</td>
                <td>{{ $t->user->phone ?? 'N/A' }}</td>
                <td>{{ $t->user->email ?? 'N/A' }}</td>
                <td>{{ $t->property->name ?? 'N/A' }}</td>
                <td>{{ $t->unit->unit_number ?? 'N/A' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No tenants found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <p>Total Tenants: {{ $tenants->count() }}</p>
</body>
</html>
