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

/* @bundles/PointBundle/Model/TriggerEventModel.php */
class __TwigTemplate_9feae130388e3ba147c5f7f2c27cce33 extends Template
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

namespace Mautic\\PointBundle\\Model;

use Mautic\\CoreBundle\\Model\\FormModel as CommonFormModel;
use Mautic\\PointBundle\\Entity\\TriggerEvent;
use Mautic\\PointBundle\\Entity\\TriggerEventRepository;
use Mautic\\PointBundle\\Form\\Type\\TriggerEventType;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;

/**
 * @extends CommonFormModel<TriggerEvent>
 */
class TriggerEventModel extends CommonFormModel
{
    /**
     * @return TriggerEventRepository
     */
    public function getRepository()
    {
        return \$this->em->getRepository(TriggerEvent::class);
    }

    public function getPermissionBase(): string
    {
        return \x27point:triggers\x27;
    }

    public function getEntity(\$id = null): ?TriggerEvent
    {
        if (null === \$id) {
            return new TriggerEvent();
        }

        return parent::getEntity(\$id);
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): \\Symfony\\Component\\Form\\FormInterface
    {
        if (!\$entity instanceof TriggerEvent) {
            throw new MethodNotAllowedHttpException([\x27Trigger\x27]);
        }

        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(TriggerEventType::class, \$entity, \$options);
    }

    /**
     * Get segments which are dependent on given segment.
     *
     * @param int \$segmentId
     */
    public function getReportIdsWithDependenciesOnSegment(\$segmentId): array
    {
        \$filter = [
            \x27force\x27  => [
                [\x27column\x27 => \x27e.type\x27, \x27expr\x27 => \x27eq\x27, \x27value\x27=>\x27lead.changelists\x27],
            ],
        ];
        \$entities = \$this->getEntities(
            [
                \x27filter\x27     => \$filter,
            ]
        );
        \$dependents = [];
        foreach (\$entities as \$entity) {
            \$retrFilters = \$entity->getProperties();
            foreach (\$retrFilters as \$eachFilter) {
                if (in_array(\$segmentId, \$eachFilter)) {
                    \$dependents[] = \$entity->getTrigger()->getId();
                }
            }
        }

        return \$dependents;
    }

    /**
     * @return array<int, int>
     */
    public function getPointTriggerIdsWithDependenciesOnEmail(int \$emailId): array
    {
        \$filter = [
            \x27force\x27  => [
                [\x27column\x27 => \x27e.type\x27, \x27expr\x27 => \x27in\x27, \x27value\x27 => [\x27email.send\x27, \x27email.send_to_user\x27]],
            ],
        ];
        \$entities = \$this->getEntities(
            [
                \x27filter\x27     => \$filter,
            ]
        );
        \$triggerIds = [];
        foreach (\$entities as \$entity) {
            \$properties = \$entity->getProperties();
            if (isset(\$properties[\x27email\x27]) && (int) \$properties[\x27email\x27] === \$emailId) {
                \$triggerIds[] = \$entity->getTrigger()->getId();
            }
            if (isset(\$properties[\x27useremail\x27][\x27email\x27]) && (int) \$properties[\x27useremail\x27][\x27email\x27] === \$emailId) {
                \$triggerIds[] = \$entity->getTrigger()->getId();
            }
        }

        return array_unique(\$triggerIds);
    }

    /**
     * @return array<int, int>
     */
    public function getPointTriggerIdsWithDependenciesOnTag(string \$tagName): array
    {
        \$filter = [
            \x27force\x27  => [
                [\x27column\x27 => \x27e.type\x27, \x27expr\x27 => \x27eq\x27, \x27value\x27 => \x27lead.changetags\x27],
            ],
        ];
        \$entities = \$this->getEntities(
            [
                \x27filter\x27     => \$filter,
            ]
        );
        \$triggerIds = [];
        foreach (\$entities as \$entity) {
            \$properties = \$entity->getProperties();
            foreach (\$properties as \$property) {
                if (in_array(\$tagName, \$property)) {
                    \$triggerIds[] = \$entity->getTrigger()->getId();
                }
            }
        }

        return array_unique(\$triggerIds);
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
        return "@bundles/PointBundle/Model/TriggerEventModel.php";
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
        return new Source("", "@bundles/PointBundle/Model/TriggerEventModel.php", "/var/www/html/mautic/app/bundles/PointBundle/Model/TriggerEventModel.php");
    }
}
