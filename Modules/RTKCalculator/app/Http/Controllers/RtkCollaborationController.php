<?php

namespace Modules\RTKCalculator\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\RTKCalculator\Http\Requests\SaveProjectRtkRequest;
use Modules\RTKCalculator\Http\Requests\StoreRtkCommentRequest;
use Modules\RTKCalculator\Services\RtkCollaborationService;

class RtkCollaborationController extends Controller
{
    public function __construct(private readonly RtkCollaborationService $collaborationService) {}

    public function save(SaveProjectRtkRequest $request, int $projectId): JsonResponse
    {
        $result = $this->collaborationService->saveProjection($projectId, Auth::user(), $request->validated());

        return response()->json($result['body'], $result['status']);
    }

    public function sync(Request $request, int $projectId): JsonResponse
    {
        $result = $this->collaborationService->syncProject(
            $projectId,
            Auth::user(),
            (int) $request->query('since_revision', 0),
            (string) $request->query('indicator', '')
        );

        return response()->json($result['body'], $result['status']);
    }

    public function comments(Request $request, int $projectId): JsonResponse
    {
        $result = $this->collaborationService->listComments(
            $projectId,
            Auth::user(),
            $request->query('status'),
            $request->query('indicator_id')
        );

        return response()->json($result['body'], $result['status']);
    }

    public function storeComment(StoreRtkCommentRequest $request, int $projectId): JsonResponse
    {
        $result = $this->collaborationService->createComment($projectId, Auth::user(), $request->validated());

        return response()->json($result['body'], $result['status']);
    }

    public function resolveComment(int $projectId, int $commentId): JsonResponse
    {
        $result = $this->collaborationService->toggleResolveComment($projectId, $commentId, Auth::user());

        return response()->json($result['body'], $result['status']);
    }

    public function deleteComment(int $projectId, int $commentId): JsonResponse
    {
        $result = $this->collaborationService->deleteComment($projectId, $commentId, Auth::user());

        return response()->json($result['body'], $result['status']);
    }
}
