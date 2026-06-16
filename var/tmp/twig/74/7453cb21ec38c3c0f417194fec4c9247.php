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

/* @bundles/CategoryBundle/EventListener/CategorySubscriber.php */
class __TwigTemplate_8370e46338a15805ac597779825fbb1c extends Template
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

namespace Mautic\\CategoryBundle\\EventListener;

use Mautic\\CategoryBundle\\CategoryEvents;
use Mautic\\CategoryBundle\\Event\\CategoryEvent;
use Mautic\\CategoryBundle\\Event\\CategoryTypeEntityEvent;
use Mautic\\CategoryBundle\\Event\\CategoryTypesEvent;
use Mautic\\CategoryBundle\\Model\\CategoryModel;
use Mautic\\CoreBundle\\Exception\\RecordCanNotBeDeletedException;
use Mautic\\CoreBundle\\Helper\\BundleHelper;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class CategorySubscriber implements EventSubscriberInterface
{
    public function __construct(
        private BundleHelper \$bundleHelper,
        private IpLookupHelper \$ipLookupHelper,
        private AuditLogModel \$auditLogModel,
        private CategoryModel \$categoryModel,
        private TranslatorInterface \$translator,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CategoryEvents::CATEGORY_ON_BUNDLE_LIST_BUILD => [\x27onCategoryBundleListBuild\x27, 0],
            CategoryEvents::CATEGORY_POST_SAVE            => [\x27onCategoryPostSave\x27, 0],
            CategoryEvents::CATEGORY_POST_DELETE          => [\x27onCategoryDelete\x27, 0],
            CategoryEvents::CATEGORY_PRE_DELETE           => [\x27onCategoryPreDelete\x27, 0],
            CategoryTypeEntityEvent::class                => [\x27onCategoryTypeEntity\x27, 0],
        ];
    }

    /**
     * Add bundle to the category.
     */
    public function onCategoryBundleListBuild(CategoryTypesEvent \$event): void
    {
        \$bundles = \$this->bundleHelper->getMauticBundles(true);

        foreach (\$bundles as \$bundle) {
            if (!empty(\$bundle[\x27config\x27][\x27categories\x27])) {
                foreach (\$bundle[\x27config\x27][\x27categories\x27] as \$type => \$data) {
                    \$event->addCategoryType(\$type, \$data[\x27label\x27] ?? null);
                }
            }
        }
    }

    /**
     * Add an entry to the audit log.
     */
    public function onCategoryPostSave(CategoryEvent \$event): void
    {
        \$category = \$event->getCategory();
        if (\$details = \$event->getChanges()) {
            \$log = [
                \x27bundle\x27    => \x27category\x27,
                \x27object\x27    => \x27category\x27,
                \x27objectId\x27  => \$category->getId(),
                \x27action\x27    => (\$event->isNew()) ? \x27create\x27 : \x27update\x27,
                \x27details\x27   => \$details,
                \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
            ];
            \$this->auditLogModel->writeToLog(\$log);
        }
    }

    /**
     * Add a delete entry to the audit log.
     */
    public function onCategoryDelete(CategoryEvent \$event): void
    {
        \$category = \$event->getCategory();
        \$log      = [
            \x27bundle\x27    => \x27category\x27,
            \x27object\x27    => \x27category\x27,
            \x27objectId\x27  => \$category->deletedId,
            \x27action\x27    => \x27delete\x27,
            \x27details\x27   => [\x27name\x27 => \$category->getTitle()],
            \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
        ];
        \$this->auditLogModel->writeToLog(\$log);
    }

    public function onCategoryPreDelete(CategoryEvent \$event): void
    {
        if (\$usage = \$this->categoryModel->getUsage(\$event->getCategory())) {
            \$message = \$this->translator->trans(
                \x27mautic.category.is_in_use.delete\x27,
                [
                    \x27%entities%\x27     => implode(\x27, \x27, array_map(fn (\$entity): string => \$this->translator->trans(\$entity[\x27label\x27]).\x27 Id: \x27.\$entity[\x27id\x27], \$usage)),
                    \x27%categoryName%\x27 => \$event->getCategory()->getTitle(),
                ],
                \x27validators\x27);
            throw new RecordCanNotBeDeletedException(\$message);
        }
    }

    public function onCategoryTypeEntity(CategoryTypeEntityEvent \$event): void
    {
        \$bundles = \$this->bundleHelper->getMauticBundles(true);

        foreach (\$bundles as \$bundle) {
            if (!empty(\$bundle[\x27config\x27][\x27categories\x27])) {
                foreach (\$bundle[\x27config\x27][\x27categories\x27] as \$type => \$data) {
                    \$event->addCategoryTypeEntity(\$type, \$data);
                }
            }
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
        return "@bundles/CategoryBundle/EventListener/CategorySubscriber.php";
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
        return new Source("", "@bundles/CategoryBundle/EventListener/CategorySubscriber.php", "/var/www/html/mautic/app/bundles/CategoryBundle/EventListener/CategorySubscriber.php");
    }
}
