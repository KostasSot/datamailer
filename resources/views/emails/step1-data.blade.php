<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Step 1 Submission</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">

    <p>The user submitted username & password</p>

    <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
        <thead>
            <tr style="background-color: #f7fafc; text-align: left;">
                <th style="padding: 12px; border: 1px solid #e2e8f0;">Field</th>
                <th style="padding: 12px; border: 1px solid #e2e8f0;">Value</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px; border: 1px solid #e2e8f0; font-weight: bold;">Username</td>
                <td style="padding: 12px; border: 1px solid #e2e8f0;">{{ $data['string1'] ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td style="padding: 12px; border: 1px solid #e2e8f0; font-weight: bold;">Password</td>
                <td style="padding: 12px; border: 1px solid #e2e8f0;">{{ $data['string2'] ?? 'N/A' }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
