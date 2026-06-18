<?php

namespace App\Models\ContentManager\Courses;


use App\Models\ContentManager\Courses\Config;
use App\Models\ContentManager\Courses\View;
use Exception;
use Library\Databases\MongoDB\Wrapper;
use Library\Storage\LinodeObjectStorage;
use Library\Tools\JWTWrapper;
use MongoDB\BSON\ObjectId;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }

    /**
     * @throws Exception
     */
    public function upload(mixed $id, mixed $data): bool
    {
        if (!empty($_FILES['files']['name'])) {
            foreach ($_FILES['files']['name'] as $key => $file) {
                $file = [
                    'name' => $_FILES['files']['name'][$key],
                    'type' => $_FILES['files']['type'][$key],
                    'tmp_name' => $_FILES['files']['tmp_name'][$key],
                    'error' => $_FILES['files']['error'][$key],
                    'size' => $_FILES['files']['size'][$key]
                ];
                $filePath = $file['tmp_name'];
                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $storageKey = 'special-forty/courses/' . $id. '/' . $file['name'].".".$extension;
                $result = (new LinodeObjectStorage('customer-documents'))->uploadDocument($storageKey, $filePath)['ObjectURL'];
                $data['files'][$key] = $result;
            }
        }
        return parent::update($id, $data);
    }

    /**
     * @throws Exception
     */
    public function createCourse(string $data, $thumbnail, $brochure): string
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        if($thumbnail != null) {
            $data['thumbnail_url'] = $this->uploadThumbnail($data['course_name'], $thumbnail);
        }
        if($brochure != null) {
            $data['brochure'] = $this->uploadBrochure($data['course_name'], $brochure);
        }
        return parent::create($data);
    }

    /**
     * @throws Exception
     */
    public function updateCourse(string $id, string $data, $thumbnail = null, $brochure= null): bool
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        if ($thumbnail != null ) {
            $data['thumbnail_url'] = $this->uploadThumbnail($data['course_name'], $thumbnail);
        }
        if($brochure != null){
            $data['brochure'] = $this->uploadBrochure($data['course_name'], $brochure);
        }
        return parent::update($id, $data);
    }

    /**
     * @throws Exception
     */
    public function addModule(string $id, string $data): string
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $data['id'] = uniqid();
        parent::updateByCondition(condition: ['_id' => new ObjectId($id)], data: [
            '$push' => [
                'modules' => $data
            ]
        ], logTitle: "module added");
        return $data['id'];
    }

    /**
     * @throws Exception
     */
    public function deleteModule(string $id, string $moduleId): bool
    {
        return parent::updateByCondition(condition: ['_id' => new ObjectId($id)], data: [
            '$pull' => [
                'modules' => ['id' => $moduleId]
            ]
        ], logTitle: "module deleted");
    }

    /**
     * @throws Exception
     */
    public function addUnit(string $id, string $moduleId, string $data): string
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $data['id'] = uniqid();
        $courseData = (new View())->getByID($id);
        $modules = $courseData['modules'];
        $selectedModuleIndex = 0;
        foreach ($modules as $index => $item) {
            if ($item['id'] == $moduleId) {
                $selectedModuleIndex = $index;
                break;
            }
        }
        $modules[$selectedModuleIndex]['units'][] = $data;
        parent::updateByCondition(condition: ['_id' => new ObjectId($id)], data: [
            '$set' => [
                'modules' => $modules
            ]
        ], logTitle: "unit added");
        return $data['id'];
    }

    /**
     * @throws Exception
     */
    public function deleteUnit(string $id, string $moduleId, string $unitId): bool
    {


        $courseData = (new View())->getByID($id);
        $modules = $courseData['modules'];
        $selectedModuleIndex = 0;
        foreach ($modules as $index => $item) {
            if ($item['id'] == $moduleId) {
                $selectedModuleIndex = $index;
                break;
            }
        }
        $units = $modules[$selectedModuleIndex]['units'];
        $selectedUnitIndex = 0;
        foreach ($units as $index => $item) {
            if ($item['id'] == $unitId) {
                $selectedUnitIndex = $index;
                break;
            }
        }
        unset($units[$selectedUnitIndex]);
        $modules[$selectedModuleIndex]['units'] = array_values($units);
        return parent::updateByCondition(condition: ['_id' => new ObjectId($id)], data: [
            '$set' => [
                'modules' => $modules
            ]
        ], logTitle: "unit deleted");
    }

    /**
     * @throws Exception
     */
    public function updateModule(string $id, string $moduleId, string $data): bool
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $data['id'] = $moduleId;
        $courseData = (new View())->getByID($id);
        $modules = $courseData['modules'];
        $selectedModuleIndex = 0;
        foreach ($modules as $index => $item) {
            if ($item['id'] == $moduleId) {
                $selectedModuleIndex = $index;
                break;
            }
        }
        $units = $modules[$selectedModuleIndex]['units'];
        $data['units'] = $units;
        $modules[$selectedModuleIndex] = $data;
        return parent::updateByCondition(condition: ['_id' => new ObjectId($id)], data: [
            '$set' => [
                'modules' => $modules
            ]
        ], logTitle: "module updated");
    }

    /**
     * @throws Exception
     */
    public function addStudyMaterialFileToUnit(string $title, string $id, string $moduleId, string $unitId, $file): bool
    {

        $file = $this->uploadDownloadableFileAndGetURL($id, $moduleId, $unitId, $file);
        $file['title'] = $title;
        $courseData = (new View())->getByID($id);
        $modules = $courseData['modules'];
        $selectedModuleIndex = 0;
        foreach ($modules as $index => $item) {
            if ($item['id'] == $moduleId) {
                $selectedModuleIndex = $index;
                break;
            }
        }
        $units = $modules[$selectedModuleIndex]['units'];
        $selectedUnitIndex = 0;
        foreach ($units as $index => $item) {
            if ($item['id'] == $unitId) {
                $selectedUnitIndex = $index;
                break;
            }
        }
        $units[$selectedUnitIndex]['study_materials'][] = $file;
        $modules[$selectedModuleIndex]['units'] = $units;
        return parent::updateByCondition(condition: ['_id' => new ObjectId($id)], data: [
            '$set' => [
                'modules' => $modules
            ]
        ], logTitle: "study material added");
    }


    /**
     * @throws Exception
     */
    public function addDownloadableFileToUnit(string $title, string $id, string $moduleId, string $unitId, $file): bool
    {
        $file = $this->uploadDownloadableFileAndGetURL($id, $moduleId, $unitId, $file);
        $file['title'] = $title;
        $courseData = (new View())->getByID($id);
        $modules = $courseData['modules'];
        $selectedModuleIndex = 0;
        foreach ($modules as $index => $item) {
            if ($item['id'] == $moduleId) {
                $selectedModuleIndex = $index;
                break;
            }
        }
        $units = $modules[$selectedModuleIndex]['units'];
        $selectedUnitIndex = 0;
        foreach ($units as $index => $item) {
            if ($item['id'] == $unitId) {
                $selectedUnitIndex = $index;
                break;
            }
        }
        $units[$selectedUnitIndex]['downloadable'][] = $file;
        $modules[$selectedModuleIndex]['units'] = $units;
        return parent::updateByCondition(condition: ['_id' => new ObjectId($id)], data: [
            '$set' => [
                'modules' => $modules
            ]
        ], logTitle: "downloadable file added");
    }

    /**
     * @throws Exception
     */
    public function deleteStudyMaterialFile(string $id, string $moduleId, string $unitId, string $fileId): bool
    {
        $courseData = (new View())->getByID($id);
        $modules = $courseData['modules'];
        $selectedModuleIndex = 0;
        foreach ($modules as $index => $item) {
            if ($item['id'] == $moduleId) {
                $selectedModuleIndex = $index;
                break;
            }
        }
        $units = $modules[$selectedModuleIndex]['units'];
        $selectedUnitIndex = 0;
        foreach ($units as $index => $item) {
            if ($item['id'] == $unitId) {
                $selectedUnitIndex = $index;
                break;
            }
        }
        $studyMaterials = $units[$selectedUnitIndex]['study_materials'];
        $selectedStudyMaterialIndex = 0;
        foreach ($studyMaterials as $index => $item) {
            if ($item['id'] == $fileId) {
                $selectedStudyMaterialIndex = $index;
                break;
            }
        }
        unset($studyMaterials[$selectedStudyMaterialIndex]);
        $units[$selectedUnitIndex]['study_materials'] = array_values($studyMaterials);
        $modules[$selectedModuleIndex]['units'] = $units;
        return parent::updateByCondition(condition: ['_id' => new ObjectId($id)], data: [
            '$set' => [
                'modules' => $modules
            ]
        ], logTitle: "study material deleted");
    }

    /**
     * @throws Exception
     */
    public function deleteDownloadableFile(string $id, string $moduleId, string $unitId, string $fileId): bool
    {
        $courseData = (new View())->getByID($id);
        $modules = $courseData['modules'];
        $selectedModuleIndex = 0;
        foreach ($modules as $index => $item) {
            if ($item['id'] == $moduleId) {
                $selectedModuleIndex = $index;
                break;
            }
        }
        $units = $modules[$selectedModuleIndex]['units'];
        $selectedUnitIndex = 0;
        foreach ($units as $index => $item) {
            if ($item['id'] == $unitId) {
                $selectedUnitIndex = $index;
                break;
            }
        }
        $downloadable = $units[$selectedUnitIndex]['downloadable'];
        $selectedDownloadableIndex = 0;
        foreach ($downloadable as $index => $item) {
            if ($item['id'] == $fileId) {
                $selectedDownloadableIndex = $index;
                break;
            }
        }
        unset($downloadable[$selectedDownloadableIndex]);
        $units[$selectedUnitIndex]['downloadable'] = array_values($downloadable);
        $modules[$selectedModuleIndex]['units'] = $units;
        return parent::updateByCondition(condition: ['_id' => new ObjectId($id)], data: [
            '$set' => [
                'modules' => $modules
            ]
        ], logTitle: "downloadable file deleted");
    }


    public function addExam(string $course, string $moduleId, string $unitId, string $examData): bool
    {
        $courseData = (new View())->getByID($course);
        $modules = $courseData['modules'];
        $selectedModuleIndex = 0;
        foreach ($modules as $index => $item) {
            if ($item['id'] == $moduleId) {
                $selectedModuleIndex = $index;
                break;
            }
        }
        $units = $modules[$selectedModuleIndex]['units'];
        $selectedUnitIndex = 0;
        foreach ($units as $index => $item) {
            if ($item['id'] == $unitId) {
                $selectedUnitIndex = $index;
                break;
            }
        }
        $examData = json_decode(htmlspecialchars_decode($examData), true);
        $examData=array_values($examData);
        $units[$selectedUnitIndex]['exam'] = $examData;
        $modules[$selectedModuleIndex]['units'] = $units;
        return parent::updateByCondition(condition: ['id' => $course], data: [
            '$set' => [
                'modules' => $modules
            ]
        ], logTitle: "exam added");
    }

    /**
     * @throws Exception
     */
    public function addQuestion(string $course, string $moduleId, string $unitId, string $question, string $opt1, string $opt2, string $opt3, string $answer): bool
    {
        $courseData = (new View())->getByID($course);
        $modules = $courseData['modules'];
        $selectedModuleIndex = 0;
        foreach ($modules as $index => $item) {
            if ($item['id'] == $moduleId) {
                $selectedModuleIndex = $index;
                break;
            }
        }
        $units = $modules[$selectedModuleIndex]['units'];
        $selectedUnitIndex = 0;
        foreach ($units as $index => $item) {
            if ($item['id'] == $unitId) {
                $selectedUnitIndex = $index;
                break;
            }
        }
        $unit = $units[$selectedUnitIndex];
        if (!isset($unit['exam'])) {
            $unit['exam'] = [];
        }
        $unit['exam'][] = [
            'question' => $question,
            'opt1' => $opt1,
            'opt2' => $opt2,
            'opt3' => $opt3,
            'answer' => $answer,
            'id' => uniqid()
        ];
        $units[$selectedUnitIndex] = $unit;
        $modules[$selectedModuleIndex]['units'] = $units;
        return parent::updateByCondition(condition: ['_id' => new ObjectId($course)], data: [
            '$set' => [
                'modules' => $modules
            ]
        ], logTitle: "question added");
    }

    /**
     * @throws Exception
     */
    public function deleteQuestion(string $course, string $moduleId, string $unitId, string $questionId): ?int
    {
        $updateData['updated_at'] = Wrapper::getMongoDateTime();
        $updateData['updated_by'] = (new JWTWrapper())->getPayload()['id'];
        $mongo = new Wrapper();
        $collection = $mongo->getCollection(collectionName: Config::$collectionName);
        $id = new ObjectId($course);
        $result = $collection->updateOne(["_id" => $id], [
            '$set' => $updateData,
            '$push' => [
                'log' => [
                    'event' => 'question deleted',
                    'by' => (new JWTWrapper())->getPayload()['id'],
                    'on' => Wrapper::getMongoDateTime(),
                ]
            ],
            '$pull' => [
                'modules.$[module].units.$[unit].exam' => ['id' => $questionId]
            ]
        ], [
            'arrayFilters' => [
                ['module.id' => $moduleId],
                ['unit.id' => $unitId]
            ]
        ]);
        return $result->getModifiedCount();
    }


    private function uploadAssignmentFileAndGetURL($course, $module, $unit, $file): array
    {
        $filePath = 'courses/' . $course . '/modules/' . $module . '/units/' . $unit . '/assignments/';
        return $this->uploadDocumentToServer($file, $filePath);
    }


    private function uploadDownloadableFileAndGetURL($course, $module, $unit, $file): array
    {
        $filePath = 'special-forty/courses/' . $course . '/modules/' . $module . '/units/' . $unit . '/downloadable/';
        return $this->uploadDocumentToServer($file, $filePath);
    }


    private function uploadDocumentToServer($document, $folder): array
    {
        $storageKey = $folder.$document['name'];
        $data = (new LinodeObjectStorage('customer-documents'))->uploadDocument($storageKey, $document['tmp_name'])['ObjectURL'];


        return [
            'url' => $data,
            'id' => uniqid()
        ];
    }

    /**
     * @throws Exception
     */
    public function delete(string $id): bool
    {
        parent::changeStatus($id, Config::$status['deleted']);
        return true;

    }

    /**
     * @throws Exception
     */
    public function updateUnit(string $id, string $moduleId, string $unitId, string $data): ?int
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $courseData = (new View())->getByID($id);
        $modules = $courseData['modules'];
        $selectedModuleIndex = 0;
        foreach ($modules as $index => $item) {
            if ($item['id'] == $moduleId) {
                $selectedModuleIndex = $index;
                break;
            }
        }
        $units = $modules[$selectedModuleIndex]['units'];
        $selectedUnitIndex = 0;
        foreach ($units as $index => $item) {
            if ($item['id'] == $unitId) {
                $selectedUnitIndex = $index;
                break;
            }
        }
        $unitData = $units[$selectedUnitIndex];
        foreach ($data as $key => $value) {
            $unitData[$key] = $value;
        }
        $units[$selectedUnitIndex] = $unitData;
        $modules[$selectedModuleIndex]['units'] = $units;
        return parent::updateByCondition(condition: ['_id' => new ObjectId($id)], data: [
            '$set' => [
                'modules' => $modules
            ]
        ], logTitle: "unit updated");
    }

    private function uploadThumbnail(string $course_name, $thumbnail): array
    {

        $folder = 'special-forty/courses/thumbnail/' . $course_name."/";
        $key = $folder.$thumbnail['name'];
        $url =  (new LinodeObjectStorage('customer-documents'))->uploadDocument($key, $thumbnail['tmp_name'])['ObjectURL'];
        return [
            'url' => $url,
        ];
    }
    private function uploadBrochure(string $course_name, $brochure): array
    {
        $folder = 'courses/brochure/' . $course_name."/";
        $key = $folder.$brochure['name'];
        $url =  (new LinodeObjectStorage('customer-documents'))->uploadDocument($key, $brochure['tmp_name'])['ObjectURL'];
        return [
            'url' => $url,
        ];
    }

    /**
     * @throws Exception
     */
    public function setBestSellingCourses(string $selectedCourses): bool
    {
        $selectedCourses = json_decode(htmlspecialchars_decode($selectedCourses),true);
        $selectedCourses = $selectedCourses['best_selling_courses'];
        $selectedCourses = array_values($selectedCourses);
        $courses = (new View())->getByCondition([],projection: [
            'course_name' => 1,
        ]);
        foreach ($courses as $course) {
            if(in_array($course['_id'], $selectedCourses)){
                parent::updateByCondition(condition: ['_id' => new ObjectId($course['_id'])], data: [
                    '$set' => [
                        'best_selling' => 'true'
                    ]
                ], logTitle: "set as best-selling course");
            }else{
                parent::updateByCondition(condition: ['_id' => new ObjectId($course['_id'])], data: [
                    '$set' => [
                        'best_selling' => 'false'
                    ]
                ], logTitle: "set as not a best-selling course");
            }
        }
        return true;
    }



}