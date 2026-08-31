<?php
class BlogPost extends Model
{
    protected string $table = 'blog_posts';
    protected array $fillable = ['title', 'title_ar', 'slug', 'excerpt', 'content', 'image', 'category_id', 'author_id', 'status', 'meta_title', 'meta_description', 'published_at'];
}
