<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
	//
	use HasFactory;

	protected $fillable = [
		'category_id',
		'name',
		'slug',
		'image',
		'base_price',
		'is_active',
		'description',
	];

	public function category()
	{
		return $this->belongsTo(Category::class);
	}
	public function variations(): HasMany
	{
		return $this->hasMany(ProductVariation::class);
	}
}
