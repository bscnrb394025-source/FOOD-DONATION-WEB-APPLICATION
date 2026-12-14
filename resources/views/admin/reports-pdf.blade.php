<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodShare Donation Report</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #333;
            background: #fff;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #198754;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #198754;
            margin-bottom: 5px;
            font-size: 32px;
        }

        .header p {
            color: #666;
        }

        h2 {
            color: #198754;
            margin-top: 30px;
            font-size: 20px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin: 20px 0;
        }

        .card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 18px 10px;
            text-align: center;
            background: #f8f9fa;
        }

        .card h3 {
            color: #198754;
            font-size: 25px;
            margin: 5px 0;
        }

        .card p {
            margin: 5px 0;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-bottom: 25px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #198754;
            color: white;
        }

        tr:nth-child(even) {
            background: #f8f9fa;
        }

        .no-data {
            text-align: center;
            color: #777;
            padding: 15px;
        }

        .print-button {
            background: #198754;
            color: white;
            padding: 12px 22px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
            margin-bottom: 20px;
        }

        .footer {
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 15px;
            margin-top: 40px;
            font-size: 12px;
            color: #777;
        }

        @media print {
            body {
                margin: 15px;
            }

            .print-button {
                display: none;
            }

            .card, table {
                break-inside: avoid;
            }

            h2 {
                break-after: avoid;
            }
        }

        @media screen and (max-width: 700px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            body {
                margin: 15px;
            }
        }
    </style>
</head>

<body>

    <button class="print-button" onclick="window.print()">
        Print / Save as PDF
    </button>

    <!-- Report Header -->
    <div class="header">
        <h1>FoodShare</h1>
        <h2>Donation Management Report</h2>
        <p>Food Donation and Redistribution System</p>
        <p>
            Report Generated:
            {{ now()->format('d M Y, H:i') }}
        </p>
    </div>

    <!-- Summary -->
    <h2>1. Donation Summary</h2>

    <div class="cards">

        <div class="card">
            <h3>{{ $stats['donations'] }}</h3>
            <p>Total Donations</p>
        </div>

        <div class="card">
            <h3>{{ $stats['completed'] }}</h3>
            <p>Completed Donations</p>
        </div>

        <div class="card">
            <h3>{{ $stats['pending'] }}</h3>
            <p>Pending Donations</p>
        </div>

        <div class="card">
            <h3>{{ $stats['users'] }}</h3>
            <p>Registered Users</p>
        </div>

    </div>

    <!-- Donations by Status -->
    <h2>2. Donations by Status</h2>

    <table>
        <thead>
            <tr>
                <th>Donation Status</th>
                <th>Total Donations</th>
            </tr>
        </thead>

        <tbody>
            @forelse($byStatus as $row)
                <tr>
                    <td>
                        {{ ucfirst(str_replace('_', ' ', $row->status)) }}
                    </td>
                    <td>{{ $row->total }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="no-data">
                        No donation status records available.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Donations by Food Type -->
    <h2>3. Donations by Food Type</h2>

    <table>
        <thead>
            <tr>
                <th>Food Type</th>
                <th>Total Donations</th>
            </tr>
        </thead>

        <tbody>
            @forelse($byFood as $row)
                <tr>
                    <td>{{ $row->food_type }}</td>
                    <td>{{ $row->total }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="no-data">
                        No food donation records available.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Donation Records -->
    <h2>4. Detailed Donation Records</h2>

    <table>
        <thead>
            <tr>
                <th>Donation ID</th>
                <th>Food Type</th>
                <th>Quantity</th>
                <th>Location</th>
                <th>Status</th>
                <th>Expiry Date</th>
            </tr>
        </thead>

        <tbody>
            @forelse($donations as $donation)
                <tr>
                    <td>{{ $donation->donation_id }}</td>

                    <td>{{ $donation->food_type }}</td>

                    <td>
                        {{ $donation->quantity }}
                        {{ $donation->unit }}
                    </td>

                    <td>{{ $donation->location }}</td>

                    <td>
                        {{ ucfirst(str_replace('_', ' ', $donation->status)) }}
                    </td>

                    <td>{{ $donation->expiry_date ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="no-data">
                        No donation records available.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>FoodShare - Reducing Food Waste Through Technology</p>
        <p>End of Report</p>
    </div>

</body>
</html>
