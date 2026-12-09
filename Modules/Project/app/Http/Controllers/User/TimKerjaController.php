<?php

namespace Modules\Project\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Project\Models\Project;

class TimKerjaController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $projects = Project::forUser($user)
            ->with(['leader', 'participants'])
            ->latest()
            ->get();

        return view('project::tim-kerja.index', compact('projects'));
    }
}
