<?php

namespace App\Controllers;

use App\Models\Dashboard;
use Core\Controller;
use Core\View;
use Throwable;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;


class Index extends Controller
{

    use AccessControls\UserOnly;

    /**
     * @throws Throwable
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function indexAction(): void
    {

        $data = Dashboard::getDashboardData();
        View::renderTemplate('pages/dashboard.twig', $data);

    }

}
