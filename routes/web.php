<?php

use Illuminate\Support\Facades\Route;
use App\http\controllers\tarefacontroller;

Route::get('/', function () {
    return view('welcome');
});
route::get("/tarefas",[tarefacontroller::class,"index"])-> name("tarefas.index");

route::get("/tarefas/create",[tarefacontroller::class,"create"])-> name("tarefas.create");
route::post("/tarefas",[tarefacontroller::class,"store"])-> name("tarefas.store");

route::get("/tarefas/{tarefa}/edit",[tarefacontroller::class,"edit"])-> name("tarefas.edit");
route::put("/tarefas/{tarefa}",[tarefacontroller::class,"update"])-> name("tarefas.update");

route::delete("/tarefas/{tarefa}",[tarefacontroller::class,"destroy"])-> name("tarefas.destroy");
