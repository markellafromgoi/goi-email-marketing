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

/* @bundles/LeadBundle/Field/LeadFieldDeleter.php */
class __TwigTemplate_2e478afd227188c51f8659a7e93de01d extends Template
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

namespace Mautic\\LeadBundle\\Field;

use Mautic\\CoreBundle\\Helper\\DateTimeHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\LeadBundle\\Entity\\LeadField;
use Mautic\\LeadBundle\\Entity\\LeadFieldRepository;
use Mautic\\LeadBundle\\Exception\\NoListenerException;
use Mautic\\LeadBundle\\Field\\Dispatcher\\FieldDeleteDispatcher;
use Mautic\\LeadBundle\\Field\\Settings\\BackgroundSettings;

class LeadFieldDeleter
{
    public function __construct(
        private LeadFieldRepository \$leadFieldRepository,
        private FieldDeleteDispatcher \$fieldDeleteDispatcher,
        private UserHelper \$userHelper,
        private BackgroundSettings \$backgroundSettings,
    ) {
    }

    /**
     * @param bool \$isBackground - if processing in background
     */
    public function deleteLeadFieldEntity(LeadField \$leadField, bool \$isBackground = false): void
    {
        \$shouldProcessInBackground = \$this->backgroundSettings->shouldProcessColumnChangeInBackground();

        if (\$shouldProcessInBackground && !\$isBackground) {
            return;
        }

        \$leadField->deletedId = \$leadField->getId();
        \$this->leadFieldRepository->deleteEntity(\$leadField);

        try {
            \$this->fieldDeleteDispatcher->dispatchPostDeleteEvent(\$leadField);
        } catch (NoListenerException) {
        }
    }

    /**
     * Marks the field for delation in the background and sets the modified by user who
     * will be used as the user who will actually delete the field in the background.
     * Such soft-deleted field will disappear from the UI.
     *
     * Note: The LeadModel would set most of this for us, but cannot be used due to circular dependency.
     */
    public function deleteLeadFieldEntityWithoutColumnRemoved(LeadField \$leadField): void
    {
        \$currentUser = \$this->userHelper->getUser();
        \$leadField->setColumnIsNotRemoved();
        \$leadField->setModifiedBy(\$currentUser);
        \$leadField->setModifiedByUser(\$currentUser?->getName());
        \$leadField->setDateModified((new DateTimeHelper())->getDateTime());
        \$leadField->setIsPublished(false);

        \$this->leadFieldRepository->saveEntity(\$leadField);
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
        return "@bundles/LeadBundle/Field/LeadFieldDeleter.php";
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
        return new Source("", "@bundles/LeadBundle/Field/LeadFieldDeleter.php", "/var/www/html/mautic/app/bundles/LeadBundle/Field/LeadFieldDeleter.php");
    }
}
