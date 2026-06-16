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

/* @bundles/StageBundle/Model/StageModel.php */
class __TwigTemplate_37cf0e653c6a5043a807bf0bc3c5a666 extends Template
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

namespace Mautic\\StageBundle\\Model;

use Doctrine\\ORM\\EntityManager;
use Mautic\\CoreBundle\\Helper\\Chart\\ChartQuery;
use Mautic\\CoreBundle\\Helper\\Chart\\LineChart;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\FormModel as CommonFormModel;
use Mautic\\CoreBundle\\Model\\GlobalSearchInterface;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\StageBundle\\Entity\\Stage;
use Mautic\\StageBundle\\Event\\StageBuilderEvent;
use Mautic\\StageBundle\\Event\\StageEvent;
use Mautic\\StageBundle\\Form\\Type\\StageType;
use Mautic\\StageBundle\\StageEvents;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Contracts\\EventDispatcher\\Event;

/**
 * @extends CommonFormModel<Stage>
 */
class StageModel extends CommonFormModel implements GlobalSearchInterface
{
    public function __construct(
        protected LeadModel \$leadModel,
        UserHelper \$userHelper,
        EntityManager \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        LoggerInterface \$mauticLogger,
        CoreParametersHelper \$coreParametersHelper,
    ) {
        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$coreParametersHelper);
    }

    /**
     * @return \\Mautic\\StageBundle\\Entity\\StageRepository
     */
    public function getRepository()
    {
        return \$this->em->getRepository(Stage::class);
    }

    public function getPermissionBase(): string
    {
        return \x27stage:stages\x27;
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): \\Symfony\\Component\\Form\\FormInterface
    {
        if (!\$entity instanceof Stage) {
            throw new MethodNotAllowedHttpException([\x27Stage\x27]);
        }
        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(StageType::class, \$entity, \$options);
    }

    public function getEntity(\$id = null): ?Stage
    {
        if (null === \$id) {
            return new Stage();
        }

        return parent::getEntity(\$id);
    }

    /**
     * @throws MethodNotAllowedHttpException
     */
    protected function dispatchEvent(\$action, &\$entity, \$isNew = false, ?Event \$event = null): ?Event
    {
        if (!\$entity instanceof Stage) {
            throw new MethodNotAllowedHttpException([\x27Stage\x27]);
        }

        switch (\$action) {
            case \x27pre_save\x27:
                \$name = StageEvents::STAGE_PRE_SAVE;
                break;
            case \x27post_save\x27:
                \$name = StageEvents::STAGE_POST_SAVE;
                break;
            case \x27pre_delete\x27:
                \$name = StageEvents::STAGE_PRE_DELETE;
                break;
            case \x27post_delete\x27:
                \$name = StageEvents::STAGE_POST_DELETE;
                break;
            default:
                return null;
        }

        if (\$this->dispatcher->hasListeners(\$name)) {
            if (empty(\$event)) {
                \$event = new StageEvent(\$entity, \$isNew);
                \$event->setEntityManager(\$this->em);
            }

            \$this->dispatcher->dispatch(\$event, \$name);

            return \$event;
        }

        return null;
    }

    /**
     * Gets array of custom actions from bundles subscribed StageEvents::STAGE_ON_BUILD.
     *
     * @return mixed
     */
    public function getStageActions()
    {
        static \$actions;

        if (empty(\$actions)) {
            // build them
            \$actions = [];
            \$event   = new StageBuilderEvent(\$this->translator);
            \$this->dispatcher->dispatch(\$event, StageEvents::STAGE_ON_BUILD);
            \$actions[\x27actions\x27] = \$event->getActions();
            \$actions[\x27list\x27]    = \$event->getActionList();
            \$actions[\x27choices\x27] = \$event->getActionChoices();
        }

        return \$actions;
    }

    /**
     * Get line chart data of stages.
     *
     * @param ?string \$unit          {@link php.net/manual/en/function.date.php#refsect1-function.date-parameters}
     * @param string  \$dateFormat
     * @param array   \$filter
     * @param bool    \$canViewOthers
     */
    public function getStageLineChartData(\$unit, \\DateTime \$dateFrom, \\DateTime \$dateTo, \$dateFormat = null, \$filter = [], \$canViewOthers = true): array
    {
        \$chart = new LineChart(\$unit, \$dateFrom, \$dateTo, \$dateFormat);
        \$query = new ChartQuery(\$this->em->getConnection(), \$dateFrom, \$dateTo);
        \$q     = \$query->prepareTimeDataQuery(\x27lead_stages_change_log\x27, \x27date_added\x27, \$filter);

        if (!\$canViewOthers) {
            \$q->join(\x27t\x27, MAUTIC_TABLE_PREFIX.\x27leads\x27, \x27l\x27, \x27l.id = t.lead_id\x27)
                ->andWhere(\x27l.owner_id = :userId\x27)
                ->setParameter(\x27userId\x27, \$this->userHelper->getUser()->getId());
        }

        \$data = \$query->loadAndBuildTimeData(\$q);
        \$chart->setDataset(\$this->translator->trans(\x27mautic.stage.changes\x27), \$data);

        return \$chart->render();
    }

    /**
     * @return array
     */
    public function getUserStages()
    {
        \$user = (!\$this->security->isGranted(\x27stage:stages:viewother\x27)) ?
            \$this->userHelper->getUser() : false;

        return \$this->getRepository()->getStages(\$user);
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
        return "@bundles/StageBundle/Model/StageModel.php";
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
        return new Source("", "@bundles/StageBundle/Model/StageModel.php", "/var/www/html/mautic/app/bundles/StageBundle/Model/StageModel.php");
    }
}
