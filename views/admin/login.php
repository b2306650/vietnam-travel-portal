<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hệ thống Quản trị | Vietnam Travel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --neon-teal: #00f2ff;
            --neon-blue: #0066ff;
            --sand: #f4d35e;
            --road: #1e293b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Be Vietnam Pro', sans-serif; height: 100vh; overflow: hidden; display: flex; align-items: center; justify-content: center; background: #000; }

        /* --- 1. VIDEO BACKGROUND --- */
        .video-bg {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            z-index: 1; overflow: hidden;
        }
        .video-bg video {
            width: 100%; height: 100%; object-fit: cover;
            filter: brightness(0.5); /* Làm tối video để nổi bật khung đăng nhập */
        }
        .video-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.2); z-index: 2;
        }

        /* --- 2. ROAD & VAN (Lớp phía trên video) --- */
        .travel-layer {
            position: absolute; bottom: 0; width: 100%; z-index: 10;
        }
        .beach-sand { height: 100px; background: var(--sand); position: relative; border-top: 4px solid #ee9b00; box-shadow: 0 -10px 50px rgba(0,0,0,0.5); }
        .asphalt-road { position: absolute; top: 20px; width: 100%; height: 50px; background: var(--road); border-top: 2px solid #334155; border-bottom: 2px solid #334155; }
        .road-line { position: absolute; top: 50%; width: 100%; height: 2px; border-top: 2px dashed rgba(255,255,255,0.2); transform: translateY(-50%); }

        .moving-van {
            position: absolute; top: -15px; left: -200px;
            animation: driveVan 18s linear infinite; display: flex; flex-direction: column; align-items: center;
        }
        .van-body { font-size: 55px; color: #fff; text-shadow: 0 0 20px var(--neon-teal); }
        .van-wheels { display: flex; gap: 28px; margin-top: -10px; }
        .wheel { width: 14px; height: 14px; background: #111; border-radius: 50%; border: 2px dashed var(--neon-teal); animation: spinWheel 1s linear infinite; }

        /* --- 3. LOGIN CARD (GLASSMORPHISM) --- */
        .login-card {
            position: relative; z-index: 100;
            width: 420px; padding: 50px 40px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            border-radius: 40px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px rgba(0,0,0,0.6);
            text-align: center; color: #fff;
        }

        .login-card h1 { font-size: 30px; font-weight: 900; letter-spacing: 10px; margin-bottom: 40px; color: var(--neon-teal); text-shadow: 0 0 15px var(--neon-teal); }

        .input-group { margin-bottom: 25px; text-align: left; }
        .input-group label { display: block; font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; margin-bottom: 10px; letter-spacing: 1px; }
        .input-group input { width: 100%; padding: 15px; background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.1); border-radius: 15px; color: #fff; outline: none; transition: 0.3s; font-size: 16px; }
        .input-group input:focus { border-color: var(--neon-teal); box-shadow: 0 0 15px rgba(0, 242, 255, 0.3); background: rgba(255,255,255,0.12); }

        /* Nút Login 2 màu Neon Gradient */
        .btn-login {
            width: 100%; padding: 16px; margin-top: 10px;
            background: linear-gradient(90deg, var(--neon-teal), var(--neon-blue));
            border: none; border-radius: 50px;
            color: #fff; font-weight: 900; font-size: 16px;
            cursor: pointer; transition: 0.4s;
            box-shadow: 0 10px 20px rgba(0, 102, 255, 0.4);
        }
        .btn-login:hover { transform: translateY(-3px); box-shadow: 0 15px 35px var(--neon-teal); }

        .back-btn { margin-top: 25px; display: block; color: rgba(255,255,255,0.5); text-decoration: none; font-size: 13px; font-weight: 600; transition: 0.3s; }
        .back-btn:hover { color: #fff; }

        /* --- ANIMATIONS --- */
        @keyframes driveVan { from { left: -250px; } to { left: 110%; } }
        @keyframes spinWheel { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    </style>
</head>
<body>

    <!-- 1. VIDEO CÁ VOI BƠI -->
    <div class="video-bg">
        <video autoplay muted loop playsinline>
            <!-- Link video cá voi bơi dưới đại dương cực đẹp -->
            <source src="https://www.pinterest.com/pin/hnh-nn-ng-4k-ultra-hnh-nn-c-voi--2955556002826659/" type="video/mp4">
        </video>
        <div class="video-overlay"></div>
    </div>

    <!-- 3. KHUNG ĐĂNG NHẬP -->
    <div class="login-card">
        <h1>LOGIN</h1>
        <form method="post" action="/admin/login">
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Admin ID" autocomplete="off">
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>

            <button class="btn-login" type="submit">KHÁM PHÁ HỆ THỐNG</button>
        </form>
        <a href="/" class="back-btn"><i class="fas fa-arrow-left"></i> Quay lại trang chủ</a>
    </div>

</body>
</html>