<?php

namespace App;



class Routes
{

    private static array $routes = [

        "index" => ["controller" => "Index", "action" => "indexBk"],
        "about" => ["controller" => "Index", "action" => "about"],
        "classroom" => ["controller" => "Index", "action" => "classroom"],
        "privacy-policy" => ["controller" => "Index", "action" => "privacyPolicy"],
        "terms-and-conditions" => ["controller" => "Index", "action" => "termsAndConditions"],
        "refund-policy" => ["controller" => "Index", "action" => "refundPolicy"],
        "thank-you" => ["controller" => "Index", "action" => "thankYou"],

        "leads" => ['namespace' => 'Leads', "controller" => "Index", "action" => "index"],
        "leads/{action}" => ['namespace' => 'Leads', "controller" => "Index"],
        "leads/{controller}/{action}" => ["namespace" => "Leads"],

        "application-forms" => ['namespace' => 'ApplicationForms', "controller" => "Index", "action" => "index"],
        "application-forms/{action}" => ['namespace' => 'ApplicationForms', "controller" => "Index"],
        "application-forms/{controller}/{action}" => ["namespace" => "ApplicationForms"],

        "feedback" => ['namespace' => 'Feedbacks', "controller" => "Index", "action" => "index"],
        "feedback/{action}" => ['namespace' => 'Feedbacks', "controller" => "Index"],
        "feedback/{controller}/{action}" => ["namespace" => "Feedbacks"],

        "placement-feedback" => ['namespace' => 'PlacementFeedbacks', "controller" => "Index", "action" => "index"],
        "placement-feedback/{action}" => ['namespace' => 'PlacementFeedbacks', "controller" => "Index"],
        "placement-feedback/{controller}/{action}" => ["namespace" => "PlacementFeedbacks"],
 
        "prebookings" => ['namespace' => 'LandingPage', "controller" => "PreBooking", "action" => "index"],
        "prebookings/thankyou" => ['namespace' => 'LandingPage', "controller" => "PreBooking", "action" => "thankyou"],

        "blogs" => ["controller" => "Blog", "action" => "index"],
        "blogs/list/{tag:.*?}" => ["controller" => "Blog", "action" => "list"],
        "blogs/{url:.*?}" => ["controller" => "Blog", "action" => "blogView"],

        "tests/submit" => ['namespace' => 'Tests',"controller" => "Index", "action" => "testSubmit"],
        "tests/{test:.*?}" => ['namespace' => 'Tests',"controller" => "Index", "action" => "test"],
        "tests/{action}" => ['namespace' => 'Tests',"controller" => "Index"],
        "tests/{controller}/{action}" => ['namespace' => 'Tests'],

        "quiz/submit" => ['namespace' => 'Quiz',"controller" => "Index", "action" => "quizSubmit"],
        "quiz/thank-you" => ['namespace' => 'Quiz',"controller" => "Index", "action" => "thankYou"],
        "quiz/print-report" => ['namespace' => 'Quiz',"controller" => "Index", "action" => "printReport"],
        "quiz/{test:.*?}" => ['namespace' => 'Quiz',"controller" => "Index", "action" => "quiz"],
        "quiz/{action}" => ['namespace' => 'Quiz',"controller" => "Index"],
        "quiz/{controller}/{action}" => ['namespace' => 'Quiz'],

        "sf-application" => ['namespace' => 'Tests',"controller" => "Index", "action" => "sfApplication"],

        "payment-link" => ["controller" => "Index", "action" => "paymentLink"],

        "afm-test/thank-you" => ['namespace' => 'AFMTest',"controller" => "Index", "action" => "thankYou"],

        "afm-test" => ['namespace' => 'AFMTest',"controller" => "Index", "action" => "index"],
        "contact" => ["controller" => "Index", "action" => "contact"],
        "gallery" => ["controller" => "Index", "action" => "gallery"],
       /* "afm" => ["controller" => "Index", "action" => "afm"],
        "afm-india" => ["controller" => "Index", "action" => "afm"],*/
        
        "afm-gulf" => ["controller" => "Index", "action" => "afmGulf"],
        "uae-zoho-accounting" => ["controller" => "Index", "action" => "uaeZohoAccounting"],
        "student-agreement" => ["controller" => "Index", "action" => "studentAgreement"],
        "afm-india-m/" => ['namespace' => 'Courses',"controller" => "Index", "action" => "course"],
        "afm-india-m" => ['namespace' => 'Courses',"controller" => "Index", "action" => "course"],

        "entrepreneurship-challenge/register" => ['namespace' => 'EntrepreneurshipChallenge', "controller" => "Dashboard", "action" => "register"],

        "entrepreneurship-challenge" => ['namespace' => 'EntrepreneurshipChallenge', "controller" => "Index", "action" => "index"],
        "entrepreneurship-challenge/{action}" => ['namespace' => 'EntrepreneurshipChallenge', "controller" => "Index"],
        "entrepreneurship-challenge/{controller}/{action}" => ["namespace" => "EntrepreneurshipChallenge"],

        "customers" => ['namespace' => 'Customers',"controller" => "Index", "action" => "index"],
        "customers/{action}" => ['namespace' => 'Customers',"controller" => "Index"],
        "customers/{controller}/{action}" => ['namespace' => 'Customers'],

        "course/{course:.*?}"  => ['namespace' => 'Courses',"controller" => "Index", "action" => "viewCourse"],
        "courses/purchase/start" => ['namespace' => 'Courses',"controller" => "Purchase", "action" => "start"],

        "courses" => ['namespace' => 'Courses',"controller" => "Index", "action" => "index"],
        "courses/{action}" => ['namespace' => 'Courses',"controller" => "Index"],
        "courses/{controller}/{action}" => ['namespace' => 'Courses'],


        /*for icici pg team testing */
        /*"payments/icici/payment-start" => ["namespace" => "Payments", "controller" => "ICICI", "action" => "paymentStartTemp"],
        "payments/icici/start-payment" => ["namespace" => "Payments", "controller" => "ICICI", "action" => "paymentWithoutOrder"],*/
        /*end of for icici pg team testing*/

        "payments/icici/offline-payment-start-page" => ["namespace" => "Payments", "controller" => "ICICI", "action" => "offlinePaymentStartPage"],
        "payments/icici/payment-start" => ["namespace" => "Payments", "controller" => "ICICI", "action" => "paymentStart"],
        "payments/icici/payment-start-link" => ["namespace" => "Payments", "controller" => "ICICI", "action" => "paymentStartLink"],
        "payments/icici/payment-without-order" => ["namespace" => "Payments", "controller" => "ICICI", "action" => "paymentWithoutOrder"],
        "payments/icici/generate-payment-gateway-url" => ["namespace" => "Payments", "controller" => "ICICI", "action" => "generatePaymentGatewayURL"],
        "payments/icici/close" => ["namespace" => "Payments", "controller" => "ICICI", "action" => "close"],

        "user/profile" => ['namespace' => 'Users',"controller" => "Index", "action" => "profile"],
        "user/profile/{action}" => ['namespace' => 'Users',"controller" => "Index"],

        "user/purchased-courses" => ['namespace' => 'Users',"controller" => "Course", "action" => "index"],
        "user/purchased-courses/{action}" => ['namespace' => 'Users',"controller" => "Course"],
        "user/purchased-courses/{controller}/{action}" => ['namespace' => 'Users'],

        "offline-student" => ['namespace' => 'OfflineStudents', "controller" => "Index", "action" => "index"],
        "offline-student/{action}" => ['namespace' => 'OfflineStudents', "controller" => "Index"],
        "offline-student/{controller}/{action}" => ["namespace" => "OfflineStudents"],


    ];


    public static function getRoutes(): array
    {
        return static::$routes;
    }


}
