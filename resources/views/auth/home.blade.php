<!DOCTYPE html>
<html>
<head>
    <title>Auth System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
     <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            max-width: 400px;
            margin: 50px auto;
            border-radius: 15px;
        }
        .btn-toggle {
            width: 50%;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card shadow">
        <div class="card-body">
         {{-- Toggle Buttons --}}
            <div class="d-flex mb-3 ">
                <button class="btn btn-primary btn-toggle me-2" id="showLogin">Login</button>
                <button class="btn btn-outline-primary btn-toggle" id="showRegister">Register</button>
            </div>


            {{-- Login Form --}}
            <div id="loginForm">
                <h4 class="mb-3 text-center">Login</h4>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-success w-100">Login</button>
                </form>
            </div>

            {{-- Register Form (Hidden by default) --}}
            <div id="registerForm" style="display: none;">
                <h4 class="mb-3 text-center">Register</h4>
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Register</button>
                </form>
            </div>

            {{-- Show Errors --}}
            @if($errors->any())
                <div class="alert alert-danger mt-3">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>
    </div>


</div>

<script>
    document.getElementById('showLogin').addEventListener('click', function() {
        document.getElementById('loginForm').style.display = 'block';
        document.getElementById('registerForm').style.display = 'none';
        this.classList.add('btn-primary');
        this.classList.remove('btn-outline-primary');
        document.getElementById('showRegister').classList.remove('btn-primary');
        document.getElementById('showRegister').classList.add('btn-outline-primary');

    });

    document.getElementById('showRegister').addEventListener('click', function() {
        document.getElementById('registerForm').style.display = 'block';
        document.getElementById('loginForm').style.display = 'none';
        this.classList.add('btn-primary');
        this.classList.remove('btn-outline-primary');
        document.getElementById('showLogin').classList.remove('btn-primary');
        document.getElementById('showLogin').classList.add('btn-outline-primary');
    });
</script>

</body>
</html>
