<h1>{{ $movie->title }}</h1>

<h3>Pilih Jam</h3>

<a href="{{ route('booking', [$movie->id, 1, '13:00']) }}">
    13:00
</a>

<br><br>

<a href="{{ route('booking', [$movie->id, 1, '15:00']) }}">
    15:00
</a>