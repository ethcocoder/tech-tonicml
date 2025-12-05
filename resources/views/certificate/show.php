<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate for <?= htmlspecialchars($studentName) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;700&display=swap');
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .certificate-container {
            background-color: #ffffff;
            border: 20px solid #ffd700; /* Gold border */
            padding: 50px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 900px;
            width: 100%;
            position: relative;
            overflow: hidden;
            background-image: url('/assets/images/certificate_bg.png'); /* Optional: add a subtle background pattern */
            background-size: cover;
            background-position: center;
        }
        .certificate-header {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            color: #8b4513; /* SaddleBrown */
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        .certificate-subheader {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 30px;
        }
        .certificate-body p {
            font-size: 1.2rem;
            line-height: 1.6;
            color: #555;
            margin-bottom: 15px;
        }
        .certificate-recipient {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            color: #0056b3; /* Darker Blue */
            margin: 40px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .certificate-course {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: #28a745; /* Green */
            margin-bottom: 30px;
        }
        .certificate-date {
            font-size: 1.1rem;
            color: #777;
            margin-top: 40px;
        }
        .certificate-signature {
            margin-top: 60px;
            display: flex;
            justify-content: space-around;
            align-items: flex-end;
        }
        .signature-block {
            text-align: center;
            border-top: 1px solid #aaa;
            padding-top: 10px;
            width: 30%;
        }
        .signature-block p {
            font-size: 1rem;
            color: #666;
        }
        .certificate-code {
            margin-top: 50px;
            font-size: 0.9rem;
            color: #999;
        }
        .print-button {
            margin-top: 30px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
        }
        @media print {
            body {
                background-color: #fff;
            }
            .certificate-container {
                border: none;
                box-shadow: none;
                padding: 0;
            }
            .print-button {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <h1 class="certificate-header">Certificate of Completion</h1>
        <p class="certificate-subheader">This certifies that</p>
        <h2 class="certificate-recipient"><?= htmlspecialchars($studentName) ?></h2>
        <p class="certificate-subheader">has successfully completed the course</p>
        <h3 class="certificate-course"><?= htmlspecialchars($courseName) ?></h3>
        <p class="certificate-date">on <?= htmlspecialchars($date) ?></p>

        <div class="certificate-signature">
            <div class="signature-block">
                <p>Natnael Ermiyas</p>
            </div>
            <div class="signature-block">
                <p>TechTonic Club</p>
            </div>
        </div>

        <p class="certificate-code">Certificate ID: <?= htmlspecialchars($certificateUniqueCode) ?></p>

        <button class="print-button" onclick="window.print()">Print Certificate</button>
    </div>
</body>
</html>
