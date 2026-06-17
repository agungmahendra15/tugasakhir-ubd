<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Daftar Blog</title>

    <style>
        body {
            font-family: Arial;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
        }

        th {
            background: #eeeeee;
        }
    </style>
</head>

<body>

    <center>
        <h2>Daftar Blog</h2>
    </center>

    <table>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Judul</th>
            <th scope="col">Penulis</th>
            <th scope="col">Tag</th>
        </tr>

        @forelse ($posts as $post)
            <tr>
                <th scope="row">{{ $loop->iteration }}</th>
                <td>{{ $post->title }}</td>
                <td>{{ $post->user->name }}</td>
                <td>
                    @forelse ($post->tags as $tag)
                        <span class="badge text-bg-secondary">{{ $tag->name }}</span>
                    @empty
                        -
                    @endforelse
                </td>

            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">Belum ada blog.</td>
            </tr>
        @endforelse

    </table>

</body>

</html>
