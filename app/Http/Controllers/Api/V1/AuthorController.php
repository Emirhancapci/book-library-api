<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Author\StoreAuthorRequest;
use App\Http\Requests\Api\V1\Author\UpdateAuthorRequest;
use App\Http\Resources\V1\AuthorCollection;
use App\Http\Resources\V1\AuthorResource;
use App\Models\Author;
use App\Services\AuthorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function __construct(
        private AuthorService $authorService
    ) {}

    public function index(Request $request): AuthorCollection
    {
        $authors = Author::paginate($request->integer('per_page', 10));

        return new AuthorCollection($authors);
    }

    public function store(StoreAuthorRequest $request): JsonResponse
    {
        $author = $this->authorService->createAuthor($request->validated());

        return response()->json([
            'message' => 'Yazar başarıyla oluşturuldu',
            'data' => new AuthorResource($author),
        ], 201);
    }

    public function show(Author $author): JsonResponse
    {
        $author->load(['books.categories']);

        return response()->json([
            'data' => new AuthorResource($author),
        ]);
    }

    public function update(UpdateAuthorRequest $request, Author $author): JsonResponse
    {
        $author = $this->authorService->updateAuthor($author, $request->validated());

        return response()->json([
            'message' => 'Yazar başarıyla güncellendi',
            'data' => new AuthorResource($author),
        ]);
    }

    public function destroy(Author $author): JsonResponse
    {
        $this->authorService->deleteAuthor($author);

        return response()->json([
            'message' => 'Yazar başarıyla silindi',
        ]);
    }

    public function popular(): JsonResponse
    {
        $authors = $this->authorService->getPopularAuthors();

        return response()->json([
            'data' => AuthorResource::collection($authors),
        ]);
    }
}
