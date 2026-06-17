<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container pt-3">
        <div class="d-flex justify-content-between mb-3">
            <h1>Edit Blog</h1>
            <a href="{{ route('posts.table') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <form action="{{ route('posts.update', $post) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Judul</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ $post->title }}">
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">Isi Blog</label>
                <textarea class="form-control" id="content" name="content" rows="6">{{ $post->content }}</textarea>
            </div>

            <div class="mb-3">
                <label for="user_id" class="form-label">Penulis</label>
                <select class="form-select" id="user_id" name="user_id">
                    <option value="">Pilih penulis</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected($post->user_id == $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            @php
                $selectedTags = $post->tags->pluck('id')->toArray();
            @endphp

            <div class="mb-3">
                <label class="form-label">Tag</label>
                @foreach ($tags as $tag)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}"
                            id="tag-{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags))>
                        <label class="form-check-label" for="tag-{{ $tag->id }}">{{ $tag->nama }}</label>
                    </div>
                @endforeach
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
