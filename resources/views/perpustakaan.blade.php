<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Perpustakaan Digital Cendekia</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            color: #333;
        }

        .header {
            background-color: #1f2937;
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0 0 10px;
        }

        .header p {
            margin: 0;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .book-card {
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .book-card:hover {
            transform: translateY(-5px);
        }

        .book-cover {
            width: 100%;
            height: 280px;
            object-fit: cover;
            background-color: #e5e7eb;
        }

        .no-cover {
            width: 100%;
            height: 280px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #e5e7eb;
            color: #6b7280;
            font-size: 18px;
        }

        .book-content {
            padding: 20px;
        }

        .book-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .book-info {
            margin: 8px 0;
        }

        .status {
            display: inline-block;
            margin-top: 12px;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
        }

        .tersedia {
            background-color: #d1fae5;
            color: #065f46;
        }

        .habis {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Perpustakaan Digital Cendekia</h1>
        <p>Daftar Koleksi Buku</p>
    </div>

    <div class="container">
        <div class="book-grid">

            @foreach ($books as $book)

                <div class="book-card">

                    @if ($book->cover)

                        <img
                            src="{{ asset('storage/' . $book->cover) }}"
                            alt="{{ $book->title }}"
                            class="book-cover"
                        >

                    @else

                        <div class="no-cover">
                            Tidak Ada Sampul
                        </div>

                    @endif

                    <div class="book-content">

                        <div class="book-title">
                            {{ $book->title }}
                        </div>

                        <div class="book-info">
                            <strong>Penulis:</strong>
                            {{ $book->author }}
                        </div>

                        <div class="book-info">
                            <strong>Kategori:</strong>
                            {{ $book->category }}
                        </div>

                        <div class="book-info">
                            <strong>Tahun:</strong>
                            {{ $book->publication_year }}
                        </div>

                        <div class="book-info">
                            <strong>Stok:</strong>
                            {{ $book->stock }}
                        </div>

                        @if ($book->stock > 0)

                            <span class="status tersedia">
                                Tersedia
                            </span>

                        @else

                            <span class="status habis">
                                Habis
                            </span>

                        @endif

                    </div>

                </div>

            @endforeach

        </div>
    </div>

</body>
</html>