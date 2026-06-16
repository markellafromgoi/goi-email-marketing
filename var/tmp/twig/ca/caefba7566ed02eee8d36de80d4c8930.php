<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @bundles/FormBundle/EventListener/PointSubscriber.php */
class __TwigTemplate_fa569896d515579501e9c07ec58565be extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<?php

namespace Mautic\\FormBundle\\EventListener;

use Mautic\\FormBundle\\Event\\SubmissionEvent;
use Mautic\\FormBundle\\Form\\Type\\PointActionFormSubmitType;
use Mautic\\FormBundle\\FormEvents;
use Mautic\\PointBundle\\Event\\PointBuilderEvent;
use Mautic\\PointBundle\\Model\\PointModel;
use Mautic\\PointBundle\\PointEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class PointSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private PointModel \$pointModel,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            PointEvents::POINT_ON_BUILD => [\x27onPointBuild\x27, 0],
            FormEvents::FORM_ON_SUBMIT  => [\x27onFormSubmit\x27, 0],
        ];
    }

    public function onPointBuild(PointBuilderEvent \$event): void
    {
        \$action = [
            \x27group\x27       => \x27mautic.form.point.action\x27,
            \x27label\x27       => \x27mautic.form.point.action.submit\x27,
            \x27description\x27 => \x27mautic.form.point.action.submit_descr\x27,
            \x27callback\x27    => [\\Mautic\\FormBundle\\Helper\\PointActionHelper::class, \x27validateFormSubmit\x27],
            \x27formType\x27    => PointActionFormSubmitType::class,
        ];

        \$event->addAction(\x27form.submit\x27, \$action);
    }

    /**
     * Trigger point actions for form submit.
     */
    public function onFormSubmit(SubmissionEvent \$event): void
    {
        \$this->pointModel->triggerAction(\x27form.submit\x27, \$event->getSubmission());
    }
}
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/FormBundle/EventListener/PointSubscriber.php";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/FormBundle/EventListener/PointSubscriber.php", "/var/www/html/mautic/app/bundles/FormBundle/EventListener/PointSubscriber.php");
    }
}
