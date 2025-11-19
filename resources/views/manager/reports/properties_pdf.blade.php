<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Properties Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>Properties Report</h2>
    @if(!empty($name))
        <p><strong>Filtered by Name:</strong> {{ $name }}</p>
    @endif
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Location</th>
                <th>Tenants</th>
            </tr>
        </thead>
        <tbody>
            @forelse($properties as $i => $p)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->location ?? 'N/A' }}</td>
                    <td class="text-center">{{ $p->tenants_count ?? 0 }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No properties found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>Total Properties: {{ $properties->count() }}</p>

</body>
</html>
