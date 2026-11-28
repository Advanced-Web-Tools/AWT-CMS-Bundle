<?php

namespace CMSBundle\controllers;

use controller\Controller;
use response\Response;
use ThemeEngine\service\Engine;

final class FirstVisitController extends Controller
{
    public function __construct(
        private readonly Engine $engine,
        private readonly int $packageId,
        private readonly string $installed,
    ) {}

    public function index(array|string $params = []): Response
    {
        clearstatcache(true, $this->installed);
        if (!is_file($this->installed)) {
            $this->engine->activate($this->packageId);
            touch($this->installed);
        }

        return Response::make()
            ->header('Cache-Control', 'no-store')
            ->file(__DIR__ . '/../views/first-visit.html')
            ->asHtml();
    }
}
