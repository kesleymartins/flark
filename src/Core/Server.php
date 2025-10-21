<?php

namespace Flark\Core;

class Server
{
    private string $pidFile;
    private string $logFile;

    public function __construct(
        private string $host = 'localhost',
        private string $port = '8088',
        private string $documentRoot = 'public'
    ) {
        $this->host = $host;
        $this->port = $port;
        $this->documentRoot = $documentRoot;
        $this->pidFile = __DIR__ . '/../../runtime/server.pid';
        $this->logFile = __DIR__ . '/../../runtime/server.log';
    }

    public function start(): bool
    {
        if ($this->isRunning()) {
            echo "Server already running at {$this->host}:{$this->port}\n";
            return false;
        }

        $command = sprintf(
            'php -S %s:%s -t %s > %s 2>&1 & echo $!',
            $this->host,
            $this->port,
            $this->documentRoot,
            $this->logFile
        );

        $pid = shell_exec($command);
        if ($pid) {
            file_put_contents($this->pidFile, $pid);
            echo "Server started with PID: $pid\n";
            return true;
        }

        echo "Failed to start server.\n";
        return false;
    }

    public function stop(): void
    {
        if (!$this->isRunning()) {
            echo "Server is not running.\n";
            return;
        }

        $pid = file_get_contents($this->pidFile);
        if (posix_kill((int) $pid, 0)) {
            exec("kill $pid");
            echo "Server with PID $pid stopped.\n";
        } else {
            echo "Process $pid not found.\n";
        }

        @unlink($this->pidFile);
    }

    public function isRunning(): bool
    {
        if (!file_exists($this->pidFile)) {
            return false;
        }

        $pid = file_get_contents($this->pidFile);
        return posix_kill((int) $pid, 0);
    }

    public function getLogs(): string
    {
        if (!file_exists($this->logFile)) {
            return "No logs available.\n";
        }

        return file_get_contents($this->logFile);
    }
}
