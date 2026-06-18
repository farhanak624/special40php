<?php

namespace App;

class Routes
{

    private static array $routes = [

        "notes/{action}" => ["namespace" => "Base", "controller" => "Notes"],
        "followups/{action}" => ["namespace" => "Base", "controller" => "Followups"],
        "reminder/{action}" => ["namespace" => "Base", "controller" => "Reminder"],

        "api/leads/{action}" => ["namespace" => "API", "controller" => "Leads"],
        
        "settings" => ['namespace' => 'Settings', "controller" => "Index", "action" => "index"],
        "settings/{action}" => ['namespace' => 'Settings', "controller" => "Index"],
        "settings/{controller}/{action}" => ["namespace" => "Settings"],

        "users" => ['namespace' => 'Users', "controller" => "Index", "action" => "index"],
        "users/{action}" => ['namespace' => 'Users', "controller" => "Index"],
        "users/{controller}/{action}" => ["namespace" => "Users"],

        "leads" => ['namespace' => 'Leads', "controller" => "Index", "action" => "index"], 
        "leads/workshop-registrations" => ['namespace' => 'Leads', "controller" => "Workshop", "action" => "WorkshopRegistrations" ],
        "leads/{action}" => ['namespace' => 'Leads', "controller" => "Index"],
        "leads/{controller}/{action}" => ["namespace" => "Leads"],

        "feedbacks" => ['namespace' => 'Feedbacks', "controller" => "Index", "action" => "index"],
        "feedbacks/{action}" => ['namespace' => 'Feedbacks', "controller" => "Index"],
        "feedbacks/{controller}/{action}" => ["namespace" => "Feedbacks"],

        "placement-feedbacks" => ['namespace' => 'PlacementFeedbacks', "controller" => "Index", "action" => "index"],
        "placement-feedbacks/{action}" => ['namespace' => 'PlacementFeedbacks', "controller" => "Index"],
        "placement-feedbacks/{controller}/{action}" => ["namespace" => "PlacementFeedbacks"], 

        "batch" => ['namespace' => 'Batch', "controller" => "Index", "action" => "index"],
        "batch/{action}" => ['namespace' => 'Batch', "controller" => "Index"],
        "batch/{controller}/{action}" => ["namespace" => "Batch"],

        "students/certificate-details" => ['namespace' => 'Students', "controller" => "CertificateDetails", "action" => "index"],
        "students/certificate-details/{action}" => ['namespace' => 'Students', "controller" => "CertificateDetails"],

        "students" => ['namespace' => 'Students', "controller" => "Index", "action" => "index"],
        "students/{action}" => ['namespace' => 'Students', "controller" => "Index"],
        "students/{controller}/{action}" => ["namespace" => "Students"],

        "tests" => ['namespace' => 'Tests', "controller" => "Index", "action" => "index"],
        "tests/{action}" => ['namespace' => 'Tests', "controller" => "Index"],
        "tests/{controller}/{action}" => ["namespace" => "Tests"],

        "test-results" => ['namespace' => 'TestResults', "controller" => "Index", "action" => "index"],
        "test-results/{action}" => ['namespace' => 'TestResults', "controller" => "Index"],
        "test-results/{controller}/{action}" => ["namespace" => "TestResults"],

        "quiz" => ['namespace' => 'Quiz', "controller" => "Index", "action" => "index"],
        "quiz/{action}" => ['namespace' => 'Quiz', "controller" => "Index"],
        "quiz/{controller}/{action}" => ["namespace" => "Quiz"],

        "quiz-leads" => ['namespace' => 'Quiz', "controller" => "Leads", "action" => "index"],
        "quiz-leads/{action}" => ['namespace' => 'Quiz', "controller" => "Leads"],
        "quiz-leads/{controller}/{action}" => ["namespace" => "Quiz"],


        "candidates" => ['namespace' => 'Candidates', "controller" => "Index", "action" => "index"],
        "candidates/{action}" => ['namespace' => 'Candidates', "controller" => "Index"],
        "candidates/{controller}/{action}" => ["namespace" => "Candidates"],

        "entrepreneurship-leads" => ['namespace' => 'EntrepreneurshipLeads', "controller" => "Index", "action" => "index"],
        "entrepreneurship-leads/{action}" => ['namespace' => 'EntrepreneurshipLeads', "controller" => "Index"],

        "entrepreneurs" => ['namespace' => 'EntrepreneurshipCustomers', "controller" => "Index", "action" => "index"],
        "entrepreneurs/{action}" => ['namespace' => 'EntrepreneurshipCustomers', "controller" => "Index"] ,

        "course-manager/exam" => ['namespace' => 'ContentManager\Exam', "controller" => "Index", "action" => "index"],
        "course-manager/exam/{action}" => ['namespace' => 'ContentManager\Exam', "controller" => "Index"],

        "course-manager" => ['namespace' => 'ContentManager\Course', "controller" => "Index", "action" => "index"],
        "course-manager/{action}" => ['namespace' => 'ContentManager\Course', "controller" => "Index"],
        "course-manager/{controller}/{action}" => ["namespace" => "ContentManager\Course"],

        "online-students" => ['namespace' => 'OnlineStudents', "controller" => "Index", "action" => "index"],
        "online-students/{action}" => ['namespace' => 'OnlineStudents', "controller" => "Index"],


        "media-library" => ['namespace' => 'MediaLibrary', "controller" => "Index", "action" => "index"],
        "media-library/{action}" => ['namespace' => 'MediaLibrary', "controller" => "Index" ],

        "coupons" => ['namespace' => 'Coupons', "controller" => "Index", "action" => "index"],
        "coupons/{action}" => ['namespace' => 'Coupons', "controller" => "Index"],
        "coupons/{controller}/{action}" => ["namespace" => "Coupons"],

        "orders" => ['namespace' => 'Orders', "controller" => "Index", "action" => "index"],
        "orders/{action}" => ['namespace' => 'Orders', "controller" => "Index"],
        "orders/{controller}/{action}" => ["namespace" => "Orders"],

        "payments/offline" => ['namespace' => 'Payments', "controller" => "OfflinePaymentLink", "action" => "index"],
        "payments/offline/{action}" => ['namespace' => 'Payments', "controller" => "OfflinePaymentLink"],
        "payments/offline/{controller}/{action}" => ["namespace" => "Payments"],

        "payments" => ['namespace' => 'Payments', "controller" => "Index", "action" => "index"],
        "payments/{action}" => ['namespace' => 'Payments', "controller" => "Index"],
        "payments/{controller}/{action}" => ["namespace" => "Payments"],


    ];

    public static function getRoutes(): array
    {
        return static::$routes;
    }


}
