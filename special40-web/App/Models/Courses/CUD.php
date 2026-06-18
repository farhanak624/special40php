<?php

namespace App\Models\Courses;


use App\Models\Courses\Config;
use App\Models\Courses\View;
use Exception;
use Library\Databases\MongoDB\Wrapper as Wrapper;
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
    public function addAssignmentFileToUnit(string $title, string $id, string $moduleId, string $unitId, $file): bool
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
        $units[$selectedUnitIndex]['assignments'][] = $file;
        $modules[$selectedModuleIndex]['units'] = $units;
        return parent::updateByCondition(condition: ['_id' => new ObjectId($id)], data: [
            '$set' => [
                'modules' => $modules
            ]
        ], logTitle: "assignment file added");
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
    public function deleteAssignmentFile(string $id, string $moduleId, string $unitId, string $fileId): bool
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
        $assignments = $units[$selectedUnitIndex]['assignments'];
        $selectedAssignmentIndex = 0;
        foreach ($assignments as $index => $item) {
            if ($item['id'] == $fileId) {
                $selectedAssignmentIndex = $index;
                break;
            }
        }
        unset($assignments[$selectedAssignmentIndex]);
        $units[$selectedUnitIndex]['assignments'] = array_values($assignments);
        $modules[$selectedModuleIndex]['units'] = $units;
        return parent::updateByCondition(condition: ['_id' => new ObjectId($id)], data: [
            '$set' => [
                'modules' => $modules
            ]
        ], logTitle: "assignment file deleted");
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
        $mongo = Wrapper::getInstance();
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



    private function checkAllAssignmentsDone($purchasedCourse, $courseId, $module, $unit)
    {

        $courseDetails = (new View())->get($courseId);
        $courseModules = $courseDetails['modules'];
        $unitData = [];
        foreach ($courseModules as $key => $moduleData) {
            if ($moduleData['id'] == $module) {
                $units = $moduleData['units'];
                foreach ($units as $unitKey => $unitContent) {
                    if ($unitContent['id'] == $unit) {
                        $unitData = $unitContent;
                        break;
                    }
                }
            }
        }
        $unitAssignments = $unitData['assignments'] ?? [];
        if (empty($unitAssignments)) {
            return true;
        }
        $availableAssignments = [];
        foreach ($unitAssignments as $key => $assignment) {
            $availableAssignments[] = $assignment['id'];
        }

        $mongo = Wrapper::getInstance();
        $collection = $mongo->getCollection(collectionName: Config::$collectionName);
        $purchasedCourse = $collection->findOne(["_id" => new ObjectId($purchasedCourse)]);
        $assignmentsDone = $purchasedCourse['progress']['modules'][$module]['units'][$unit]['assignments'] ?? [];
        if (empty($assignmentsDone)) {
            return false;
        }
        $assignmentsDone = array_keys($assignmentsDone);
        $assignmentsDone = array_unique($assignmentsDone);
        $assignmentsDone = array_values($assignmentsDone);
        if (count($assignmentsDone) == count($availableAssignments)) {
            return true;
        } else {
            return false;
        }
    }

    private function checkExamCompleted($purchasedCourse, $module, $unit)
    {
        $mongo = Wrapper::getInstance();
        $collection = $mongo->getCollection(collectionName: Config::$collectionName);
        $purchasedCourse = $collection->findOne(["_id" => new ObjectId($purchasedCourse)]);
        $examDone = $purchasedCourse['progress']['modules'][$module]['units'][$unit]['exam'] ?? [];
        if (!empty($examDone)) {
            return true;
        } else {
            return false;
        }
    }

    public function progressToNextUnit($purchasedCourse, $course, $module, $unit): bool
    {
        $progressData = [];
        $findNextModuleId = false;
        $mongo = Wrapper::getInstance();
        $collection = $mongo->getCollection(collectionName: Config::$collectionName);
        $courseData = (new View())->get($course);
        $modules = $courseData['modules'];
        foreach ($modules as $moduleData) {
            if ($moduleData['id'] == $module) {
                $units = $moduleData['units'];
                foreach ($units as $index => $unitData) {
                    if ($unitData['id'] == $unit) {
                        $noOfUnits = count($units);
                        if ($index + 1 < $noOfUnits) {
                            $progressData['module'] = $moduleData['id'];
                            $progressData['unit'] = $units[$index + 1]['id'];
                            break;
                        } else {
                            $findNextModuleId = true;
                        }
                    }
                }
            } else {
                if ($findNextModuleId) {
                    $progressData['module'] = $moduleData['id'];
                    $progressData['unit'] = $moduleData['units'][0]['id'];
                    //$findNextModuleId = false;
                    break;
                }
            }
        }
        //if($findNextModuleId){
        if (empty($progressData)) {
            $updateData['progress.modules.' . $module . '.units.' . $unit . '.status'] = 'completed';
            $updateData['progress.modules.' . $module . '.units.' . $unit . '.completed_date'] = Wrapper::getMongoDateTime();
            $updateData['status'] = static::$status['finished'];
            $updateData['completed_date'] = Wrapper::getMongoDateTime();
            $collection->updateOne(
                ['_id' => new ObjectId($purchasedCourse)],
                [
                    '$set' => $updateData
                ]
            );
        } else {
            $updateData['progress.modules.' . $module . '.units.' . $unit . '.status'] = 'completed';
            $updateData['progress.modules.' . $module . '.units.' . $unit . '.completed_date'] = Wrapper::getMongoDateTime();
            $updateData['progress.modules.' . $progressData['module'] . '.units.' . $progressData['unit']] = [
                'status' => 'started',
                'started_date' => Wrapper::getMongoDateTime()
            ];
            $collection->updateOne(
                ['_id' => new ObjectId($purchasedCourse)],
                [
                    '$set' => $updateData
                ]
            );
        }
        //}
        return true;
    }

    public function examValuation(array $submittedData): bool
    {
        $exam = json_decode(htmlspecialchars_decode($submittedData['data']), true);
        $mongo = Wrapper::getInstance();
        $collection = $mongo->getCollection(collectionName: Config::$collectionName);
        $user = new JWTWrapper()->getPayload()['id'];
        print_r($exam);exit();
        $purchasedCourse = $collection->findOne(["_id" => new ObjectId($submittedData['purchased_course'])]);
        $examData = (new View())->getExam($submittedData['course'], $submittedData['module'], $submittedData['unit']);
        $checkPassed = true;
        $mark = 0;
        foreach ($examData as $index => $item) {
            $question = $item['question'];
            $answer = $item['answer'];
            $userAnswer = $exam[$question];
            if ($answer != $userAnswer) {
                $checkPassed = false;
            } else {
                $mark = $mark + 1;
            }
        }
        $mark = $mark . "/" . count($examData);
        $uploadData = [
            'data' => $submittedData['data'],
            'status' => 'graded',
            'mark' => $mark,
            'on' => Wrapper::getMongoDateTime(),
        ];
        if ($checkPassed) {
            $updateData = [
                'progress.modules.' . $submittedData['module'] . '.units.' . $submittedData['unit'] . '.exam' => $uploadData
            ];
            $pushData = [
                'log' => [
                    'event' => 'Exam Graded',
                    'on' => Wrapper::getMongoDateTime(),
                    'by' => $user
                ]
            ];
            $collection->updateOne(
                ['_id' => new ObjectId($purchasedCourse['_id'])],
                [
                    '$set' => $updateData,
                    '$push' => $pushData
                ]
            );
            $progressCheck = $this->checkAllAssignmentsDone($submittedData['purchased_course'], $submittedData['course'], $submittedData['module'], $submittedData['unit']);
            if ($progressCheck) {
                $this->progressToNextUnit($submittedData['purchased_course'], $submittedData['course'], $submittedData['module'], $submittedData['unit']);
            }
            return true;
        } else {
            $collection->updateOne(
                ['_id' => new ObjectId($purchasedCourse['_id'])],
                [
                    '$push' => [
                        'log' => [
                            'event' => 'Exam Graded',
                            'on' => Wrapper::getMongoDateTime(),
                            'by' => $user
                        ],
                        'progress.modules.' . $submittedData['module'] . '.units.' . $submittedData['unit'] . '.exams_attempted' => $uploadData
                    ]
                ]
            );
            return false;
        }
        //$course['progress']['modules'][$data['module']]['units'][$data['unit']]['exams']['status'] = 'graded';
    }


}