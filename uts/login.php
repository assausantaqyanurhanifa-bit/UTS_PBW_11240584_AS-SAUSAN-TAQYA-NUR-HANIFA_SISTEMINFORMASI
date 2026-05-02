<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .login-container { max-width: 400px; margin-top: 100px; }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="card shadow login-container">
        <div class="card-body p-4">
            <h3 class="text-center mb-4">Login Administrator</h3>
            
            <form method="post" action="loginsubmit.php">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input name="username" type="text" class="form-control" placeholder="Masukkan Username" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input name="pass" type="password" class="form-control" placeholder="Masukkan Password" required>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" name="Submit" class="btn btn-primary">Login</button>
                </div>
            </form>
            
        </div>
    </div>
</div>

</body>
</html>