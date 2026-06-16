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

/* @bundles/DynamicContentBundle/EventListener/DynamicContentSubscriber.php */
class __TwigTemplate_db8d1c07a74e7324424a46942c7c067d extends Template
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

namespace Mautic\\DynamicContentBundle\\EventListener;

use Mautic\\AssetBundle\\Helper\\TokenHelper as AssetTokenHelper;
use Mautic\\CoreBundle\\Event as MauticEvents;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Mautic\\DynamicContentBundle\\DynamicContentEvents;
use Mautic\\DynamicContentBundle\\Entity\\DynamicContent;
use Mautic\\DynamicContentBundle\\Event as Events;
use Mautic\\DynamicContentBundle\\Helper\\DynamicContentHelper;
use Mautic\\DynamicContentBundle\\Model\\DynamicContentModel;
use Mautic\\EmailBundle\\EventListener\\MatchFilterForLeadTrait;
use Mautic\\FormBundle\\Helper\\TokenHelper as FormTokenHelper;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Exception\\PrimaryCompanyNotFoundException;
use Mautic\\LeadBundle\\Helper\\TokenHelper;
use Mautic\\LeadBundle\\Model\\CompanyModel;
use Mautic\\LeadBundle\\Tracker\\ContactTracker;
use Mautic\\PageBundle\\Entity\\Trackable;
use Mautic\\PageBundle\\Event\\PageDisplayEvent;
use Mautic\\PageBundle\\Helper\\TokenHelper as PageTokenHelper;
use Mautic\\PageBundle\\Model\\TrackableModel;
use Mautic\\PageBundle\\PageEvents;
use MauticPlugin\\MauticFocusBundle\\Helper\\TokenHelper as FocusTokenHelper;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;

class DynamicContentSubscriber implements EventSubscriberInterface
{
    use MatchFilterForLeadTrait;

