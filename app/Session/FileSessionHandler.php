<?php

namespace App\Session;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Carbon;
use SessionHandlerInterface;
use Symfony\Component\Finder\Finder;

class FileSessionHandler implements SessionHandlerInterface
{
    public function __construct(protected Filesystem $files, protected string $path, protected int $minutes) {}
    public function open($savePath, $sessionName): bool { return true; }
    public function close(): bool { return true; }
    public function create_sid(): string { return session_create_id(); }
    public function validateId(string $id): bool { return $this->files->isFile($this->path.'/'.$id); }
    public function updateTimestamp(string $id, string $data): bool { return $this->write($id, $data); }
    public function read($sessionId): string|false
    {
        $path = $this->path.'/'.$sessionId;
        if ($this->files->isFile($path) && $this->files->lastModified($path) >= Carbon::now()->subMinutes($this->minutes)->getTimestamp()) return $this->files->sharedGet($path);
        return '';
    }
    public function write($sessionId, $data): bool { $this->files->put($this->path.'/'.$sessionId, $data, true); return true; }
    public function destroy($sessionId): bool { $this->files->delete($this->path.'/'.$sessionId); return true; }
    public function gc($lifetime): int
    {
        $deleted = 0;
        foreach (Finder::create()->in($this->path)->files()->ignoreDotFiles(true)->date('<= now - '.$lifetime.' seconds') as $file) {
            $this->files->delete($file->getRealPath()); $deleted++;
        }
        return $deleted;
    }
}
