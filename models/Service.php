<?php
class Service extends Model
{
    protected string $table = 'services';
    protected array $fillable = ['title', 'title_ar', 'slug', 'icon', 'short_description', 'description', 'specifications', 'image', 'before_image', 'after_image', 'category_id', 'is_featured', 'is_active', 'sort_order', 'meta_title', 'meta_description'];
}
