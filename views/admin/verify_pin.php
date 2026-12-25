<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xác minh danh tính Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: sans-serif; background: #0f172a; height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; overflow: hidden; }
        .pin-bg { position: absolute; width: 100%; height: 100%; background: url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=1600') center/cover; filter: brightness(0.3); z-index: 1; }
        
        .pin-card { position: relative; z-index: 10; background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(20px); padding: 40px; border-radius: 30px; border: 1px solid rgba(255,255,255,0.1); text-align: center; color: #fff; width: 350px; box-shadow: 0 25px 50px rgba(0,0,0,0.5); }
        .lock-icon { font-size: 50px; color: #0d9488; margin-bottom: 20px; text-shadow: 0 0 20px rgba(13,148,136,0.5); }
        h2 { font-size: 20px; margin-bottom: 10px; letter-spacing: 1px; }
        p { font-size: 13px; opacity: 0.6; margin-bottom: 30px; }
        
        .pin-input { width: 100%; background: rgba(0,0,0,0.3); border: 2px solid rgba(255,255,255,0.1); padding: 15px; border-radius: 15px; color: #fff; font-size: 24px; text-align: center; letter-spacing: 10px; outline: none; transition: 0.3s; }
        .pin-input:focus { border-color: #0d9488; box-shadow: 0 0 15px rgba(13,148,136,0.3); }
        
        .btn-verify { width: 100%; margin-top: 20px; padding: 15px; background: #0d9488; border: none; border-radius: 15px; color: #fff; font-weight: 800; cursor: pointer; transition: 0.3s; }
        .btn-verify:hover { background: #14b8a6; transform: translateY(-3px); }
        
        .error-txt { color: #f43f5e; font-size: 13px; margin-top: 15px; display: block; }
    </style>
</head>
<body>
    <div class="pin-bg"></div>
    <div class="pin-card">
        <div class="lock-icon"><i class="fas fa-user-shield"></i></div>
        <h2>XÁC MINH MÃ PIN</h2>
        <p>Vui lòng nhập mã bảo mật để tiếp tục vào trang Quản trị.</p>

        <form method="POST" action="/admin/verify-pin">
            <input type="password" name="pin" class="pin-input" maxlength="6" placeholder="••••••" autofocus required>
            
            <?php if (isset($error)): ?>
                <span class="error-txt"><i class="fas fa-times-circle"></i> <?= $error ?></span>
            <?php endif; ?>

            <button type="submit" class="btn-verify">XÁC NHẬN TRUY CẬP</button>
        </form>
    </div>
</body>
</html>