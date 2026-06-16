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

/* @bundles/PageBundle/EventListener/BuilderSubscriber.php */
class __TwigTemplate_f04026bfc426030d4b8298e92791c745 extends Template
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

use Doctrine\\DBAL\\Connection;
use Mautic\\CoreBundle\\Helper\\BuilderTokenHelperFactory;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\EmailBundle\\EmailEvents;
use Mautic\\EmailBundle\\Event\\EmailBuilderEvent;
use Mautic\\EmailBundle\\Event\\EmailSendEvent;
use Mautic\\PageBundle\\Entity\\Page;
use Mautic\\PageBundle\\Event as Events;
use Mautic\\PageBundle\\Helper\\TokenHelper;
use Mautic\\PageBundle\\Model\\PageModel;
use Mautic\\PageBundle\\PageEvents;
use Mautic\\PluginBundle\\Helper\\IntegrationHelper;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;
use Twig\\Environment;

final class BuilderSubscriber implements EventSubscriberInterface
{
    private const pageTokenRegex         = \x27{pagelink=(.*?)}\x27;

    private const dwcTokenRegex          = \x27{dwc=(.*?)}\x27;

    private const langBarRegex           = \x27{langbar}\x27;

    private const shareButtonsRegex      = \x27{sharebuttons}\x27;

    private const titleRegex             = \x27{pagetitle}\x27;

    private const descriptionRegex       = \x27{pagemetadescription}\x27;

    public const brandName                = \x27{brand=name}\x27;

    public const segmentListRegex         = \x27{segmentlist}\x27;

    public const categoryListRegex        = \x27{categorylist}\x27;

    public const channelfrequency         = \x27{channelfrequency}\x27;

    public const preferredchannel         = \x27{preferredchannel}\x27;

    public const saveprefsRegex           = \x27{saveprefsbutton}\x27;

    public const successmessage           = \x27{successmessage}\x27;

    public const identifierToken          = \x27{leadidentifier}\x27;

    public const saveButtonContainerClass = \x27prefs-saveprefs\x27;

    public const firstSlotAttribute       = \x27 data-prefs-center-first=\"1\"\x27;

    /**
     * @var array<string,string>
     */
    private array \$renderedContentCache = [];

