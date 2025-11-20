<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Dashboard 
        </title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />

       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

                    <!-- Add jQuery from CDN -->
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <!-- Then load your custom script -->
            <script src="/js/user.js"></script>



        <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />

        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        @include('layouts.header')

        

        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                @include('layouts.sidebar')
            </div>
            <div id="layoutSidenav_content">
        <main>
                    @yield('content')
        </main>

                @include('layouts.footer')
            </div>
        </div>
       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        <script>
            // Sidebar toggle - IMPORTANT: Run this first
            document.addEventListener('DOMContentLoaded', function() {
                console.log('DOM Loaded - Setting up sidebar toggle');
                
                const sidebarToggle = document.getElementById('sidebarToggle');
                if (sidebarToggle) {
                    console.log('Sidebar toggle button found');
                    sidebarToggle.addEventListener('click', function(e) {
                        console.log('Sidebar toggle clicked');
                        e.preventDefault();
                        document.body.classList.toggle('sb-sidenav-toggled');
                        console.log('Body classes:', document.body.className);
                    });
                } else {
                    console.log('Sidebar toggle button NOT found');
                }

                // Load user data
                fetch('{{ route("api.users") }}')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.currentUser) {
                            document.getElementById('userNameDisplay').textContent = data.currentUser.username;
                        }
                    })
                    .catch(error => console.error('Error loading user:', error));
            });

            // Logout function
            function logoutUser(event) {
                event.preventDefault();
                fetch('{{ route("api.logout") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = '{{ route("login") }}';
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        </script>
        @stack('scripts')
    </body>
    
</html>
