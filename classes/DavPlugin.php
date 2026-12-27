<?php

namespace Cluys\Plugin\Dav;

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Schema\Blueprint;
use Ivy\Plugin\Application\Contracts\PluginInterface;
use Ivy\Shared\Presentation\Routing\Route;
use Ivy\User\Application\Service\AuthService;

class DavPlugin implements PluginInterface
{
    public function register(AuthService $auth): void
    {

    }

    public function install(): void
    {

    }

    public function uninstall(): void
    {

    }
}
