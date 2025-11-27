<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.partials/title-meta', ['title' => $title])
    @include('layouts.partials/head-css')
    <style>
      .sidebar-clean .logo-lg img { height: 24px; }
    </style>
</head>

<body data-menu-color="light" data-sidebar="default">
    <div id="app-layout">
        @include('layouts.partials/topbar')
        @include('layouts.partials/sidebar_clean')

        <div class="content-page">
            <div class="content">
                @yield('content')
            </div>
            @include('layouts.partials/footer')
        </div>
    </div>

    @include('layouts.partials/vendor')
</body>

</html>
