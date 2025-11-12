<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'isbn',
        'pages',
        'published_year',
        'publisher',
        'language',
        'cover_image',
        'average_rating',
        'ratings_count',
        'reviews_count',
        'is_featured',
    ];

    protected $casts = [
        'published_year' => 'integer',
        'pages' => 'integer',
        'average_rating' => 'decimal:2',
        'ratings_count' => 'integer',
        'reviews_count' => 'integer',
        'is_featured' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($book) {
            if (empty($book->slug)) {
                $book->slug = Str::slug($book->title);
            }
        });
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class, 'book_author')->withTimestamps();
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'book_category')->withTimestamps();
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_books')
            ->withPivot(['status', 'started_at', 'finished_at', 'current_page', 'notes'])
            ->withTimestamps();
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopePublishedInYear($query, int $year)
    {
        return $query->where('published_year', $year);
    }

    public function scopeByLanguage($query, string $language)
    {
        return $query->where('language', $language);
    }

    public function scopeHighlyRated($query, float $minRating = 4.0)
    {
        return $query->where('average_rating', '>=', $minRating);
    }

    // Helper Methods
    public function updateRatings(): void
    {
        $this->average_rating = $this->reviews()->avg('rating') ?? 0;
        $this->ratings_count = $this->reviews()->count();
        $this->reviews_count = $this->reviews()->whereNotNull('comment')->count();
        $this->save();
    }
}
