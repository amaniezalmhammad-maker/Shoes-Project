<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// If you use Spatie Media Library, uncomment interfaces/traits and install the package
// use Spatie\MediaLibrary\HasMedia;
// use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model
{
    use HasFactory;
    // implements HasMedia
    // use InteractsWithMedia;

    protected $fillable = ['sku','name','description','price','is_active','category_id'];

    public function category(){ return $this->belongsTo(Category::class); }
    public function sizes(){ return $this->belongsToMany(Size::class)->withPivot('quantity')->withTimestamps(); }

    public function getPrimaryImageUrlAttribute(){
        // if using Spatie Media Library uncomment the lines; otherwise return null
        // $media = $this->getFirstMedia('products');
        // return $media ? $media->getUrl() : null;
        return null;
    }
}
