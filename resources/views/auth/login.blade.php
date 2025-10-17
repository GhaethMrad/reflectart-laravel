<!DOCTYPE html>
<html>

<head>
    <title> Login </title>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets_Login/css/style.css') }}">
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a81368914c.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" href="{{ asset('assets_Dashboard/img/kaiadmin/logo_light.svg') }}" type="image/x-icon" />


</head>

<body>

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: "Erorr!",
                    html: `{!! implode('<br>', $errors->all()) !!}`,
                    icon: "error",
                    confirmButtonText: "OK",
                    confirmButtonColor: "#d33"
                });
            });
        </script>
    @endif

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: "Success!",
                    html: `<p>{{ session('success') }}</p>`,
                    icon: "success",
                    confirmButtonText: "Done",
                    confirmButtonColor: "#3085d6"
                });
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: "Error!",
                    html: `<p>{{ session('error') }}</p>`,
                    icon: "error",
                    confirmButtonText: "OK",
                    confirmButtonColor: "#d33"
                });
            });
        </script>
    @endif


    <img class="wave" src="{{ asset('assets_Login/img/wave.svg') }}">

    <div class="container">
        <div class="img">
            {{-- <img src="{{asset('assets_Login/img/bg.svg')}}"> --}}
        </div>
        <div class="login-content">
            <form action="{{ url('login') }}" method="POST">
                @csrf
                <img src="{{ asset('assets_Login/img/old_logo.png') }}">
                <h2 class="title">welcome</h2>
                <div class="input-div one">
                    <div class="i">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="div">
                        <h5>Username</h5>
                        <input type="text" class="input" id="username" name="username" required>

                    </div>
                </div>
                <div class="input-div pass">
                    <div class="i">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="div">
                        <h5>Password</h5>
                        <input type="password" class="input" id="password" name="password" required>
                    </div>
                </div>
                <input type="submit" class="btn" value="Login">
            </form>
        </div>
    </div>


    <script type="text/javascript" src="{{ asset('assets_Login/js/main.js') }}"></script>

</body>

</html>
