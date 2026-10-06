<?php

namespace App\Http\Controllers\Api\V1\Admin\Page;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\Page\StorePageRequest;
use App\Http\Resources\Api\V1\Admin\Page\PageResource;
use App\Services\Admin\Page\PageService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class StorePageController extends Controller
{
    use ApiResponse;

    public function __construct(protected PageService $pageService) {}

    public function __invoke(StorePageRequest $request): JsonResponse
    {
        $page = $this->pageService->store($request->validated());

        return $this->success(
            PageResource::make($page),
            __('page.created'),
            201
        );
    }
}
