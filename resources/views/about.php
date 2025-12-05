<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'About Us' ?> - TechTonicML</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            color: #333;
        }
        .container {
            max-width: 960px;
            margin: 0 auto;
            padding: 2rem;
        }
        .header {
            background-color: #ffffff;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }
        .content-section {
            background-color: #ffffff;
            padding: 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }
        .content-section h2 {
            color: #1a202c;
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .content-section p {
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        .footer {
            text-align: center;
            padding: 1.5rem;
            color: #718096;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="/">← Back to Home</a>
        <h1 class="text-2xl font-bold text-gray-800">About Us</h1>
    </div>

    <div class="container mt-8">
        <div class="content-section">
            <h2>Our Company: EthcoCoders</h2>
            <div id="ethcocoders-content">
                <?= $ethcocodersContent ?? '<p class="text-red-500">Content not available.</p>' ?>
            </div>
        </div>

        <div class="content-section">
            <h2>Natnael Ermiyas's Portfolio</h2>
            <div id="natnael-ermiyas-content">
                <?= $natnaelErmiyasContent ?? '<p class="text-red-500">Content not available.</p>' ?>
            </div>
        </div>
    </div>

    <div class="footer">
        &copy; <?= date('Y') ?> TechTonicML. All rights reserved.
    </div>


</body>
</html>