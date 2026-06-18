<?php

namespace App\Controllers\Users;

use App\Controllers\AccessControls\UserOnly;
use App\Models\Users\Config;
use App\Models\Users\CUD;
use App\Models\Users\CUD as UserCUD;
use App\Models\Users\View as UserView;
use App\ResponseCodes;
use Core\Controller;
use Core\View;
use Exception;
use Library\Base\MongoDB\Notes;
use Library\Tools\JWTWrapper;
use Throwable;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

//use App\Models\Users as UserClass;


class Index extends Controller
{

    use UserOnly;

    /**
     * @throws Exception
     * @throws Throwable
     */
    public function indexAction(): void
    {
        $this->privileges = [
            'user' => 'view-all'
        ];
        // (new Authentication())->checkPrivilege("user", "view");
        $this->getRequest = [
            'filter' => "",
            'page' => "",
            'search' => "",
            'limit' => '',
            'sort' => ''
        ];
        $this->validateRequest();
        $data = (new UserView())->getAll(filter: $this->get['filter'], search: $this->get['search'], limit: $this->get['limit'], page: $this->get['page'], sort: $this->get['sort']);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        View::renderTemplate('pages/user/index.twig',$data);
    }

    /**
     * @throws Throwable
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function addAction(): void
    {
        $this->privileges = [
            'user' => 'add'
        ];

        // Retrieve departments
        $data['departments'] = (new \App\Models\Settings\Departments\View())->getDepartments();
        $data['privileges_core_data'] = json_decode(file_get_contents(__DIR__ . '/../../../Cache/privileges.json'), true);
        View::renderTemplate('pages/user/create.twig', $data);
    }



    /**
     * @throws SyntaxError
     * @throws Throwable
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function viewAction(): void
    {
        $this->privileges = [
            'user' => 'edit'
        ];
        $this->getRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $data = (new UserView())->getByID($this->get['id']);
        $data['sectionName'] = Config::$sectionName;
        $data['statusList'] = Config::$status;
        $data['statusColorCodes'] = Config::$statusColorCodes;
        $data['privileges_core_data'] = json_decode(file_get_contents(__DIR__ . '/../../../Cache/privileges.json'),true);
        View::renderTemplate('pages/user/view.twig', $data);
    }

    /**
     * @throws ApiError
     * @throws Exception
     */
    public function changeAvatarAction(): void
    {

        $this->filesRequest = [
            'avatar' => "required",
        ];
        $this->validateRequest();
        $result = (new UserCUD())->changeAvatar($this->files['avatar']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws Exception|Throwable
     */
    public function createAction(): void
    {
        $this->privileges = [
            'user' => 'add'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            "data" => "required-json"
        ];
        $this->filesRequest = [
            "image" => ""
        ];
        $this->validateRequest();
        $file = $this->files['image'] ?? null;
        $result = (new UserCUD())->upload($this->post['data'], $file);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws Exception
     * @throws Throwable
     */
    public function updateAction(): void
    {
        $this->privileges = [
            'user' => 'edit'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => "required",
            'data' => "required-json",
        ];
        $this->filesRequest = [
            'image' => "",
        ];
        $this->validateRequest();
        $result = (new UserCUD())->updateUser($this->post['id'] ,$this->post['data'], $this->files);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws Exception
     */
    public function getAction(): void
    {
        static::$ajaxRequest = true;
        $this->getRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $data = (new UserView())->getByID($this->get['id']);
        $log = $data['log'];
        unset($data['log']);
        $privileges = $data['privileges'];
        unset($data['privileges']);
        $notes = (new Notes())->get('users', $this->get['id']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], [
            'data' => $data,
            'log' => $log,
            'notes' => $notes,
            'privileges' => $privileges
        ]);
    }

    /**
     * @throws SyntaxError
     * @throws Throwable
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function changePasswordAction(): void
    {
        View::renderTemplate('pages/user/change-password.twig');
    }

    /**
     * @throws Exception
     * @throws Throwable
     */
    public function profileAction(): void
    {
        $user = (new UserView())->getByID((new JWTWrapper())->getPayload()['id']);
        $user['statusColorCodes'] = Config::$statusColorCodes;
        View::renderTemplate('pages/user/profile.twig',  $user);
    }

    /**
     * @throws SyntaxError
     * @throws Throwable
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function notificationsAction(): void
    {
        View::renderTemplate('pages/user/notifications.twig');
    }

    /**
     * @throws Exception
     */
    public function changePasswordSubmitAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'old_password' => "required",
            'new_password' => "required",
        ];
        $this->validateRequest();
        $result = (new UserCUD())->changePassword(password: $this->post['new_password'], oldPassword: $this->post['old_password']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws Exception
     */
    public function checkUserNameExistsAction(): void
    {
        static::$ajaxRequest = true;
        $this->getRequest = [
            'username' => "required",
        ];
        $this->validateRequest();
        $result = (new UserView())->checkUserNameExists($this->get['username']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }


    /**
     * @throws Exception
     */
    public function changeStatusAction(): void
    {
        $this->privileges = [
            'user' => 'edit'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => "required",
            'data' => "required-json",
        ];
        $this->validateRequest();
        $result = (new CUD())->changeStatus($this->post['id'], $this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }


    /**
     * @throws Exception
     */
    public function assignManagerAction(): void
    {
        $this->privileges = [
            'user' => 'edit'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => "required",
            "data" => "required-json"
        ];
        $this->validateRequest();
        $data = json_decode(htmlspecialchars_decode($this->post['data']), true);
        $data['designation'] = $data['designation'] ?? 'manager';
        $this->post['data'] = json_encode($data);
        $result = (new CUD())->assignManager($this->post['id'], $this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

}
