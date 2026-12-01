{{-- Open Graph page for a shared article: bots read the tags, people are redirected to the frontend. --}}
@php($p = $preview)
<!DOCTYPE html>
<html lang="{{ $p['locale'] }}" dir="{{ $p['locale'] === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $p['title'] }} · Tech Hub</title>
    <meta name="description" content="{{ $p['description'] }}">
    <link rel="canonical" href="{{ $p['url'] }}">

    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Tech Hub">
    <meta property="og:locale" content="{{ $p['locale'] === 'ar' ? 'ar_AR' : 'en_US' }}">
    <meta property="og:title" content="{{ $p['title'] }}">
    <meta property="og:description" content="{{ $p['description'] }}">
    <meta property="og:url" content="{{ $p['url'] }}">
    @if ($p['image'])
        <meta property="og:image" content="{{ $p['image'] }}">
    @endif
    @if ($p['published_at'])
        <meta property="article:published_time" content="{{ $p['published_at'] }}">
    @endif

    <meta name="twitter:card" content="{{ $p['image'] ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $p['title'] }}">
    <meta name="twitter:description" content="{{ $p['description'] }}">
    @if ($p['image'])
        <meta name="twitter:image" content="{{ $p['image'] }}">
    @endif

    <meta http-equiv="refresh" content="0; url={{ $p['url'] }}">
    <script>window.location.replace(@json($p['url']));</script>
</head>
<body style="font-family: system-ui, sans-serif; padding: 2rem;">
    <p><a href="{{ $p['url'] }}">{{ $p['title'] }}</a></p>
</body>
</html>