    public function __construct(
        private TrackableModel \$trackableModel,
        private PageTokenHelper \$pageTokenHelper,
        private AssetTokenHelper \$assetTokenHelper,
        private FormTokenHelper \$formTokenHelper,
        private FocusTokenHelper \$focusTokenHelper,
        private AuditLogModel \$auditLogModel,
        private DynamicContentHelper \$dynamicContentHelper,
        private DynamicContentModel \$dynamicContentModel,
        private CorePermissions \$security,
        private ContactTracker \$contactTracker,
        private CompanyModel \$companyModel,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            DynamicContentEvents::POST_SAVE         => [\x27onPostSave\x27, 0],
            DynamicContentEvents::POST_DELETE       => [\x27onDelete\x27, 0],
            DynamicContentEvents::TOKEN_REPLACEMENT => [\x27onTokenReplacement\x27, 0],
            PageEvents::PAGE_ON_DISPLAY             => [\x27decodeTokens\x27, 254],
        ];
    }

    /**
     * Add an entry to the audit log.
     */
    public function onPostSave(Events\\DynamicContentEvent \$event): void
    {
        \$entity = \$event->getDynamicContent();
        if (\$details = \$event->getChanges()) {
            \$log = [
                \x27bundle\x27   => \x27dynamicContent\x27,
                \x27object\x27   => \x27dynamicContent\x27,
                \x27objectId\x27 => \$entity->getId(),
                \x27action\x27   => (\$event->isNew()) ? \x27create\x27 : \x27update\x27,
                \x27details\x27  => \$details,
            ];
            \$this->auditLogModel->writeToLog(\$log);
        }
    }

    /**
     * Add a delete entry to the audit log.
     */
    public function onDelete(Events\\DynamicContentEvent \$event): void
    {
        \$entity = \$event->getDynamicContent();
        \$log    = [
            \x27bundle\x27   => \x27dynamicContent\x27,
            \x27object\x27   => \x27dynamicContent\x27,
            \x27objectId\x27 => \$entity->deletedId,
            \x27action\x27   => \x27delete\x27,
            \x27details\x27  => [\x27name\x27 => \$entity->getName()],
        ];
        \$this->auditLogModel->writeToLog(\$log);
    }

    public function onTokenReplacement(MauticEvents\\TokenReplacementEvent \$event): void
    {
        /** @var Lead \$lead */
        \$lead         = \$event->getLead();
        \$content      = \$event->getContent();
        \$clickthrough = \$event->getClickthrough();

        if (\$lead instanceof Lead && \$content) {
            \$leadArray = \$lead->getProfileFields();
            try {
                \$primaryCompany         = \$this->companyModel->getCompanyLeadRepository()->getPrimaryCompanyByLeadId(\$lead->getId());
                \$leadArray[\x27companies\x27] = [\$primaryCompany];
            } catch (PrimaryCompanyNotFoundException) {
            }
            \$tokens = array_merge(
                TokenHelper::findLeadTokens(\$content, \$leadArray),
                \$this->pageTokenHelper->findPageTokens(\$content, \$clickthrough),
                \$this->assetTokenHelper->findAssetTokens(\$content, \$clickthrough),
                \$this->formTokenHelper->findFormTokens(\$content),
                \$this->focusTokenHelper->findFocusTokens(\$content)
            );

            [\$content, \$trackables] = \$this->trackableModel->parseContentForTrackables(
                \$content,
                \$tokens,
                \x27dynamicContent\x27,
                \$clickthrough[\x27dynamic_content_id\x27]
            );

            \$dwc     =  \$this->dynamicContentModel->getEntity(\$clickthrough[\x27dynamic_content_id\x27]);
            \$utmTags = [];
            if (\$dwc && \$dwc instanceof DynamicContent) {
                \$utmTags = \$dwc->getUtmTags();
            }

            /**
             * @var string    \$token
             * @var Trackable \$trackable
             */
            foreach (\$trackables as \$token => \$trackable) {
                \$tokens[\$token] = \$this->trackableModel->generateTrackableUrl(\$trackable, \$clickthrough, false, \$utmTags);
            }

            \$content = str_replace(array_keys(\$tokens), array_values(\$tokens), \$content);

            \$event->setContent(\$content);
        }
    }

    public function decodeTokens(PageDisplayEvent \$event): void
    {
        if (!\$lead = \$event->getLead()) {
            \$lead = \$this->security->isAnonymous() ? \$this->contactTracker->getContact() : null;
        }

        if (!\$lead) {
            return;
        }

        \$content = \$event->getContent();
        if (empty(\$content)) {
            return;
        }

        \$tokens = \$this->dynamicContentHelper->findDwcTokens(\$content, \$lead);

        // replace slots
        \$dom = new \\DOMDocument(\x271.0\x27, \x27utf-8\x27);
        \$dom->loadHTML(mb_encode_numericentity(\$content, [0x80, 0x10FFFF, 0, 0xFFFFF], \x27UTF-8\x27), LIBXML_NOERROR);
        \$xpath = new \\DOMXPath(\$dom);

        \$contentSlots = \$xpath->query(\x27//*[@data-slot=\"dwc\"]\x27);

        for (\$i = 0; \$i < \$contentSlots->length; ++\$i) {
            \$slot = \$contentSlots->item(\$i);
            if (!\$slot instanceof \\DOMElement) {
                continue;
            }
            if (!\$slotName = \$slot->getAttribute(\x27data-param-slot-name\x27)) {
                continue;
            }

            if (!\$slotContent = \$this->dynamicContentHelper->getDynamicContentForLead(\$slotName, \$lead)) {
                continue;
            }

            \$newnode = \$dom->createDocumentFragment();
            \$newnode->appendXML(\x27<![CDATA[\x27.mb_encode_numericentity(\$slotContent, [0x80, 0x10FFFF, 0, 0xFFFFF], \x27UTF-8\x27).\x27]]>\x27);
            if (\$slot->parentNode instanceof \\DOMNode) {
                \$slot->parentNode->replaceChild(\$newnode, \$slot);
            }
        }

        \$content = \$dom->saveHTML();

        // These tokens need to be replaced after the content, because otherwise the replaced tokens will have encoded
        // HTML entities, which do not conform the tests.
        \$result = [];
        foreach (\$tokens as \$token => \$dwc) {
            \$result[\$token] = \$dwc[\x27content\x27];
        }
        \$content = str_replace(array_keys(\$result), array_values(\$result), \$content);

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
        return "@bundles/DynamicContentBundle/EventListener/DynamicContentSubscriber.php";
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
        return new Source("", "@bundles/DynamicContentBundle/EventListener/DynamicContentSubscriber.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/EventListener/DynamicContentSubscriber.php");
    }
}
