<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #e8edf5 0%, #d0dbe8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .error-card {
            background: white;
            border-radius: 32px;
            padding: 60px 50px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.15);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        .error-icon {
            font-size: 80px;
            color: #6c7a8a;
            margin-bottom: 20px;
        }
        .error-code {
            font-size: 100px;
            font-weight: 800;
            color: #1a3c5c;
            line-height: 1;
            margin-bottom: 10px;
        }
        .error-title {
            font-size: 24px;
            font-weight: 700;
            color: #1f3a5c;
            margin-bottom: 12px;
        }
        .error-desc {
            color: #6a8aaa;
            font-size: 16px;
            margin-bottom: 30px;
        }
        .btn-back {
            background: linear-gradient(135deg, #1a3c5c 0%, #0f2c44 100%);
            color: white;
            border: none;
            padding: 12px 32px;
            border-radius: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px -8px rgba(26, 60, 92, 0.4);
            color: white;
        }
        .btn-back i {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon">
            <i class="fas fa-search"></i>
        </div>
        <div class="error-code">404</div>
        <div class="error-title">Halaman Tidak Ditemukan</div>
        <div class="error-desc">
            Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.
        </div>
        <a href="{{ url('/') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>
</body>
</html>