<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Matematika</title>
</head>

<body>
    <h1>Balok</h1>
    <form action="{{ route('store_balok') }}" method="post">
        @csrf
        <label for="">Panjang</label>
        <input type="number" name="panjang">
        <br><br>
        <label for="">Lebar</label>
        <input type="number" name="lebar">
        <br><br>
        <label for="">Tinggi</label>
        <input type="number" name="tinggi">
        <br>
        <button type="submit">Prosess</button>
        <a href="{{ url()->previous() }}">Kembali</a>
    </form>

    <h3>Luas Permukaan : {{ $luas ?? 0 }} </h3>
    <h3>Volume : {{ $volume ?? 0 }} </h3>
</body>

</html>
