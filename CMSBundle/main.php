<?php

use CMSBundle\controllers\FirstVisitController;
use router\http\Request;
use router\Router;
use runtime\api\RuntimeRouterAPI;
use ThemeEngine\service\Engine;

final class CMSBundle extends RuntimeRouterAPI
{
    public function setup(): void
    {
        if (!file_exists($this->runtimePath . '/installed.php')) {
            $this->waitForRuntime("ThemeEngine");
        }
    }

    public function main(): void
    {
        $installed = $this->runtimePath . '/installed.php';
        if (file_exists($installed)) {
            return;
        }

        $engine = $this->getShared('ThemeEngine', 'engine', Engine::class)
            ?? throw new \LogicException('Missing ThemeEngine engine.');

        if ($engine->hasActiveTheme()) {
            touch($installed);
            return;
        }

        $request = new Request($_SERVER);
        if ($request->method() !== 'GET' || $request->path() !== '/') {
            return;
        }

        foreach ($engine->registry->all() as $theme) {
            if ($theme->enabled) {
                $controller = new FirstVisitController($engine, $theme->packageId, $installed);
                $this->addRouter((new Router('/', 'index', $controller))->setName('cms_bundle.first_visit'));
                return;
            }
        }
    }
}
