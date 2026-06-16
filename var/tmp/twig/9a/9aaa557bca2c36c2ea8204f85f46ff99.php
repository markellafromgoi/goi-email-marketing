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

/* @bundles/DashboardBundle/Model/DashboardModel.php */
class __TwigTemplate_d57e79fa6fec584202c3bf7063dd9f87 extends Template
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

namespace Mautic\\DashboardBundle\\Model;

use Doctrine\\ORM\\EntityManagerInterface;
use Mautic\\CacheBundle\\Cache\\CacheProviderTagAwareInterface;
use Mautic\\CoreBundle\\Helper\\CacheStorageHelper;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\Filesystem;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Helper\\PathsHelper;
use Mautic\\CoreBundle\\Helper\\UserHelper;
use Mautic\\CoreBundle\\Model\\FormModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\DashboardBundle\\DashboardEvents;
use Mautic\\DashboardBundle\\Entity\\Widget;
use Mautic\\DashboardBundle\\Entity\\WidgetRepository;
use Mautic\\DashboardBundle\\Event\\WidgetDetailEvent;
use Mautic\\DashboardBundle\\Factory\\WidgetDetailEventFactory;
use Mautic\\DashboardBundle\\Form\\Type\\WidgetType;
use Psr\\Log\\LoggerInterface;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;
use Symfony\\Component\\Filesystem\\Exception\\IOException;
use Symfony\\Component\\Form\\FormFactoryInterface;
use Symfony\\Component\\HttpFoundation\\RequestStack;
use Symfony\\Component\\HttpKernel\\Exception\\MethodNotAllowedHttpException;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;

/**
 * @extends FormModel<Widget>
 */
class DashboardModel extends FormModel
{
    public function __construct(
        CoreParametersHelper \$coreParametersHelper,
        private PathsHelper \$pathsHelper,
        private WidgetDetailEventFactory \$widgetEventFactory,
        private Filesystem \$filesystem,
        private RequestStack \$requestStack,
        EntityManagerInterface \$em,
        CorePermissions \$security,
        EventDispatcherInterface \$dispatcher,
        UrlGeneratorInterface \$router,
        Translator \$translator,
        UserHelper \$userHelper,
        LoggerInterface \$mauticLogger,
        private CacheProviderTagAwareInterface \$cacheProvider,
    ) {
        parent::__construct(\$em, \$security, \$dispatcher, \$router, \$translator, \$userHelper, \$mauticLogger, \$coreParametersHelper);
    }

    public function getRepository(): WidgetRepository
    {
        return \$this->em->getRepository(Widget::class);
    }

    public function getPermissionBase(): string
    {
        return \x27dashboard:widgets\x27;
    }

    /**
     * Get a specific entity or generate a new one if id is empty.
     */
    public function getEntity(\$id = null): ?Widget
    {
        if (null === \$id) {
            return new Widget();
        }

        return parent::getEntity(\$id);
    }

    /**
     * Load widgets for the current user from database.
     *
     * @param bool \$ignorePaginator
     *
     * @return array
     */
    public function getWidgets(\$ignorePaginator = false)
    {
        return \$this->getEntities([
            \x27orderBy\x27 => \x27w.ordering\x27,
            \x27filter\x27  => [
                \x27force\x27 => [
                    [
                        \x27column\x27 => \x27w.createdBy\x27,
                        \x27expr\x27   => \x27eq\x27,
                        \x27value\x27  => \$this->userHelper->getUser()->getId(),
                    ],
                ],
            ],
            \x27ignore_paginator\x27 => \$ignorePaginator,
        ]);
    }

    /**
     * Creates an array that represents the dashboard and all its widgets.
     * Useful for dashboard exports.
     *
     * @param string \$name
     */
    public function toArray(\$name): array
    {
        return [
            \x27name\x27        => \$name,
            \x27description\x27 => \$this->generateDescription(),
            \x27widgets\x27     => array_map(
                fn (\$widget) => \$widget->toArray(),
                \$this->getWidgets(true)
            ),
        ];
    }

    /**
     * Saves the dashboard snapshot to the user folder.
     *
     * @param string \$name
     *
     * @throws IOException
     */
    public function saveSnapshot(\$name): void
    {
        \$dir      = \$this->pathsHelper->getSystemPath(\x27dashboard.user\x27);
        \$filename = InputHelper::filename(\$name, \x27json\x27);
        \$path     = \$dir.\x27/\x27.\$filename;
        \$this->filesystem->dumpFile(\$path, json_encode(\$this->toArray(\$name)));
    }

    /**
     * Generates a translatable description for a dashboard.
     */
    public function generateDescription(): string
    {
        return \$this->translator->trans(
            \x27mautic.dashboard.generated_by\x27,
            [
                \x27%name%\x27 => \$this->userHelper->getUser()->getName(),
                \x27%date%\x27 => (new \\DateTime())->format(\x27Y-m-d H:i:s\x27),
            ]
        );
    }

    /**
     * Fill widgets with their empty content.
     *
     * @param array<mixed> \$widgets
     */
    public function populateWidgetPreviews(&\$widgets): void
    {
        if (count(\$widgets)) {
            foreach (\$widgets as &\$widget) {
                \$this->populateWidgetPreview(\$widget);
            }
        }
    }

    /**
     * Fill widgets with their content.
     *
     * @param array \$widgets
     * @param array \$filter
     */
    public function populateWidgetsContent(&\$widgets, \$filter = []): void
    {
        if (count(\$widgets)) {
            foreach (\$widgets as &\$widget) {
                if (!\$widget instanceof Widget) {
                    \$widget = \$this->populateWidgetEntity(\$widget);
                }
                \$this->populateWidgetContent(\$widget, \$filter);
            }
        }
    }

