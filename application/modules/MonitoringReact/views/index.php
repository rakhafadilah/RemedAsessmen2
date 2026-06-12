<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Traffic Cam - React Development Mode</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f0f2f5; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align: center; max-width: 400px; }
        .btn { display: inline-block; background: #4a90e2; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: bold; margin-top: 20px; }
        code { background: #eee; padding: 4px 8px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="card">
        <div style="font-size: 50px; margin-bottom: 10px;">⚛️</div>
        <h2 style="color: #61dafb; margin-top: 0;">React.js System Detected</h2>
        <p>Aplikasi ini telah bermigrasi sepenuhnya ke <b>React JS + Vite</b>. Dashboard PHP lama telah dinonaktifkan.</p>
        <p>Untuk menjalankan aplikasi, silakan buka terminal dan jalankan:</p>
        <code style="display: block; background: #282c34; color: #61dafb; padding: 15px; border-radius: 8px; font-family: monospace;">npm run dev</code>
        <br>
        <div style="border-top: 1px solid #eee; padding-top: 20px; color: #888; font-size: 13px;">
            Menunggu koneksi dari server Vite di port 5173...
        </div>
    </div>

    <script>
        // Mencoba mendeteksi apakah server Vite menyala
        fetch('http://localhost:5173/', { mode: 'no-cors' })
            .then(() => {
                // Jika menyala, langsung pindah otomatis
                window.location.href = "http://localhost:5173/dashboard";
            })
            .catch(() => {
                console.log("Vite server is not running yet.");
            });
    </script>
</body>
</html>
