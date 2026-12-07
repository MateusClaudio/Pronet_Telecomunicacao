<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
        
        @vite([
            'resources/sass/app.scss',
            'resources/css/app.css',
            'resources/js/app.js',
            'resources/js/alerts.js',
            'resources/js/bootstrap.js',
            'resources/js/custom.js',
        ])
        <!-- CDN Select2 css -->
        <!-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/> -->

        <!-- Theme bootstrap -->
        <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"/> -->

        <!-- CDN jQuery -->
        <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> -->

        <!-- CDN Select2 js -->
        <!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->

        <!-- CDN SweetAlert2 
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->

        <title>Pronet | Telecomunicações</title>
    </head>
    <body style="background-color: #e7f0fd;">
        <header>
            <nav class="navbar navbar-light bg-light">
                <div class="container">
                    <a class="navbar-brand d-flex" href="{{ route('conta.index') }}">
                        <img src="{{ asset('images/favicon.ico')}}">
                        <h1 style="margin-left: 20px; 
                            font-size: 30px;">
                            Pronet - Subúrbio Telecomunicações
                        </h1>
                    </a>
                </div>
            </nav>
        </header>
        <main>
            <div class="container">
                @yield('content')
            </div>
        </main>
        <footer></footer>
    </body>
</html>