<?php

namespace App\Support;

class Breadcrumbs
{
    public static function make(array $items, bool $withHome = true): array
    {
        $trail = [];

        if ($withHome) {
            $trail[] = [
                'label' => config('company.breadcrumbs.name', config('app.name')),
                'url' => url('/'),
            ];
        }

        foreach ($items as $label => $url) {
            $trail[] = [
                'label' => $label,
                'url' => $url ? url($url) : null,
            ];
        }

        return [
            'items' => $trail,
            'schema' => self::buildSchema($trail),
        ];
    }

    private static function buildSchema(array $trail): array
    {
        $listItems = [];

        foreach ($trail as $index => $item) {
            $entry = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['label'],
            ];

            if (!empty($item['url'])) {
                $entry['item'] = $item['url'];
            }

            $listItems[] = $entry;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $listItems,
        ];
    }
}

/*
// Simple

$seo = [
    'title' => $post->title,
    'description' => $post->excerpt,
    'breadcrumbs' => [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Strona główna', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blog.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title],
        ],
    ],
];

// How to with helper

public function show(Post $post)
{
    $breadcrumbs = Breadcrumbs::make([
        'Blog' => route('blog.index'),
        $post->title => null,
    ]);

    $seo = [
        'title' => $post->title,
        'description' => $post->excerpt,
        'breadcrumbs' => $breadcrumbs['schema'],
    ];

    return view('blog.show', [
        'post' => $post,
        'seo' => $seo,
        'breadcrumbs' => $breadcrumbs['items'],
    ]);
}
*/