<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal Sign In | InkAura Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 20px;
            font-family: 'Inter', sans-serif;
            color: #F8F4EA;
            background:
                radial-gradient(circle at 18% 22%, rgba(13, 94, 70, 0.42), transparent 44%),
                radial-gradient(circle at 82% 78%, rgba(217, 155, 38, 0.28), transparent 44%),
                #060908;
        }
        .adm-login-card {
            width: min(440px, 100%);
            background: rgba(10, 19, 16, 0.92);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(229, 185, 92, 0.40);
            border-radius: 20px;
            padding: 36px 32px;
            box-shadow: 0 28px 65px rgba(0, 0, 0, 0.65);
        }
        .form-control {
            background: rgba(6, 11, 9, 0.92) !important;
            border: 1px solid rgba(229, 185, 92, 0.38) !important;
            color: #FFFFFF !important;
            padding: 12px 14px;
            border-radius: 10px;
        }
        .form-control:focus {
            border-color: #F6CF6B !important;
            box-shadow: 0 0 0 3px rgba(229, 185, 92, 0.20) !important;
        }
        .btn-adm-login {
            background: linear-gradient(135deg, #0D5E46 0%, #B88322 52%, #F6CF6B 100%);
            color: #FFFFFF;
            border: 1px solid rgba(255, 232, 168, 0.70);
            border-radius: 999px;
            padding: 13px 20px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-size: 12.5px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            box-shadow: 0 12px 28px rgba(217, 155, 38, 0.32);
        }
        .btn-adm-login:hover {
            background: linear-gradient(135deg, #F8D46B 0%, #DF9B26 52%, #0F6B4E 100%);
            color: #FFFFFF;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="adm-login-card">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo.jpeg') }}" alt="InkAura" style="width:72px;height:72px;border-radius:50%;object-fit:cover;border:2px solid #E5B95C;margin-bottom:12px;">
            <div>
                <span style="display:inline-block;padding:5px 14px;border-radius:999px;background:rgba(229,185,92,0.14);border:1px solid rgba(229,185,92,0.45);color:#F6CF6B;font-size:10px;font-weight:700;letter-spacing:1.6px;text-transform:uppercase;">
                    <i class="fa-solid fa-shield-halved me-1"></i> Private Admin Portal
                </span>
            </div>
            <h1 style="font-family:'Cormorant Garamond',serif;font-weight:700;font-size:32px;margin:10px 0 4px;color:#FFFFFF;">Admin Sign In</h1>
            <p style="color:#CFC7B7;font-size:13px;margin:0;">Authorized governance for InkAura Studio</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2" style="font-size:13px;">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:11.5px;color:#FCE9B2;text-transform:uppercase;letter-spacing:1px;">Admin Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="form-control" placeholder="romfarcalliart@gmail.com">
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold" style="font-size:11.5px;color:#FCE9B2;text-transform:uppercase;letter-spacing:1px;">Password</label>
                <input type="password" name="password" required class="form-control" placeholder="Enter admin password">
            </div>

            <button type="submit" class="btn-adm-login w-100">
                Enter Admin Control Center <i class="fa-solid fa-arrow-right ms-1"></i>
            </button>
        </form>

        <div class="text-center mt-4 pt-3" style="border-top:1px solid rgba(229,185,92,0.22);font-size:12.5px;color:#CFC7B7;">
            Customer or Artist? <a href="{{ route('login') }}" style="color:#F6CF6B;font-weight:700;text-decoration:none;">Go to Storefront Sign In</a>
        </div>
    </div>
</body>
</html>
