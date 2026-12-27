<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Only these columns may be mass-assigned.
    protected $fillable = ['name_ar', 'name_en', 'description_ar', 'description_en', 'price', 'image', 'is_best_seller', 'fabric', 'sizes', 'colors', 'stock', 'old_price', 'labor_cost'];

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    // Recipe: materials one piece uses (pivot qty = amount per piece).
    public function materials()
    {
        return $this->belongsToMany(Material::class)->withPivot('qty');
    }

    // Cost of the materials in one piece.
    public function materialsCost(): float
    {
        return round($this->materials->sum(fn ($m) => $m->cost * $m->pivot->qty), 2);
    }

    // Full cost of one piece: materials + workmanship.
    public function unitCost(): float
    {
        return round($this->materialsCost() + (float) $this->labor_cost, 2);
    }

    // Profit of one piece at the current price.
    public function profit(): float
    {
        return round((float) $this->price - $this->unitCost(), 2);
    }

    // Profit as a share of the selling price (margin).
    public function margin(): ?float
    {
        return $this->price > 0 ? round($this->profit() / $this->price * 100, 1) : null;
    }

    // Profit as a share of the cost (markup).
    public function markup(): ?float
    {
        return $this->unitCost() > 0 ? round($this->profit() / $this->unitCost() * 100, 1) : null;
    }

    // How many pieces the materials on hand can make. null = no recipe yet.
    public function canMake(): ?int
    {
        if ($this->materials->isEmpty()) {
            return null;
        }

        return (int) floor($this->materials->map(fn ($m) => $m->pivot->qty > 0 ? $m->stock / $m->pivot->qty : INF)->min());
    }

    // The material that runs out first.
    public function limitingMaterial(): ?Material
    {
        return $this->materials->filter(fn ($m) => $m->pivot->qty > 0)->sortBy(fn ($m) => $m->stock / $m->pivot->qty)->first();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->latest();
    }

    // Cast DB values to proper PHP types.
    protected $casts = ['price' => 'decimal:2', 'labor_cost' => 'float', 'is_best_seller' => 'boolean'];

    // Name in the current language, falling back to the other one.
    public function title(): string
    {
        $ar = app()->getLocale() === 'ar';

        return ($ar ? $this->name_ar : $this->name_en) ?: ($this->name_ar ?: $this->name_en);
    }

    // Description in the current language.
    public function about(): string
    {
        $ar = app()->getLocale() === 'ar';

        return ($ar ? $this->description_ar : $this->description_en) ?: ($this->description_ar ?: $this->description_en ?? '');
    }

    // WhatsApp order link with a message in the current language.
    public function whatsappUrl(): string
    {
        $text = __('wa_msg').' '.$this->title();

        return 'https://wa.me/'.config('asya.whatsapp').'?text='.rawurlencode($text);
    }

    // Approved reviews only. Load `reviews` first (->with('reviews')) to avoid extra queries.
    public function approvedReviews()
    {
        return $this->reviews->where('approved', true);
    }

    public function ratingCount(): int
    {
        return $this->approvedReviews()->count();
    }

    // Average stars (0 when nobody reviewed yet).
    public function ratingAvg(): float
    {
        return $this->ratingCount() ? round($this->approvedReviews()->avg('stars'), 1) : 0.0;
    }

    // Image URL: uploaded file, public/images file, or a full URL.
    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return self::publicUrl($this->image);
    }

    // Stored path -> URL. uploads/... = saved straight into public/ (no storage:link needed),
    // products/... = older uploads in storage, anything else = bundled photo or full URL.
    public static function publicUrl(string $path): string
    {
        return match (true) {
            str_starts_with($path, 'uploads/') => url('/'.$path),
            str_starts_with($path, 'products/') => url('/media/'.$path),
            default => img($path),
        };
    }

    // Save an uploaded photo directly into public/uploads/products and return its stored path.
    public static function storeUpload(\Illuminate\Http\UploadedFile $file): string
    {
        $dir = public_path('uploads/products');
        \Illuminate\Support\Facades\File::ensureDirectoryExists($dir, 0775);
        $name = \Illuminate\Support\Str::random(24).'.'.($file->guessExtension() ?: 'jpg');
        $file->move($dir, $name);

        return 'uploads/products/'.$name;
    }

    // Delete a photo file, but only files we uploaded ourselves (never the bundled site photos).
    public static function deleteUpload(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/products/') && ! str_contains($path, '..')) {
            @unlink(public_path($path));
        } elseif ($path && str_starts_with($path, 'products/') && ! str_contains($path, '..')) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($path);
        }
    }
}
