<?php

namespace App\Http\Controllers\Api\V1\Admin\Page;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Admin\Page\PageResource;
use App\Services\Admin\Page\PageService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class TogglePageStatusController extends Controller
{
    use ApiResponse;

    public function __construct(protected PageService $pageService) {}

    public function __invoke(int $id): JsonResponse
    {
        $page = $this->pageService->toggleStatus($id);

        return $this->success(
            PageResource::make($page),
            __('page.status_toggled')
        );
    }
}
