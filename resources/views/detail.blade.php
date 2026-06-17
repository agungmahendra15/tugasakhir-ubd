<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blog Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container pt-3">
        <div class="d-flex gap-2 mb-3">
            <a href="{{ route('posts.index') }}" class="btn btn-primary">Home</a>
            <a href="{{ route('posts.table') }}" class="btn btn-secondary">Tabel</a>
            <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Edit</a>
        </div>
        <h1>{{ $post->title }}</h1>

        <p>{{ $post->content }}</p>
        <p>Ditulis Oleh: {{ $post->user->name }}</p>
        @if ($post->tags->isNotEmpty())
            <p>
                Tag:
                @foreach ($post->tags as $tag)
                    <span class="badge text-bg-secondary">{{ $tag->nama }}</span>
                @endforeach
            </p>
        @endif
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
