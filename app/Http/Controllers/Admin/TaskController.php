<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateRequest;
use App\Models\Activity;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;
use Spatie\Permission\Middleware\PermissionMiddleware;

class TaskController extends Controller implements  HasMiddleware
{

    public static function middleware(): array
    {
        return [
            // Koppel permissies aan methodes
            new Middleware(PermissionMiddleware::using('index task'), only:['index']),
            new Middleware(PermissionMiddleware::using('show task'), only:['show']),
            new Middleware(PermissionMiddleware::using('create task'), only:['create', 'store']),
            new Middleware(PermissionMiddleware::using('edit task'), only:['edit', 'update']),
            new Middleware(PermissionMiddleware::using('delete task'), only:['delete', 'destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::with('user', 'project', 'activity')->paginate(15);
        return view('admin.tasks.index', ['tasks' => $tasks]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $users = User::all();
        $activities = Activity::all();
        $projects =Project::all();

        return view('admin.tasks.create', ['users' => $users, 'activities' => $activities, 'projects' => $projects]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TaskStoreRequest $request)
    {
        $task = new Task();
        $task->task = $request->input('task');
        $task->begindate = $request->input('begindate');
        $task->enddate = $request->input('enddate');
        $task->user_id = $request->input('user_id');
        $task->project_id = $request->input('project_id');
        $task->activity_id = $request->input('activity_id');
        $task->save();

        return to_route('tasks.index')->with('status', "Taak: {$task->task} is aangemaakt");
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task): View
    {
        return view('admin.tasks.show', ['task' => $task, 'users' => User::all()]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        return view('admin.tasks.edit', [
            'users' => User::all(),
            'activities' => Activity::all(),
            'projects' => Project::all(),
            'task' => $task]);
    }

    public function update(TaskStoreRequest $request, Task $task)
    {
        $task->task = $request->input('task');
        $task->begindate = $request->input('begindate');
        $task->enddate = $request->input('enddate');
        $task->user_id = $request->input('user_id');
        $task->project_id = $request->input('project_id');
        $task->activity_id = $request->input('activity_id');
        $task->save();

        return to_route('tasks.index')->with('status', "Taak: {$task->task} is gewijzigd");
    }

    public function delete(Task $task)
    {
        return view('admin.tasks.delete', [
            'users' => User::all(),
            'activities' => Activity::all(),
            'projects' => Project::all(),
            'task' => $task]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();
        return to_route("tasks.index")->with('status', "Taak: {$task->task} is verwijderd" );
    }
}
