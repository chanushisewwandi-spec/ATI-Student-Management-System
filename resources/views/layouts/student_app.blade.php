<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Portal')</title>
    <link rel="stylesheet" href="{{ asset('css/student_dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head>
<body>

    <div class="main-container">
        @include('student.partials.sidebar')

        <div class="content-area">
            <header class="header">
                <h1>@yield('header_title')</h1>
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn" style="background-color: #78013f;">Logout</button>
                </form>
            </header>

            <div class="page-content">
                @yield('content')
            </div>

        </div>
    </div>

</body>
</html>
