<!DOCTYPE html>
<html>
<head>

    <title>
        Attendance Report
    </title>

    <style>

        body {
            font-family: sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 8px;
            font-size: 12px;
        }

        h2 {
            margin-bottom: 20px;
        }

    </style>

</head>
<body>

    <h2>
        Attendance Report
    </h2>

    <table>

        <thead>

            <tr>

                <th>No</th>
                <th>Employee</th>
                <th>Date</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            @foreach($attendances as $attendance)

            <tr>

                <td>
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ $attendance->employee->name }}
                </td>

                <td>
                    {{ $attendance->attendance_date }}
                </td>

                <td>
                    {{ $attendance->check_in }}
                </td>

                <td>
                    {{ $attendance->check_out }}
                </td>

                <td>
                    {{ $attendance->status }}
                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</body>
</html>