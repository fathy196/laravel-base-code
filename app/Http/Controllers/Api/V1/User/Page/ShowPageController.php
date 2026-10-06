<?php

namespace App\Http\Controllers\Api\V1\User\Page;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\User\Page\PageResource;
use App\Services\User\Page\PageService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class ShowPageController extends Controller
{
    use ApiResponse;

    public function __construct(protected PageService $pageService) {}

    public function __invoke(string $key): JsonResponse
    {
        $page = $this->pageService->findByKey($key);

        return $this->success(
            PageResource::make($page),
            __('page.retrieved')
        );
    }
}
