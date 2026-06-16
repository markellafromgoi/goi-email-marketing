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

/* @bundles/DynamicContentBundle/Helper/DynamicContentHelper.php */
class __TwigTemplate_5497e753ab27075c41d931e1d68abe3b extends Template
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

namespace Mautic\\DynamicContentBundle\\Helper;

use Mautic\\CampaignBundle\\Executioner\\RealTimeExecutioner;
use Mautic\\CoreBundle\\Event\\TokenReplacementEvent;
use Mautic\\DynamicContentBundle\\DynamicContentEvents;
use Mautic\\DynamicContentBundle\\Entity\\DynamicContent;
use Mautic\\DynamicContentBundle\\Event\\ContactFiltersEvaluateEvent;
use Mautic\\DynamicContentBundle\\Model\\DynamicContentModel;
use Mautic\\EmailBundle\\EventListener\\MatchFilterForLeadTrait;
use Mautic\\LeadBundle\\Entity\\Lead;
use Mautic\\LeadBundle\\Entity\\Tag;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Symfony\\Component\\EventDispatcher\\EventDispatcherInterface;

class DynamicContentHelper
{
    use MatchFilterForLeadTrait;

    /**
     * @var string
     */
    public const DYNAMIC_CONTENT_REGEX = \x27/{(dynamiccontent)=(\\w+)(?:\\/}|}(?:([^{]*(?:{(?!\\/\\1})[^{]*)*){\\/\\1})?)/is\x27;

    /**
     * @var string
     */
    public const DYNAMIC_WEB_CONTENT_REGEX = \x27/{dwc=(.*?)}/\x27;

    public function __construct(
        protected DynamicContentModel \$dynamicContentModel,
        protected RealTimeExecutioner \$realTimeExecutioner,
        protected EventDispatcherInterface \$dispatcher,
        protected LeadModel \$leadModel,
    ) {
    }

    /**
     * @param string     \$slot
     * @param Lead|array \$lead
     *
     * @return string
     */
    public function getDynamicContentForLead(\$slot, \$lead)
    {
        // Attempt campaign slots first
        \$dwcActionResponse = \$this->realTimeExecutioner->execute(\x27dwc.decision\x27, \$slot, \x27dynamicContent\x27)->getActionResponses(\x27dwc.push_content\x27);
        if (!empty(\$dwcActionResponse)) {
            return array_shift(\$dwcActionResponse);
        }

        // Attempt stored content second
        \$data = \$this->dynamicContentModel->getSlotContentForLead(\$slot, \$lead);
        if (!empty(\$data)) {
            \$content = \$data[\x27content\x27];
            \$dwc     = \$this->dynamicContentModel->getEntity(\$data[\x27id\x27]);
            if (\$dwc instanceof DynamicContent) {
                \$content = \$this->getRealDynamicContent(\$slot, \$lead, \$dwc);
            }

            return \$content;
        }

        // Finally attempt standalone DWC
        return \$this->getDynamicContentSlotForLead(\$slot, \$lead);
    }

    /**
     * @param string     \$slotName
     * @param Lead|array \$lead
     *
     * @return string
     */
    public function getDynamicContentSlotForLead(\$slotName, \$lead)
    {
        \$leadArray = [];
        if (\$lead instanceof Lead) {
            \$leadArray = \$this->convertLeadToArray(\$lead);
        }

        \$dwcs = \$this->getDwcsBySlotName(\$slotName, true);
        /** @var DynamicContent \$dwc */
        foreach (\$dwcs as \$dwc) {
            if (\$dwc->getIsCampaignBased()) {
                continue;
            }
            if (\$lead && \$this->filtersMatchContact(\$dwc->getFilters(), \$leadArray)) {
                return \$lead ? \$this->getRealDynamicContent(\$dwc->getSlotName(), \$lead, \$dwc) : \x27\x27;
            }
        }

        return \x27\x27;
    }

    /**
     * @param string     \$content
     * @param Lead|array \$lead
     *
     * @return string Content with the {content} tokens replaced with dynamic content
     */
    public function replaceTokensInContent(\$content, \$lead)
    {
        // Find all dynamic content tags
        preg_match_all(self::DYNAMIC_CONTENT_REGEX, \$content, \$matches, PREG_SET_ORDER);

        foreach (\$matches as \$match) {
            \$slot           = \$match[2];
            \$defaultContent = \$match[3];

            \$dwcContent = \$this->getDynamicContentForLead(\$slot, \$lead);

            if (!\$dwcContent) {
                \$dwcContent = \$defaultContent;
            }

            \$content = str_replace(\$matches[0], \$dwcContent, \$content);
        }

        return \$content;
    }

    /**
     * @param string    \$content
     * @param Lead|null \$lead
     */
    public function findDwcTokens(\$content, \$lead): array
    {
        preg_match_all(self::DYNAMIC_WEB_CONTENT_REGEX, \$content, \$matches);

        \$tokens = [];
        if (!empty(\$matches[1])) {
            foreach (\$matches[1] as \$key => \$slotName) {
                \$token = \$matches[0][\$key];
                if (!empty(\$tokens[\$token])) {
                    continue;
                }

                \$dwcs = \$this->getDwcsBySlotName(\$slotName);

                /** @var DynamicContent \$dwc */
                foreach (\$dwcs as \$dwc) {
                    if (\$dwc->getIsCampaignBased()) {
                        continue;
                    }
                    \$content                   = \$lead ? \$this->getDynamicContentSlotForLead(\$dwc->getSlotName(), \$lead) : \x27\x27;
                    \$tokens[\$token][\x27content\x27] = \$content;
                    \$tokens[\$token][\x27filters\x27] = \$dwc->getFilters();
                }
            }

            unset(\$matches);
        }

        return \$tokens;
    }

    /**
     * @param string       \$slot
     * @param Lead|mixed[] \$lead
     *
     * @return string
     */
    public function getRealDynamicContent(\$slot, \$lead, DynamicContent \$dwc)
    {
        \$content = \$dwc->getContent();
        // Determine a translation based on contact\x27s preferred locale
        /** @var DynamicContent \$translation */
        [\$ignore, \$translation] = \$this->dynamicContentModel->getTranslatedEntity(\$dwc, \$lead);
        if (\$translation !== \$dwc) {
            // Use translated version of content
            \$dwc     = \$translation;
            \$content = \$dwc->getContent();
        }
        \$stat = \$this->dynamicContentModel->createStatEntry(\$dwc, \$lead, \$slot);

        \$tokenEvent = new TokenReplacementEvent(\$content, \$lead, [\x27slot\x27 => \$slot, \x27dynamic_content_id\x27 => \$dwc->getId()]);
        \$tokenEvent->setStat(\$stat);
        \$this->dispatcher->dispatch(\$tokenEvent, DynamicContentEvents::TOKEN_REPLACEMENT);

        return \$tokenEvent->getContent();
    }

    /**
     * @param string \$slotName
     * @param bool   \$publishedOnly
     *
     * @return array|\\Doctrine\\ORM\\Tools\\Pagination\\Paginator
     */
    public function getDwcsBySlotName(\$slotName, \$publishedOnly = false)
    {
        \$filter = [
            \x27where\x27 => [
                [
                    \x27col\x27  => \x27e.slotName\x27,
                    \x27expr\x27 => \x27eq\x27,
                    \x27val\x27  => \$slotName,
                ],
            ],
        ];

        if (\$publishedOnly) {
            \$filter[\x27where\x27][] = [
                \x27col\x27  => \x27e.isPublished\x27,
                \x27expr\x27 => \x27eq\x27,
                \x27val\x27  => 1,
            ];
        }

        return \$this->dynamicContentModel->getEntities(
            [
                \x27filter\x27           => \$filter,
                \x27ignore_paginator\x27 => true,
            ]
        );
    }

    /**
     * @param Lead \$lead
     */
    public function convertLeadToArray(\$lead): array
    {
        return array_merge(
            \$lead->getProfileFields(),
            [
                \x27tags\x27 => array_map(
                    fn (Tag \$v) => \$v->getId(),
                    \$lead->getTags()->toArray()
                ),
            ]
        );
    }

    /**
     * @param mixed[] \$filters
     * @param mixed[] \$contactArray
     */
    private function filtersMatchContact(array \$filters, array \$contactArray): bool
    {
        if (empty(\$contactArray[\x27id\x27])) {
            return false;
        }

        //  We attempt even listeners first
        if (\$this->dispatcher->hasListeners(DynamicContentEvents::ON_CONTACTS_FILTER_EVALUATE)) {
            /** @var Lead \$contact */
            \$contact = \$this->leadModel->getEntity(\$contactArray[\x27id\x27]);

            \$event = new ContactFiltersEvaluateEvent(\$filters, \$contact);
            \$this->dispatcher->dispatch(\$event, DynamicContentEvents::ON_CONTACTS_FILTER_EVALUATE);
            if (\$event->isMatch()) {
                return true;
            }
        }

        return \$this->matchFilterForLead(\$filters, \$contactArray);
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
        return "@bundles/DynamicContentBundle/Helper/DynamicContentHelper.php";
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
        return new Source("", "@bundles/DynamicContentBundle/Helper/DynamicContentHelper.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Helper/DynamicContentHelper.php");
    }
}
