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

/* @bundles/PageBundle/EventListener/PageSubscriber.php */
class __TwigTemplate_18e05c596865f58d7fca43b973e698d7 extends Template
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

namespace Mautic\\PageBundle\\EventListener;

use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\LanguageHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\CoreBundle\\Twig\\Helper\\AssetsHelper;
use Mautic\\PageBundle\\Entity\\Page;
use Mautic\\PageBundle\\Event as Events;
use Mautic\\PageBundle\\Event\\PageEditSubmitEvent;
use Mautic\\PageBundle\\Event\\PageEvent;
use Mautic\\PageBundle\\Model\\PageDraftModel;
use Mautic\\PageBundle\\Model\\PageModel;
use Mautic\\PageBundle\\PageEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException;

class PageSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private AssetsHelper \$assetsHelper,
        private IpLookupHelper \$ipLookupHelper,
        private AuditLogModel \$auditLogModel,
        private LanguageHelper \$languageHelper,
        private PageModel \$pageModel,
        private PageDraftModel \$pageDraftModel,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            PageEvents::PAGE_POST_SAVE      => [\x27onPagePostSave\x27, 0],
            PageEvents::PAGE_POST_DELETE    => [\x27onPageDelete\x27, 0],
            PageEvents::PAGE_ON_DISPLAY     => [\x27onPageDisplay\x27, -255], // We want this to run last
            PageEditSubmitEvent::class      => [\x27managePageDraft\x27],
        ];
    }

    /**
     * Add an entry to the audit log.
     */
    public function onPagePostSave(PageEvent \$event): void
    {
        \$page = \$event->getPage();
        if (\$details = \$event->getChanges()) {
            \$log = [
                \x27bundle\x27    => \x27page\x27,
                \x27object\x27    => \x27page\x27,
                \x27objectId\x27  => \$page->getId(),
                \x27action\x27    => (\$event->isNew()) ? \x27create\x27 : \x27update\x27,
                \x27details\x27   => \$details,
                \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
            ];
            \$this->auditLogModel->writeToLog(\$log);
        }
        if (!array_key_exists(\$page->getLanguage(), \$this->languageHelper->getSupportedLanguages())) {
            \$this->languageHelper->extractLanguagePackage(\$page->getLanguage());
        }
    }

    /**
     * Add a delete entry to the audit log.
     */
    public function onPageDelete(PageEvent \$event): void
    {
        \$page = \$event->getPage();
        \$log  = [
            \x27bundle\x27    => \x27page\x27,
            \x27object\x27    => \x27page\x27,
            \x27objectId\x27  => \$page->deletedId,
            \x27action\x27    => \x27delete\x27,
            \x27details\x27   => [\x27name\x27 => \$page->getTitle()],
            \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
        ];
        \$this->auditLogModel->writeToLog(\$log);
    }

    /**
     * Allow event listeners to add scripts to
     * - </head> : onPageDisplay_headClose
     * - <body>  : onPageDisplay_bodyOpen
     * - </body> : onPageDisplay_bodyClose.
     */
    public function onPageDisplay(Events\\PageDisplayEvent \$event): void
    {
        \$content = \$event->getContent();

        // Get scripts to insert before </head>
        ob_start();
        \$this->assetsHelper->outputScripts(\x27onPageDisplay_headClose\x27);
        \$headCloseScripts = ob_get_clean();

        if (\$headCloseScripts) {
            \$content = str_ireplace(\x27</head>\x27, \$headCloseScripts.\"\\n</head>\", \$content);
        }

        // Get scripts to insert after <body>
        ob_start();
        \$this->assetsHelper->outputScripts(\x27onPageDisplay_bodyOpen\x27);
        \$bodyOpenScripts = ob_get_clean();

        if (\$bodyOpenScripts) {
            preg_match(\x27/(<body[^>]*>)/i\x27, \$content, \$matches);

            \$content = str_ireplace(\$matches[0], \$matches[0].\"\\n\".\$bodyOpenScripts, \$content);
        }

        // Get scripts to insert before </body>
        ob_start();
        \$this->assetsHelper->outputScripts(\x27onPageDisplay_bodyClose\x27);
        \$bodyCloseScripts = ob_get_clean();

        if (\$bodyCloseScripts) {
            \$content = str_ireplace(\x27</body>\x27, \$bodyCloseScripts.\"\\n</body>\", \$content);
        }

        // Get scripts to insert before a custom tag
        \$params = \$event->getParams();
        if (count(\$params) > 0) {
            if (isset(\$params[\x27custom_tag\x27]) && \$customTag = \$params[\x27custom_tag\x27]) {
                ob_start();
                \$this->assetsHelper->outputScripts(\x27customTag\x27);
                \$bodyCustomTag = ob_get_clean();

                if (\$bodyCustomTag) {
                    \$content = str_ireplace(\$customTag, \$bodyCustomTag.\"\\n\".\$customTag, \$content);
                }
            }
        }

        \$event->setContent(\$content);
    }

    public function managePageDraft(PageEditSubmitEvent \$event): void
    {
        \$livePage   = \$event->getPreviousPage();
        \$editedPage = \$event->getCurrentPage();

        if (
            (\$event->isSaveAndClose() || \$event->isApply())
            && \$editedPage->hasDraft()
        ) {
            \$pageDraft = \$editedPage->getDraft();
            \$pageDraft->setHtml(\$editedPage->getCustomHtml());
            \$pageDraft->setTemplate(\$editedPage->getTemplate());
            \$editedPage->setCustomHtml(\$livePage->getCustomHtml());
            \$editedPage->setTemplate(\$livePage->getTemplate());
            \$this->pageDraftModel->saveDraft(\$pageDraft);
            \$this->pageModel->saveEntity(\$editedPage);
        }

        if (\$event->isSaveAsDraft()) {
            \$pageDraft = \$this
                ->pageDraftModel
                ->createDraft(\$editedPage, \$editedPage->getCustomHtml(), \$editedPage->getTemplate());

            \$editedPage->setCustomHtml(\$livePage->getCustomHtml());
            \$editedPage->setTemplate(\$livePage->getTemplate());
            \$editedPage->setDraft(\$pageDraft);
            \$this->pageModel->saveEntity(\$editedPage);
        }

        if (\$event->isDiscardDraft()) {
            \$this->revertPageModifications(\$livePage, \$editedPage);
            \$this->pageDraftModel->deleteDraft(\$editedPage);
            \$editedPage->setDraft(null);
            \$this->pageModel->saveEntity(\$editedPage);
        }

        if (\$event->isApplyDraft()) {
            \$this->pageDraftModel->deleteDraft(\$editedPage);
            \$editedPage->setDraft(null);
        }
    }

    public function deletePageDraft(PageEvent \$event): void
    {
        try {
            \$this->pageDraftModel->deleteDraft(\$event->getPage());
        } catch (NotFoundHttpException) {
            // No associated draft found for deletion. We have nothing to do here. Return.
            return;
        }
    }

    private function revertPageModifications(Page \$livePage, Page \$editedPage): void
    {
        \$livePageReflection   = new \\ReflectionObject(\$livePage);
        \$editedPageReflection = new \\ReflectionObject(\$editedPage);
        foreach (\$livePageReflection->getProperties() as \$property) {
            if (\x27id\x27 == \$property->getName()) {
                continue;
            }

            \$name                = \$property->getName();
            \$value               = \$property->getValue(\$livePage);
            \$editedPageProperty  = \$editedPageReflection->getProperty(\$name);
            \$editedPageProperty->setValue(\$editedPage, \$value);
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
        return "@bundles/PageBundle/EventListener/PageSubscriber.php";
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
        return new Source("", "@bundles/PageBundle/EventListener/PageSubscriber.php", "/var/www/html/mautic/app/bundles/PageBundle/EventListener/PageSubscriber.php");
    }
}
