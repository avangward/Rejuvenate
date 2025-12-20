<?php declare(strict_types=1);

namespace Rejuvenate\Core\Finder\Structure;

class File
{
    private string $name;
    private string $extension;
    private string $path;
    private array $content;
    private array $oldContent;

    public function __construct(\SplFileInfo $file) {
        $this->name = $file->getFilename();
        $this->extension = $file->getExtension();
        $this->path = $file->getRealPath() ? $file->getRealPath() :  $file->getPathname();

        $this->content = explode("\n", file_get_contents($this->path));
        $this->oldContent = $this->content;
    }

    public static function create(string $path, string $fileName, string $content = ""): File
    {
        if (!is_dir($path)) mkdir($path, 0777, true);
        file_put_contents($path . "/" . $fileName, $content);
        return new self(new \SplFileInfo($path . "/" . $fileName));
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setOldContent(array $content): void
    {
        $this->oldContent = $content;
    }

    public function getOldContent(): array
    {
        return $this->oldContent;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function setPath(string $path): void
    {
        $this->path = $path;
    }

    public function getContent(): array
    {
        return $this->content;
    }

    public function setContent(array $content): void
    {
        $this->content = $content;
    }

    public function save(): void
    {
        $this->content = array_values($this->content);
        file_put_contents($this->path, implode("\n", $this->content));
    }

    public function getStringContent(): string
    {
        return implode("\n", $this->content);
    }

    public function revert(): void
    {
        $this->content = $this->oldContent;
        file_put_contents($this->path, implode("\n", $this->oldContent));
    }
}