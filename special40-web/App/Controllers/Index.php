<?php

namespace App\Controllers;

use App\Controllers\AccessControls\PublicAccess;
use App\Models\Events\Config;
use Core\Controller;
use Core\View;
use Library\Tools\Debug;
use Library\Tools\JWTWrapper;


class Index extends Controller
{

    use PublicAccess;

    public function indexAction()
    {
        View::renderTemplate(template: "pages/index.twig");
    }



    public function aboutAction()
    {
        View::renderTemplate(template: "pages/about.twig");
    }

    public function classroomAction()
    {
        View::renderTemplate(template: "pages/classroom.twig");
    }

    public function enrollNowAction()
    {
        View::renderTemplate(template: "pages/enroll-now.twig");
    }
    public function paymentLinkAction(): void
    {
        View::renderTemplate("pages/application-forms/payment-link.twig");
    }

    public function contactAction()
    {
        View::renderTemplate(template: "pages/contact.twig");
    }
    public function galleryAction()
    {
        View::renderTemplate(template: "pages/gallery.twig");
    }

    public function afmAction()
    {
        View::renderTemplate(template: "pages/afm.twig");
    }

    public function afmGulfAction()
    {
        View::renderTemplate(template: "pages/afm-gulf.twig");
    }
    public function uaeZohoAccountingAction()
    {
        View::renderTemplate(template: "pages/uae-zoho-accounting.twig");
    }
    public function studentAgreementAction()
    {
        View::renderTemplate(template: "pages/student-agreement.twig");
    }
    public function privacyPolicyAction()
    {
        View::renderTemplate(template: "pages/legal/privacy-policy.twig");
    }
    public function termsAndConditionsAction()
    {
        View::renderTemplate(template: "pages/legal/terms-and-conditions.twig");
    }
    public function refundPolicyAction()
    {
        View::renderTemplate(template: "pages/legal/refund-policy.twig");
    }
    public function thankYouAction()
    {
        View::renderTemplate(template: "pages/thank-you.twig");
    }


}
