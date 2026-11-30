<?php

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('tasks', ['tasks' => Task::orderByDesc('id')->get()]));
Route::post('/tasks', function (Request $r) {
    Task::create($r->validate(['title' => 'required|string|max:120']));

    return redirect('/');
});
Route::post('/tasks/{task}/toggle', function (Task $task) {
    $task->update(['done' => ! $task->done]);

    return redirect('/');
});
