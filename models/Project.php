<?php
class Project extends Model
{
    protected string $table = 'projects';
    protected array $fillable = ['title', 'title_ar', 'slug', 'description', 'client', 'location', 'area', 'duration', 'completion_date', 'image', 'category_id', 'service_id', 'is_featured', 'is_active', 'sort_order', 'meta_title', 'meta_description'];
}
