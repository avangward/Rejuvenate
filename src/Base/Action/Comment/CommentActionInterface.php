<?php declare(strict_types=1);

namespace Rejuvenate\Base\Action\Comment;

interface CommentActionInterface
{
    public function pattern(): string;
    public function search(): string;
}