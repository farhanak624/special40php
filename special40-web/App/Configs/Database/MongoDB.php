<?php

namespace App\Configs\Database;

use App\Configs\Project;


class MongoDB
{
    public function getConnection(): array
    {
        if (Project::$production) {
            return [
                'url' => 'mongodb+srv://prodadmincapitaire:Edf4#gtg4DpW2fkreDHvhFH1kjtgt0OTW@capitaire.djhou51.mongodb.net/?appName=Capitaire',
                'db' => 'special40_prod'
            ];
        } else {
            return [

                'url' => 'mongodb+srv://special40:XLNg3IZq43cgQ5fg10sTSQ@capitaire.djhou51.mongodb.net/?appName=Capitaire',
                'db' => 'special40'
            ];
        }
    }
}