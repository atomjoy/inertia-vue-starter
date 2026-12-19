<?php

namespace App\Enums\Permissions;

use App\Traits\Enums\HasValues;

enum BlogPermission: string
{
    use HasValues;

    // Tworzenie
    case ARTICLE_CREATE   = 'blog.article.create';
    case ARTICLE_DELETE   = 'blog.article.delete';
    case ARTICLE_EDIT     = 'blog.article.edit';

        // Redagowanie
    case ARTICLE_MODERATE = 'blog.article.moderate';
    case ARTICLE_PUBLISH  = 'blog.article.publish';

        // Komentowanie
    case COMMENT_CREATE = 'blog.comment.create';
    case COMMENT_DELETE = 'blog.comment.delete';
    case COMMENT_EDIT   = 'blog.comment.edit';
}
