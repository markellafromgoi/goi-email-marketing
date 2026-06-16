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

/* @bundles/FormBundle/EventListener/PageSubscriber.php */
class __TwigTemplate_0fec127e5023c3dc523870c49b569d9b extends Template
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

use Mautic\\CoreBundle\\Helper\\BuilderTokenHelperFactory;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\FormBundle\\FormEvents;
use Mautic\\FormBundle\\Model\\FormModel;
use Mautic\\PageBundle\\Event\\PageBuilderEvent;
use Mautic\\PageBundle\\Event\\PageDisplayEvent;
use Mautic\\PageBundle\\PageEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class PageSubscriber implements EventSubscriberInterface
{
    private string \$formRegex = \x27{form=(.*?)}\x27;

    public function __construct(
        private FormModel \$formModel,
        private BuilderTokenHelperFactory \$builderTokenHelperFactory,
        private TranslatorInterface \$translator,
        private CorePermissions \$security,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            PageEvents::PAGE_ON_DISPLAY => [\x27onPageDisplay\x27, 0],
            PageEvents::PAGE_ON_BUILD   => [\x27onPageBuild\x27, 0],
        ];
    }

    /**
     * Add forms to available page tokens.
     */
    public function onPageBuild(PageBuilderEvent \$event): void
    {
        if (\$event->abTestWinnerCriteriaRequested()) {
            // add AB Test Winner Criteria
            \$formSubmissions = [
                \x27group\x27    => \x27mautic.form.abtest.criteria\x27,
                \x27label\x27    => \x27mautic.form.abtest.criteria.submissions\x27,
                \x27event\x27    => FormEvents::ON_DETERMINE_SUBMISSION_RATE_WINNER,
            ];
            \$event->addAbTestWinnerCriteria(\x27form.submissions\x27, \$formSubmissions);
        }

        if (\$event->tokensRequested(\$this->formRegex)) {
            \$tokenHelper = \$this->builderTokenHelperFactory->getBuilderTokenHelper(\x27form\x27);
            \$event->addTokensFromHelper(\$tokenHelper, \$this->formRegex, \x27name\x27);
        }
    }

    public function onPageDisplay(PageDisplayEvent \$event): void
    {
        \$content = \$event->getContent();
        \$page    = \$event->getPage();
        \$regex   = \x27/\x27.\$this->formRegex.\x27/i\x27;

        preg_match_all(\$regex, \$content, \$matches);

        if (count(\$matches[0])) {
            foreach (\$matches[1] as \$id) {
                \$form = \$this->formModel->getEntity(\$id);
                if (null !== \$form
                    && (
                        \$form->isPublished(false)
                        || \$this->security->hasEntityAccess(
                            \x27form:forms:viewown\x27, \x27form:forms:viewother\x27, \$form->getCreatedBy()
                        )
                    )
                ) {
                    \$formHtml = (\$form->isPublished()) ? \$this->formModel->getContent(\$form) :
                        \x27<div class=\"mauticform-error\">\x27.
                        \$this->translator->trans(\x27mautic.form.form.pagetoken.notpublished\x27).
                        \x27</div>\x27;

                    // add the hidden page input
                    \$pageInput = \"\\n<input type=\\\"hidden\\\" name=\\\"mauticform[mauticpage]\\\" value=\\\"{\$page->getId()}\\\" />\\n\";
                    \$formHtml  = preg_replace(\x27#</form>#\x27, \$pageInput.\x27</form>\x27, \$formHtml);

                    // pouplate get parameters
                    \$this->formModel->populateValuesWithGetParameters(\$form, \$formHtml);
                    \$content = str_replace(\x27{form=\x27.\$id.\x27}\x27, \$formHtml, \$content);
                } else {
                    \$content = str_replace(\x27{form=\x27.\$id.\x27}\x27, \x27\x27, \$content);
                }
            }
        }
        \$event->setContent(\$content);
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
        return "@bundles/FormBundle/EventListener/PageSubscriber.php";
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
        return new Source("", "@bundles/FormBundle/EventListener/PageSubscriber.php", "/var/www/html/mautic/app/bundles/FormBundle/EventListener/PageSubscriber.php");
    }
}
