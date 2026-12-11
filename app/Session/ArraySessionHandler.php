<?php

namespace App\Session;

use Illuminate\Support\InteractsWithTime;
use SessionHandlerInterface;

class ArraySessionHandler implements SessionHandlerInterface
{
    use InteractsWithTime;

    protected array $storage = [];

    public function __construct(protected int $minutes) {}
    public function open($savePath, $sessionName): bool { return true; }
    public function close(): bool { return true; }
    public function create_sid(): string { return session_create_id(); }
    public function validateId(string $id): bool { return isset($this->storage[$id]); }
    public function updateTimestamp(string $id, string $data): bool { return $this->write($id, $data); }
    public function read($sessionId): string|false
    {
        if (! isset($this->storage[$sessionId])) return '';
        $session = $this->storage[$sessionId];
        return $session['time'] >= $this->currentTime() - ($this->minutes * 60) ? $session['data'] : '';
    }
    public function write($sessionId, $data): bool
    {
        $this->storage[$sessionId] = ['data' => $data, 'time' => $this->currentTime()];
        return true;
    }
    public function destroy($sessionId): bool { unset($this->storage[$sessionId]); return true; }
    public function gc($lifetime): int
    {
        $expiration = $this->currentTime() - $lifetime;
        $deleted = 0;
        foreach ($this->storage as $id => $session) {
            if ($session['time'] < $expiration) { unset($this->storage[$id]); $deleted++; }
        }
        return $deleted;
    }
}
