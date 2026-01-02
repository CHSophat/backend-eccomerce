<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['parent_id','name','slug','status'];
    public $timestamps = false; 

    /** Relationship to parent category */
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /** Relationship to child categories */
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
}
