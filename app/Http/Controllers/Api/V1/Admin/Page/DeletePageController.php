<?php

namespace App\Http\Controllers\Api\V1\Admin\Page;

use App\Http\Controllers\Controller;
use App\Services\Admin\Page\PageService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class DeletePageController extends Controller
{
    use ApiResponse;

    public function __construct(protected PageService $pageService) {}

    public function __invoke(int $id): JsonResponse
    {
        $this->pageService->delete($id);

        return $this->success(
            null,
            __('page.deleted')
        );
    }
}
