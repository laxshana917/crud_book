<!DOCTYPE html>
<html>

<head>
    <title>Simple Library</title>
</head>

<body>
    <div style="width: 900px; margin: 0 auto;
    display:grid;">
        <h1>Simple Library</h1>
        @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
        @endif
        @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
        @endif

        @yield('content')
    </div>
</body>

</html>