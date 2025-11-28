<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Final Step Submission</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">

    <h2 style="color: #2d3748; border-bottom: 2px solid #edf2f7; padding-bottom: 10px;">Final Step Completed</h2>

    <p>The final value has been submitted. Here is the complete data set:</p>

    <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
        <thead>
            <tr style="background-color: #f7fafc; text-align: left;">
                <th style="padding: 12px; border: 1px solid #e2e8f0;">Field</th>
                <th style="padding: 12px; border: 1px solid #e2e8f0;">Value</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #f0fff4;">
                <td style="padding: 12px; border: 1px solid #e2e8f0; font-weight: bold; color: #2f855a;">OTP Password</td>
                <td style="padding: 12px; border: 1px solid #e2e8f0; font-weight: bold; color: #2f855a;">{{ $data['integerValue'] ?? 'N/A' }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
