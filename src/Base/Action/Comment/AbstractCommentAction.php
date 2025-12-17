<?php declare(strict_types=1);

namespace Rejuvenate\Base\Action\Comment;

use Rejuvenate\Core\Action\AbstractAction;
use Rejuvenate\Core\FileEditor\FileEditorInterface;

abstract class AbstractCommentAction extends AbstractAction implements CommentActionInterface
{
    public function __construct(private readonly string $comment) {}

    public function execute(FileEditorInterface $editor): void
    {
        $editor->add(0, str_replace($this->search(), $this->comment, $this->pattern()));
    }
}