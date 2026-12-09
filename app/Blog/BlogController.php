<?php

declare(strict_types=1);

namespace App\Blog;

use Wispr\HttpError;
use Wispr\Map\Get;
use Wispr\Response;

/**
 * Two pages, escaped at the edge with e(). There is no template engine in this
 * archetype: a list and an article are small enough that an engine would be
 * one more dependency to explain.
 */
final class BlogController
{
    #[Get('/posts')]
    public function index(PostRepository $posts): Response
    {
        $items = '';

        foreach ($posts->published() as $post) {
            $items .= '<li><a href="/posts/' . e($post['slug']) . '">' . e($post['title']) . '</a>'
                . ' <time datetime="' . e($post['publishedAt']) . '">' . e(substr($post['publishedAt'], 0, 10)) . '</time></li>';
        }

        if ($items === '') {
            $items = '<li>No posts yet.</li>';
        }

        return Response::html($this->page('Posts', '<h1>Posts</h1><ul>' . $items . '</ul>'));
    }

    #[Get('/posts/{slug}')]
    public function show(PostRepository $posts, string $slug): Response
    {
        $post = $posts->findBySlug($slug);

        if ($post === null) {
            throw new HttpError(
                404,
                'E_POST_NOT_FOUND',
                'No post with that slug.',
                'List the published posts first: GET /posts.',
            );
        }

        $article = '<article><h1>' . e($post['title']) . '</h1>'
            . '<time datetime="' . e($post['publishedAt']) . '">' . e(substr($post['publishedAt'], 0, 10)) . '</time>'
            . '<p>' . e($post['body']) . '</p></article>';

        return Response::html($this->page($post['title'], $article));
    }

    private function page(string $title, string $content): string
    {
        return '<!doctype html><html lang="en"><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<title>' . e($title) . '</title></head>'
            . '<body><main><p><a href="/posts">Posts</a></p>' . $content . '</main></body></html>';
    }
}
