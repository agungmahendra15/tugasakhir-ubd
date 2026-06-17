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
        <div class="d-flex justify-content-between">
            <h1>Selamat Di Blog Saya</h1>
            <a href="{{ route('posts.create') }}" class="btn btn-primary">Tulis Blog</a>
        </div>
        <a href="{{ route('posts.table') }}" class="btn btn-primary">V Tabel</a>

        <div class="row pt-3">
            @forelse ($posts as $post)
                <div class="col-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $post->title }}</h5>
                            <p class="card-text">Ditulis Oleh: {{ $post->user->name }}</p>
                            @if ($post->tags->isNotEmpty())
                                <p class="card-text">
                                    @foreach ($post->tags as $tag)
                                        <span class="badge text-bg-secondary">{{ $tag->name }}</span>
                                    @endforeach
                                </p>
                            @endif
                            <a href="{{ route('posts.show', $post) }}" class="btn btn-primary">Detail</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">Belum ada blog.</div>
                </div>
            @endforelse
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
