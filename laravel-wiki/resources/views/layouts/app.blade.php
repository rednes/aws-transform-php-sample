<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' - ' : '' }}Wiki</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/wiki.css') }}">
</head>
<body>
    <header class="app-header text-center">
        <div class="container">
            @if (isset($back_link))
                <a href="{{ $back_link }}" class="back-link">{{ $back_link_text ?? 'ページ一覧に戻る' }}</a>
            @endif
            <h1>{{ $page_title ?? 'Wiki' }}</h1>
            @if (isset($subtitle))
                <p class="subtitle">{{ $subtitle }}</p>
            @endif
        </div>
    </header>

    <div class="container">
        @yield('content')
    </div>

    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
</body>
</html>