    public function __construct(private TokenHelper \$tokenHelper, private IntegrationHelper \$integrationHelper, private PageModel \$pageModel, private BuilderTokenHelperFactory \$builderTokenHelperFactory, private TranslatorInterface \$translator, private Connection \$connection, private Environment \$twig, private CoreParametersHelper \$coreParametersHelper)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            PageEvents::PAGE_ON_DISPLAY   => [\x27onPageDisplay\x27, 0],
            PageEvents::PAGE_ON_BUILD     => [\x27onPageBuild\x27, 0],
            EmailEvents::EMAIL_ON_BUILD   => [\x27onEmailBuild\x27, 0],
            EmailEvents::EMAIL_ON_SEND    => [\x27onEmailGenerate\x27, 0],
            EmailEvents::EMAIL_ON_DISPLAY => [\x27onEmailGenerate\x27, 0],
        ];
    }

    public function onEmailBuild(EmailBuilderEvent \$event): void
    {
        if (\$event->tokensRequested([static::pageTokenRegex])) {
            \$tokenHelper = \$this->builderTokenHelperFactory->getBuilderTokenHelper(\x27page\x27);
            \$event->addTokensFromHelper(\$tokenHelper, static::pageTokenRegex, \x27title\x27, \x27id\x27, true);
        }
    }

    public function onEmailGenerate(EmailSendEvent \$event): void
    {
        \$content      = \$event->getContent();
        \$plainText    = \$event->getPlainText();
        \$clickthrough = \$event->shouldAppendClickthrough() ? \$event->generateClickthrough() : [];
        \$tokens       = \$this->tokenHelper->findPageTokens(\$content.\$plainText, \$clickthrough);

        \$event->addTokens(\$tokens);
    }

    /**
     * Add forms to available page tokens.
     */
    public function onPageBuild(Events\\PageBuilderEvent \$event): void
    {
        \$tokenHelper = \$this->builderTokenHelperFactory->getBuilderTokenHelper(\x27page\x27);

        if (\$event->abTestWinnerCriteriaRequested()) {
            // add AB Test Winner Criteria
            \$bounceRate = [
                \x27group\x27    => \x27mautic.page.abtest.criteria\x27,
                \x27label\x27    => \x27mautic.page.abtest.criteria.bounce\x27,
                \x27event\x27    => PageEvents::ON_DETERMINE_BOUNCE_RATE_WINNER,
            ];
            \$event->addAbTestWinnerCriteria(\x27page.bouncerate\x27, \$bounceRate);

            \$dwellTime = [
                \x27group\x27    => \x27mautic.page.abtest.criteria\x27,
                \x27label\x27    => \x27mautic.page.abtest.criteria.dwelltime\x27,
                \x27event\x27    => PageEvents::ON_DETERMINE_DWELL_TIME_WINNER,
            ];
            \$event->addAbTestWinnerCriteria(\x27page.dwelltime\x27, \$dwellTime);
        }

        if (\$event->tokensRequested([static::pageTokenRegex, static::dwcTokenRegex])) {
            \$event->addTokensFromHelper(\$tokenHelper, static::pageTokenRegex, \x27title\x27, \x27id\x27, true);

            // add only filter based dwc tokens
            \$dwcTokenHelper = \$this->builderTokenHelperFactory->getBuilderTokenHelper(\x27dynamicContent\x27, \x27dynamiccontent:dynamiccontents\x27);
            \$expr           = \$this->connection->createExpressionBuilder()->and(\x27e.is_campaign_based <> 1 and e.slot_name is not null\x27);
            \$tokens         = \$dwcTokenHelper->getTokens(
                static::dwcTokenRegex,
                \x27\x27,
                \x27name\x27,
                \x27slot_name\x27,
                \$expr
            );
            \$event->addTokens(is_array(\$tokens) ? \$tokens : []);

            \$event->addTokens(
                \$event->filterTokens(
                    [
                        static::langBarRegex      => \$this->translator->trans(\x27mautic.page.token.lang\x27),
                        static::shareButtonsRegex => \$this->translator->trans(\x27mautic.page.token.share\x27),
                        static::titleRegex        => \$this->translator->trans(\x27mautic.core.title\x27),
                        static::brandName         => \$this->translator->trans(\x27mautic.core.token.brand_name\x27),
                        static::descriptionRegex  => \$this->translator->trans(\x27mautic.page.form.metadescription\x27),
                        static::segmentListRegex  => \$this->translator->trans(\x27mautic.page.form.segmentlist\x27),
                        static::categoryListRegex => \$this->translator->trans(\x27mautic.page.form.categorylist\x27),
                        static::preferredchannel  => \$this->translator->trans(\x27mautic.page.form.preferredchannel\x27),
                        static::channelfrequency  => \$this->translator->trans(\x27mautic.page.form.channelfrequency\x27),
                        static::saveprefsRegex    => \$this->translator->trans(\x27mautic.page.form.saveprefs\x27),
                        static::successmessage    => \$this->translator->trans(\x27mautic.page.form.successmessage\x27),
                        static::identifierToken   => \$this->translator->trans(\x27mautic.page.form.leadidentifier\x27),
                    ]
                )
            );
        }
    }

    public function onPageDisplay(Events\\PageDisplayEvent \$event): void
    {
        if (empty(\$content = \$event->getContent())) {
            return;
        }

        \$page    = \$event->getPage();
        \$params  = \$event->getParams();
        \$content = \$this->replaceCommonTokens(\$content, \$page);

        if (\$page->getIsPreferenceCenter()) {
            \$content = \$this->handlePreferenceCenterReplacements(\$content, \$params);
        }

        if (\$tokens = \$this->tokenHelper->findPageTokens(\$content, [\x27source\x27 => [\x27page\x27, \$page->getId()]])) {
            \$content = str_ireplace(array_keys(\$tokens), \$tokens, \$content);
        }

        \$headCloseScripts = \$page->getHeadScript();
        if (\$headCloseScripts) {
            \$content = str_ireplace(\x27</head>\x27, \$headCloseScripts.\"\\n</head>\", \$content);
        }

        \$bodyCloseScripts = \$page->getFooterScript();
        if (\$bodyCloseScripts) {
            \$content = str_ireplace(\x27</body>\x27, \$bodyCloseScripts.\"\\n</body>\", \$content);
        }

        \$event->setContent(\$content);
    }

    private function replaceCommonTokens(string \$content, Page \$page): string
    {
        return str_ireplace([
            static::langBarRegex,
            static::shareButtonsRegex,
            static::titleRegex,
            static::brandName,
            static::descriptionRegex,
        ], [
            str_contains(\$content, static::langBarRegex) ? \$this->renderLanguageBar(\$page) : \x27\x27,
            str_contains(\$content, static::shareButtonsRegex) ? \$this->renderSocialShareButtons() : \x27\x27,
            str_contains(\$content, static::titleRegex) ? \$page->getTitle() : \x27\x27,
            str_contains(\$content, static::brandName) ? \$this->coreParametersHelper->get(\x27brand_name\x27) : \x27\x27,
            str_contains(\$content, static::descriptionRegex) ? \$page->getMetaDescription() : \x27\x27,
        ], \$content);
    }

    /**
     * @param array<string,mixed> \$params
     */
    private function handlePreferenceCenterReplacements(string \$content, array \$params): string
    {
        \$xpath = \$this->createDOMXPathForContent(\$content);

        \$content = \$this->replacePreferenceCenterTokens(\$xpath->document->saveHTML(), \$params);

        return \$this->wrapPreferenceCenterInFormTag(\$content, \$params);
    }

    /**
     * @param array<string,mixed> \$params
     */
    private function replacePreferenceCenterTokens(string \$content, array \$params): string
    {
        return str_ireplace([
            static::segmentListRegex,
            static::categoryListRegex,
            static::preferredchannel,
            static::channelfrequency,
            static::saveprefsRegex,
            static::successmessage,
        ], [
            str_contains(\$content, static::segmentListRegex) ? \$this->renderSegmentList(\$params) : \x27\x27,
            str_contains(\$content, static::categoryListRegex) ? \$this->renderCategoryList(\$params) : \x27\x27,
            str_contains(\$content, static::preferredchannel) ? \$this->renderPreferredChannel(\$params) : \x27\x27,
            str_contains(\$content, static::channelfrequency) ? \$this->renderChannelFrequency(\$params) : \x27\x27,
            str_contains(\$content, static::saveprefsRegex) ? \$this->renderSavePrefs(\$params) : \x27\x27,
            str_contains(\$content, static::successmessage) ? \$this->renderSuccessMessage(\$params) : \x27\x27,
        ], \$content);
    }

    /**
     * @param mixed[] \$templateParams
     */
    private function renderTemplate(string \$templateName, array \$templateParams, string \$wrapperTemplate = \x27\x27, string ...\$wrapperTemplateValues): string
    {
        if (!empty(\$this->renderedContentCache[\$templateName])) {
            return \$this->renderedContentCache[\$templateName];
        }

        \$content = trim(\$this->twig->render(\$templateName, \$templateParams));

        if (\$wrapperTemplate) {
            // If the content is not empty, ensure that the \$wrapperTemplate contains a place to put it.
            if (!empty(\$content) && !str_contains(\$wrapperTemplate, \x27{templateContent}\x27)) {
                throw new \\InvalidArgumentException(\x27Your \$wrapperTemplate must contain the string {templateContent} where you want to insert the rendered template content.\x27);
            }

            \$content = str_replace(\x27{templateContent}\x27, \$content, sprintf(\$wrapperTemplate, ...\$wrapperTemplateValues));
        }

        return \$this->renderedContentCache[\$templateName] = \$content;
    }

    private function renderSocialShareButtons(): string
    {
        return \$this->renderTemplate(
            \x27@MauticPage/SubscribedEvents/PageToken/sharebtn_css.html.twig\x27,
            [],
            \x27<div class=\"share-buttons\">%s</div>\x27,
            implode(\x27\x27, \$this->integrationHelper->getShareButtons())
        );
    }

    private function renderSegmentList(array \$params): string
    {
        return \$this->renderTemplate(
            \x27@MauticCore/Slots/segmentlist.html.twig\x27,
            \$params,
            \x27<div class=\"pref-segmentlist\"%s>{templateContent}</div>\x27,
            static::firstSlotAttribute
        );
    }

    private function renderCategoryList(array \$params): string
    {
        return \$this->renderTemplate(
            \x27@MauticCore/Slots/categorylist.html.twig\x27,
            \$params,
            \x27<div class=\"pref-categorylist\"%s>{templateContent}</div>\x27,
            static::firstSlotAttribute
        );
    }

    private function renderPreferredChannel(array \$params): string
    {
        return \$this->renderTemplate(
            \x27@MauticCore/Slots/preferredchannel.html.twig\x27,
            \$params,
            \x27<div class=\"pref-preferredchannel\">{templateContent}</div>\x27
        );
    }

    private function renderChannelFrequency(array \$params): string
    {
        return \$this->renderTemplate(
            \x27@MauticCore/Slots/channelfrequency.html.twig\x27,
            \$params,
            \x27<div class=\"pref-channelfrequency\">{templateContent}</div>\x27
        );
    }

    private function renderSavePrefs(array \$params): string
    {
        return \$this->renderTemplate(
            \x27@MauticCore/Slots/saveprefsbutton.html.twig\x27,
            \$params,
            \x27<div class=\"%s\"%s>{templateContent}</div>\x27,
            static::saveButtonContainerClass,
            static::firstSlotAttribute
        );
    }

    /**
     * @param array<string,mixed> \$params
     */
    private function renderSuccessMessage(array \$params): string
    {
        return \$this->renderTemplate(
            \x27@MauticCore/Slots/successmessage.html.twig\x27,
            \$params
        );
    }

    private function renderLanguageBar(Page \$page): string
    {
        return \$this->renderTemplate(
            \x27@MauticPage/SubscribedEvents/PageToken/langbar.html.twig\x27,
            [\x27pages\x27 => \$this->getRelatedPagesForLanguageBar(\$page)]
        );
    }

    /**
     * @return array<int,mixed[]>
     */
    private function getRelatedPagesForLanguageBar(Page \$page): array
    {
        \$related  = [];
        \$parent   = \$page->getTranslationParent();
        \$children = \$page->getTranslationChildren();

        if (empty(\$parent) && empty(\$children)) {
            return \$related;
        }

        // If this page has a parent, then fetch the children from the parent
        if (!empty(\$parent)) {
            \$children = \$parent->getTranslationChildren();
        } else {
            // Otherwise this is the parent page.
            \$parent = \$page;
        }

        if (empty(\$children)) {
            return \$related;
        }

        if (\$parent instanceof Page) {
            \$related[\$parent->getId()] = \$this->buildRelatedArrayForPage(\$parent);
        }

        foreach (\$children as \$child) {
            \$related[\$child->getId()] = \$this->buildRelatedArrayForPage(\$child);
        }

        uasort(\$related, fn (\$a, \$b): int => strnatcasecmp(\$a[\x27lang\x27], \$b[\x27lang\x27]));

        return \$related;
    }

    /**
     * @return array<string,string>
     */
    private function buildRelatedArrayForPage(Page \$page): array
    {
        \$language   = \$page->getLanguage();
        \$translated = \$this->translator->trans(\x27mautic.page.lang.\x27.\$language);

        if (\$translated == \x27mautic.page.lang.\x27.\$language) {
            \$translated = \$language;
        }

        return [
            \x27lang\x27 => \$translated,
            // Add ntrd to not auto redirect to another language
            \x27url\x27  => \$this->pageModel->generateUrl(\$page, false).\x27?ntrd=1\x27,
        ];
    }

    private function createDOMXPathForContent(string \$content): \\DOMXPath
    {
        \$domDocument = new \\DOMDocument(\x271.0\x27, \x27utf-8\x27);
        \$domDocument->loadHTML(mb_encode_numericentity(\$content, [0x80, 0x10FFFF, 0, 0xFFFFF], \x27UTF-8\x27), LIBXML_NOERROR);

        return new \\DOMXPath(\$domDocument);
    }

    /**
     * @param mixed[] \$params
     */
    private function wrapPreferenceCenterInFormTag(string \$content, array \$params): string
    {
        if (!isset(\$params[\x27startform\x27]) || !str_contains(\$content, \x27data-prefs-center\x27)) {
            return \$content;
        }

        \$xpath = \$this->createDOMXPathForContent(\$content);
        \$node  = \$this->getFirstNodeThatContainsAPreferenceCenterToken(\$xpath);

        if (null === \$node) {
            return \$content;
        }

        \$parentNode = \$this->getFirstParentNodeThatContainsAllFormInputs(\$node);

        \$parentNode->insertBefore(new \\DOMElement(\x27startform\x27), \$parentNode->firstChild);
        \$parentNode->appendChild(new \\DOMElement(\x27endform\x27));

        return str_replace([\x27<startform></startform>\x27, \x27<endform></endform>\x27], [\$params[\x27startform\x27], \x27</form>\x27], \$xpath->document->saveHTML());
    }

    private function getFirstNodeThatContainsAPreferenceCenterToken(\\DOMXPath \$xpath): ?\\DOMNode
    {
        \$nodeList = \$xpath->query(\x27//*[@data-prefs-center-first=\"1\"]\x27);

        if (false !== \$nodeList) {
            return \$nodeList->item(0);
        }

        return null;
    }

    private function getFirstParentNodeThatContainsAllFormInputs(\\DOMNode \$node): \\DOMNode
    {
        \$content = implode(\x27\x27, array_map([\$node->ownerDocument, \x27saveHTML\x27], iterator_to_array(\$node->childNodes)));

        // Check if the save button exists in the content. If not, try again with the parentNode.
        if (!str_contains(\$content, static::saveButtonContainerClass)) {
            if (null === \$node->parentNode) {
                throw new \\RuntimeException(\"Can\x27t get parent node of #document. Did you forget to insert a save button in your preference center form?\");
            }

            return \$this->getFirstParentNodeThatContainsAllFormInputs(\$node->parentNode);
        }

        return \$node;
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
        return "@bundles/PageBundle/EventListener/BuilderSubscriber.php";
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
        return new Source("", "@bundles/PageBundle/EventListener/BuilderSubscriber.php", "/var/www/html/mautic/app/bundles/PageBundle/EventListener/BuilderSubscriber.php");
    }
}
