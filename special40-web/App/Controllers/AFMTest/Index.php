<?php

namespace App\Controllers\AFMTest;

use App\Controllers\AccessControls\PublicAccess;
use App\ResponseCodes;
use Core\View;
use Exception;


class Index extends \Core\Controller {

    use PublicAccess;

    /**
     * @throws Exception
     * @throws \Throwable
     */
    public function indexAction()
    {
        $path = dirname($_SERVER['DOCUMENT_ROOT']).'/Data/JSON/AFMTest/survey.json';
        $data = file_get_contents($path);
        $data = json_decode($data,true);
        View::renderTemplate('pages/afm-test/index.twig',[
            'surveyData' => $data['questions']
        ]);
    }
    public function thankYouAction()
    {
        View::renderTemplate('pages/afm-test/thank-you.twig');
    }
    
}    