    /**
     * Creates a new Widget object from an array data.
     */
    public function populateWidgetEntity(array \$data): Widget
    {
        \$entity = new Widget();

        foreach (\$data as \$property => \$value) {
            \$method = \x27set\x27.ucfirst(\$property);
            if (method_exists(\$entity, \$method)) {
                \$entity->\$method(\$value);
            }
            unset(\$data[\$property]);
        }

        return \$entity;
    }

    /**
     * Populate widget preview.
     */
    public function populateWidgetPreview(Widget \$widget): void
    {
        \$event = \$this->widgetEventFactory->create(\$widget);

        \$this->dispatcher->dispatch(\$event, DashboardEvents::DASHBOARD_ON_MODULE_DETAIL_PRE_LOAD);
    }

    /**
     * Load widget content from the onWidgetDetailGenerate event.
     *
     * @param array \$filter
     */
    public function populateWidgetContent(Widget \$widget, \$filter = []): void
    {
        \$defaultTimeout = \$this->coreParametersHelper->get(\x27cached_data_timeout\x27);

        // Timeout 0 will be interpreted as endless cache, so we set it to -1 which will be interpreted as no cache
        if (0 === \$defaultTimeout) {
            \$defaultTimeout = -1;
        }

        if (null === \$widget->getCacheTimeout() || -1 === \$widget->getCacheTimeout()) {
            \$widget->setCacheTimeout(\$defaultTimeout);
        }

        // Merge global filter with widget params
        \$widgetParams = \$widget->getParams();
        \$resultParams = array_merge(\$widgetParams, \$filter);

        // Add the user timezone
        if (empty(\$resultParams[\x27timezone\x27])) {
            \$resultParams[\x27timezone\x27] = \$this->userHelper->getUser()->getTimezone();
        }

        // Clone the objects in param array to avoid reference issues if some subscriber changes them
        foreach (\$resultParams as &\$param) {
            if (is_object(\$param)) {
                \$param = clone \$param;
            }
        }

        \$widget->setParams(\$resultParams);

        try {
            \$this->dispatcher->dispatch(
                \$this->widgetEventFactory->create(\$widget),
                DashboardEvents::DASHBOARD_ON_MODULE_DETAIL_GENERATE
            );
        } catch (\\Throwable \$e) {
            \$this->logger->error(
                \x27Dashboard widget \"{type}\" failed to load: {message}\x27,
                [\x27type\x27 => \$widget->getType(), \x27message\x27 => \$e->getMessage(), \x27exception\x27 => \$e]
            );
            \$widget->setErrorMessage(\x27mautic.dashboard.widget.load.failed\x27);
        }
    }

    /**
     * Clears the temporary widget cache.
     */
    public function clearDashboardCache(): void
    {
        \$cacheDir     = \$this->coreParametersHelper->get(\x27cached_data_dir\x27, \$this->pathsHelper->getSystemPath(\x27cache\x27, true));
        \$cacheStorage = new CacheStorageHelper(CacheStorageHelper::ADAPTOR_FILESYSTEM, \$this->userHelper->getUser()->getId(), null, \$cacheDir);

        \$cacheStorage->clear();

        \$this->cacheProvider->invalidateTags([WidgetDetailEvent::DASHBOARD_CACHE_TAG]);
    }

    /**
     * @param Widget      \$entity
     * @param string|null \$action
     * @param array       \$options
     *
     * @return \\Symfony\\Component\\Form\\FormInterface<mixed>
     *
     * @throws MethodNotAllowedHttpException
     */
    public function createForm(\$entity, FormFactoryInterface \$formFactory, \$action = null, \$options = []): \\Symfony\\Component\\Form\\FormInterface
    {
        if (!\$entity instanceof Widget) {
            throw new MethodNotAllowedHttpException([\x27Widget\x27], \x27Entity must be of class Widget()\x27);
        }

        if (!empty(\$action)) {
            \$options[\x27action\x27] = \$action;
        }

        return \$formFactory->create(WidgetType::class, \$entity, \$options);
    }

    /**
     * Create/edit entity.
     *
     * @param object \$entity
     * @param bool   \$unlock
     *
     * @throws \\Exception
     */
    public function saveEntity(\$entity, \$unlock = true): void
    {
        // Set widget name from widget type if empty
        if (!\$entity->getName()) {
            \$entity->setName(\$this->translator->trans(\x27mautic.widget.\x27.\$entity->getType()));
        }

        \$entity->setDateModified(new \\DateTime());

        parent::saveEntity(\$entity, \$unlock);
    }

    /**
     * Generate default date range filter and time unit.
     */
    public function getDefaultFilter(): array
    {
        \$dateRangeDefault = \$this->coreParametersHelper->get(\x27default_daterange_filter\x27, \x27-1 month\x27);
        \$dateRangeStart   = new \\DateTime();
        \$dateRangeStart->modify(\$dateRangeDefault);

        \$session  = \$this->requestStack->getSession();
        \$today    = new \\DateTime();
        \$dateFrom = new \\DateTime(\$session->get(\x27mautic.daterange.form.from\x27, \$dateRangeStart->format(\x27Y-m-d 00:00:00\x27)));
        \$dateTo   = new \\DateTime(\$session->get(\x27mautic.daterange.form.to\x27, \$today->format(\x27Y-m-d 23:59:59\x27)));

        return [
            \x27dateFrom\x27 => \$dateFrom,
            \x27dateTo\x27   => \$dateTo->modify(\x2723:59:59\x27), // till end of the \x27to\x27 date selected
        ];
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
        return "@bundles/DashboardBundle/Model/DashboardModel.php";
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
        return new Source("", "@bundles/DashboardBundle/Model/DashboardModel.php", "/var/www/html/mautic/app/bundles/DashboardBundle/Model/DashboardModel.php");
    }
}
