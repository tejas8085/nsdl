<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Documents - {{ $enduser->name }}</title>
    <style>
        body { font-family: sans-serif; }
        .doc { page-break-after: always; margin-bottom: 20px; }
        h2 { border-bottom: 1px solid #ccc; padding-bottom: 5px; }
        img { max-width: 100%; height: auto; }
    </style>
</head>
<body>
    <h1>All Documents - {{ $enduser->name }}</h1>

    @foreach($files as $type => $path)
        <div class="doc">
            <h2>{{ ucfirst(str_replace('_', ' ', $type)) }}</h2>
            @if(str_ends_with($path, '.pdf'))
                <p>[Embedded PDF not previewed, please see attachment]</p>
            @else
                <img src="{{ $path }}" alt="{{ $type }}">
            @endif
        </div>
    @endforeach
</body>
</html>
