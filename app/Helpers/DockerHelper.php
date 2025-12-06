<?php

namespace App\Helpers;

class DockerHelper {
    public static function run($cmd)
    {
        // Forzar entorno correcto para Docker en Windows+WSL2
        putenv("DOCKER_HOST=unix:///var/run/docker.sock");
        return shell_exec($cmd . " 2>&1");
    }
}
