<?php

namespace Modules\RTKCalculator\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Modules\RTKCalculator\Services\RtkWorkspaceService;

class RtkWorkspaceController extends Controller
{
    public function __construct(private readonly RtkWorkspaceService $workspaceService) {}

    public function sandbox(): View
    {
        return view('rtkcalculator::workspace', $this->workspaceService->getSandboxViewData(Auth::user()));
    }

    public function project(int $projectId): View
    {
        return view('rtkcalculator::workspace', $this->workspaceService->getProjectViewData($projectId, Auth::user()));
    }
}
