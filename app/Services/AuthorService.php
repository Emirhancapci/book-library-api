<?php

namespace App\Services;

use App\Models\Author;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class AuthorService
{
    public function createAuthor(array $data): Author
    {
        return DB::transaction(function () use ($data) {

            if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
                $data['photo'] = $data['photo']->store('authors/photos', 'public');
            }

            return Author::create($data);
        });
    }

    public function updateAuthor(Author $author, array $data): Author
    {
        return DB::transaction(function () use ($author, $data) {

            if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
                if ($author->photo) {
                    Storage::disk('public')->delete($author->photo);
                }

                $data['photo'] = $data['photo']->store('authors/photos', 'public');
            } else {
                unset($data['photo']);
            }

            $author->update($data);

            return $author->fresh();
        });
    }

    public function deleteAuthor(Author $author): bool
    {
        return DB::transaction(function () use ($author) {

            if ($author->photo) {
                Storage::disk('public')->delete($author->photo);
            }

            return $author->delete();
        });
    }

    public function getPopularAuthors(int $limit = 10)
    {
        return Author::withCount('books')
            ->having('books_count', '>', 0)
            ->orderBy('books_count', 'desc')
            ->limit($limit)
            ->get();
    }
}
