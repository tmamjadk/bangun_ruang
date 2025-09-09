<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Matematika</title>
</head>

<body>
    <h1>Tabung</h1>
    <form action="{{ route('store_tabung') }}" method="post">
        @csrf
        <label for="">Jari-Jari</label>
        <input type="number" name="angka1">
        <br><br>
        <label for="">Tinggi</label>
        <input type="number" name="angka2">
        <br>
        <button type="submit">Prosess</button>
        <a href="{{ url()->previous() }}">Kembali</a>
    </form>

    <h3>Volume : {{ $volume ?? 0 }} </h3>
    <h3>Luas Permukaan : {{ $luas ?? 0 }} </h3>
</body>

</html>
