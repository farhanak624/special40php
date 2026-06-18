<?php

namespace App\Controllers\Settings;

use App\Controllers\AccessControls\UserOnly;
use Core\Controller;
use Core\View;
use Exception;
use Throwable;

class Index extends Controller
{

    use UserOnly;

    /**
     * @throws Exception
     * @throws Throwable
     */
    public function indexAction(): void
    {
        $data['departments'] = (new \App\Models\Settings\Departments\View())->getDepartments();
        /*Debug::dumbAndDie(dirname($_SERVER['DOCUMENT_ROOT']).'/Cache/privileges.json');*/
        $privilegesPath = dirname($_SERVER['DOCUMENT_ROOT']).'/Cache/privileges.json';

        $data['privileges_core_data'] = json_decode(file_get_contents($privilegesPath),true);
        View::renderTemplate('pages/settings/index.twig',$data);
    }

}
