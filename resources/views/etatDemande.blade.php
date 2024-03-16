<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    test
    @if($cand->id_instance == 1)
    <h2>Votre demande est</h2> {{$cand->etat}}
    @endif
</body>
</html>