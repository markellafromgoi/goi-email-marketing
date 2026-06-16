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

/* @bundles/FormBundle/EventListener/CustomFieldSubscriber.php */
class __TwigTemplate_8dd995410d14d34074f8a821e307ad29 extends Template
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

declare(strict_types=1);

namespace Mautic\\FormBundle\\EventListener;

use Mautic\\FormBundle\\Entity\\FieldRepository;
use Mautic\\FormBundle\\Model\\FormModel;
use Mautic\\LeadBundle\\Event\\LeadFieldEvent;
use Mautic\\LeadBundle\\LeadEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

final class CustomFieldSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private FieldRepository \$fieldRepository,
        private FormModel \$formModel,
    ) {
    }

    /**
     * @return mixed[]
     */
    public static function getSubscribedEvents(): array
    {
        return [
            LeadEvents::FIELD_POST_SAVE => [\x27regenerateFormCache\x27, 0],
        ];
    }

    /**
     * If a custom (contact) field options change then we need to regenerate HTML cache of the forms
     * that use that field so that the new options are shown.
     */
    public function regenerateFormCache(LeadFieldEvent \$event): void
    {
        \$customField = \$event->getField();

        if (!in_array(\$customField->getType(), [\x27multiselect\x27, \x27select\x27])) {
            return;
        }

        \$affectedFormFields = \$this->fieldRepository->getFormFieldsMappedToLeadField(\$customField);

        \$clearedFormIds = [];

        foreach (\$affectedFormFields as \$formField) {
            if (empty(\$formField->getProperties()[\x27syncList\x27])) {
                continue;
            }

            \$form = \$formField->getForm();

            if (in_array(\$form->getId(), \$clearedFormIds)) {
                continue;
            }

            \$this->formModel->generateHtml(\$form);
            \$clearedFormIds[] = \$form->getId();
        }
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
        return "@bundles/FormBundle/EventListener/CustomFieldSubscriber.php";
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
        return new Source("", "@bundles/FormBundle/EventListener/CustomFieldSubscriber.php", "/var/www/html/mautic/app/bundles/FormBundle/EventListener/CustomFieldSubscriber.php");
    }
}
