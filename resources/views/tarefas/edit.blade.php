<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar</h1>

    <form action="{{ route('tarefas.update', $tarefas->id) }}" method="post">
        @method("put")
        @csrf
        <input type="text" name="tarefa" value="{{$tarefas->tarefa}}">
        <input type="submit" value="enviar">
    </form>
</body>
</html>