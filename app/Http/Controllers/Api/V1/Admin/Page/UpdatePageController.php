<?php

namespace App\Http\Controllers\Api\V1\Admin\Page;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\Page\UpdatePageRequest;
use App\Http\Resources\Api\V1\Admin\Page\PageResource;
use App\Services\Admin\Page\PageService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class UpdatePageController extends Controller
{
    use ApiResponse;

    public function __construct(protected PageService $pageService) {}

    public function __invoke(UpdatePageRequest $request, int $id): JsonResponse
    {
        $page = $this->pageService->update($id, $request->validated());

        return $this->success(
            PageResource::make($page),
            __('page.updated')
        );
    }
}
