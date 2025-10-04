<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Cadastro</h1>

    <form action="{{ route('tarefas.store') }}" method="post">
        @csrf
        <label for="">tarefa</label>
        <input type="text" name="tarefa">
        <input type="submit" value="enviar">
    </form>
</body>
</html>