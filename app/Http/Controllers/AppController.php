<?php

namespace App\Http\Controllers;

use App\Support\PmData;
use Illuminate\View\View;

class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Painel']);
    }

    public function projects(): View
    {
        return view('pages.app.projects', ['pageTitle' => 'Projetos']);
    }

    public function board(int $id): View
    {
        $project = PmData::project($id);

        return view('pages.app.board', [
            'pageTitle' => $project['name'] ?? 'Quadro',
            'projectId' => $id,
            'project' => $project,
        ]);
    }

    public function task(int $id): View
    {
        return view('pages.app.task', [
            'pageTitle' => 'Tarefa',
            'taskId' => $id,
        ]);
    }

    public function myTasks(): View
    {
        return view('pages.app.my-tasks', ['pageTitle' => 'Minhas tarefas']);
    }

    public function calendar(): View
    {
        return view('pages.app.calendar', ['pageTitle' => 'Calendário']);
    }

    public function timeline(): View
    {
        return view('pages.app.timeline', ['pageTitle' => 'Timeline']);
    }

    public function team(): View
    {
        return view('pages.app.team', ['pageTitle' => 'Equipe']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
