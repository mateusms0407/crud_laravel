<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .button{
            all: unset; 
            cursor: pointer; 
            display: inline-block; 
        }
    </style>
</head>
<body>
    <h1>Tarefas</h1>
    <ul>
        @foreach ($tarefas as $tarefa)
            <li>{{$tarefa->tarefa}} | <a href="{{ route('tarefas.edit' , $tarefa->id) }}">Editar</a> | <form action="{{ route('tarefas.destroy', $tarefa->id) }}" method="post">@method("delete") @csrf <input class="button" type="submit" value="Excluir"></form></li>
        @endforeach
    </ul>
    <a href="{{ route('tarefas.create') }}">criar tarefa</a>
    
</body>
</html>