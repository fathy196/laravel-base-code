<?php

namespace App\Http\Controllers\Api\V1\Admin\Page;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Admin\Page\PageListResource;
use App\Services\Admin\Page\PageService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ListPagesController extends Controller
{
    use ApiResponse;

    public function __construct(protected PageService $pageService) {}

    public function __invoke(Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 15);
        $pages = $this->pageService->list($request->all(), $perPage);

        return $this->success(
            PageListResource::collection($pages),
            __('page.retrieved')
        );
    }
}
