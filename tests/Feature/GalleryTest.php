<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Artisan::call('migrate:fresh', ['--force' => true]);
    }

    private function admin(): static
    {
        return $this->withSession(['asya_admin' => true]);
    }

    public function test_new_main_photo_replaces_the_old_one_and_is_saved_straight_into_public(): void
    {
        $p = Product::create(['name_ar' => 'إسدال', 'price' => 500, 'image' => 'p1.jpg']);

        $this->admin()->put('/admin/products/'.$p->id, ['name_ar' => 'إسدال', 'price' => 500, 'main_image' => UploadedFile::fake()->image('new.jpg', 600, 800)])->assertSessionHasNoErrors();

        $p->refresh();
        $this->assertStringStartsWith('uploads/products/', $p->image);
        $this->assertSame(url('/'.$p->image), $p->imageUrl());
        $this->assertFileExists(public_path($p->image)); // saved straight into public/, no storage:link involved

        // saving a second photo deletes the first file
        $first = $p->image;
        $this->admin()->put('/admin/products/'.$p->id, ['name_ar' => 'إسدال', 'price' => 500, 'main_image' => UploadedFile::fake()->image('b.jpg')]);
        $this->assertFileDoesNotExist(public_path($first));

        Product::deleteUpload($p->fresh()->image);
    }

    public function test_make_main_swaps_extra_photo_with_main(): void
    {
        $p = Product::create(['name_ar' => 'إسدال', 'price' => 500, 'image' => 'p1.jpg']);
        $img = ProductImage::create(['product_id' => $p->id, 'path' => 'p2.jpg']);

        $this->admin()->post('/admin/images/'.$img->id.'/main')->assertSessionHas('ok');

        $this->assertSame('p2.jpg', $p->fresh()->image);
        $this->assertSame('p1.jpg', $img->fresh()->path);
    }

    public function test_media_route_refuses_path_tricks(): void
    {
        $this->get('/media/products/..%2F..%2F.env')->assertNotFound();
        $this->get('/media/products/missing.jpg')->assertNotFound();
    }

    public function test_stars_count_only_approved_reviews(): void
    {
        $p = Product::create(['name_ar' => 'إسدال', 'price' => 500, 'image' => 'p1.jpg']);
        Review::create(['product_id' => $p->id, 'name' => 'أ', 'stars' => 5, 'comment' => 'x', 'approved' => true]);
        Review::create(['product_id' => $p->id, 'name' => 'ب', 'stars' => 3, 'comment' => 'x', 'approved' => true]);
        Review::create(['product_id' => $p->id, 'name' => 'ج', 'stars' => 1, 'comment' => 'x', 'approved' => false]);

        $p = Product::with('reviews')->find($p->id);
        $this->assertSame(2, $p->ratingCount());
        $this->assertSame(4.0, $p->ratingAvg());

        $this->get('/ar/product/'.$p->id)->assertOk()->assertSee('"ratingValue":4', false)->assertSee('(2)', false);
        $this->get('/ar/shop')->assertOk()->assertSee('--p:80%', false);
    }
}
