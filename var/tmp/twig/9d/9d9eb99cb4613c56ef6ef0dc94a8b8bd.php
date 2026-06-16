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

/* @bundles/EmailBundle/EventListener/MatchFilterForLeadTrait.php */
class __TwigTemplate_8f6b7ee95f9a4bd2693f4fcc9070f1e9 extends Template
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

namespace Mautic\\EmailBundle\\EventListener;

use Mautic\\LeadBundle\\Entity\\LeadListRepository;
use Mautic\\LeadBundle\\Exception\\OperatorsNotFoundException;
use Mautic\\LeadBundle\\Helper\\FormFieldHelper;
use Mautic\\LeadBundle\\Segment\\OperatorOptions;

trait MatchFilterForLeadTrait
{
    protected function matchFilterForLead(array \$filter, array \$lead): bool
    {
        if (empty(\$lead[\x27id\x27])) {
            // Lead in generated for preview with faked data
            return false;
        }
        \$groups   = [];
        \$groupNum = 0;

        foreach (\$filter as \$data) {
            \$isCompanyField = (str_starts_with((string) \$data[\x27field\x27], \x27company\x27) && \x27company\x27 !== \$data[\x27field\x27]);
            \$primaryCompany = (\$isCompanyField && !empty(\$lead[\x27companies\x27])) ? \$lead[\x27companies\x27][0] : null;

            if (\x27leadlist\x27 === \$data[\x27type\x27] && isset(\$this->segmentRepository) && \$this->segmentRepository instanceof LeadListRepository) {
                return \$this->isContactSegmentRelationshipValid(\$this->segmentRepository, (int) \$lead[\x27id\x27], \$data[\x27operator\x27], \$data[\x27filter\x27]);
            }

            if (\$isCompanyField) {
                if (empty(\$primaryCompany)) {
                    continue;
                }
            } else {
                if (!array_key_exists(\$data[\x27field\x27] ?? \x27\x27, \$lead)) {
                    continue;
                }
            }

            /*
             * Split the filters into groups based on the glue.
             * The first filter and any filters whose glue is
             * \"or\" will start a new group.
             */
            if (0 === \$groupNum || \x27or\x27 === \$data[\x27glue\x27]) {
                ++\$groupNum;
                \$groups[\$groupNum] = null;
            }

            /*
             * If the group has been marked as false, there
             * is no need to continue checking the others
             * in the group.
             */
            if (false === \$groups[\$groupNum]) {
                continue;
            }

            /*
             * If we are checking the first filter in a group
             * assume that the group will not match.
             */
            if (null === \$groups[\$groupNum]) {
                \$groups[\$groupNum] = false;
            }

            \$leadVal   = (\$isCompanyField ? \$primaryCompany[\$data[\x27field\x27]] : \$lead[\$data[\x27field\x27]]);
            \$filterVal = \$data[\x27filter\x27];

            switch (\$data[\x27type\x27]) {
                case \x27boolean\x27:
                    if (null !== \$leadVal) {
                        \$leadVal = (bool) \$leadVal;
                    }

                    if (null !== \$filterVal) {
                        \$filterVal = (bool) \$filterVal;
                    }
                    break;
                case \x27datetime\x27:
                case \x27time\x27:
                    \$leadValCount   = substr_count(\$leadVal, \x27:\x27);
                    \$filterValCount = substr_count(\$filterVal, \x27:\x27);

                    if (2 === \$leadValCount && 1 === \$filterValCount) {
                        \$filterVal .= \x27:00\x27;
                    }
                    break;
                case \x27tags\x27:
                case \x27select\x27:
                case \x27multiselect\x27:
                    if (!is_null(\$leadVal) && !is_array(\$leadVal)) {
                        \$leadVal = explode(\x27|\x27, \$leadVal);
                    }
                    if (!is_null(\$filterVal) && !is_array(\$filterVal)) {
                        \$filterVal = explode(\x27|\x27, \$filterVal);
                    }
                    break;
                case \x27number\x27:
                    \$leadVal   = (float) \$leadVal;
                    \$filterVal = (float) \$filterVal;
                    break;
                case \x27region\x27:
                    \$regionChoices = FormFieldHelper::getRegionChoices();
                    \$regions       = [];
                    \$currentIndex  = is_array(\$filterVal) ? 1 : 0; // The index starts at 0 for single value, 1 for array

                    foreach (\$regionChoices as \$countryRegions) {
                        foreach (\$countryRegions as \$region) {
                            \$regions[\$currentIndex] = \$region;
                            ++\$currentIndex;
                        }
                    }

                    if (is_numeric(\$filterVal) && isset(\$regions[\$filterVal])) {
                        \$filterVal = \$regions[\$filterVal];
                    }

                    if (is_array(\$filterVal)) {
                        foreach (\$filterVal as \$key => \$value) {
                            if (is_numeric(\$value) && isset(\$regions[\$value])) {
                                \$filterVal[\$key] = \$regions[\$value];
                            }
                        }
                    }
                    break;
            }

            switch (\$data[\x27operator\x27]) {
                case \x27=\x27:
                    if (\x27boolean\x27 === \$data[\x27type\x27]) {
                        \$groups[\$groupNum] = \$leadVal === \$filterVal;
                    } else {
                        \$groups[\$groupNum] = \$leadVal == \$filterVal;
                    }
                    break;
                case \x27!=\x27:
                    if (\x27boolean\x27 === \$data[\x27type\x27]) {
                        \$groups[\$groupNum] = \$leadVal !== \$filterVal;
                    } else {
                        \$groups[\$groupNum] = \$leadVal != \$filterVal;
                    }
                    break;
                case \x27gt\x27:
                    \$groups[\$groupNum] = \$leadVal > \$filterVal;
                    break;
                case \x27gte\x27:
                    \$groups[\$groupNum] = \$leadVal >= \$filterVal;
                    break;
                case \x27lt\x27:
                    \$groups[\$groupNum] = \$leadVal < \$filterVal;
                    break;
                case \x27lte\x27:
                    \$groups[\$groupNum] = \$leadVal <= \$filterVal;
                    break;
                case \x27empty\x27:
                    \$groups[\$groupNum] = empty(\$leadVal);
                    break;
                case \x27!empty\x27:
                    \$groups[\$groupNum] = !empty(\$leadVal);
                    break;
                case \x27like\x27:
                    \$filterVal         = str_replace([\x27.\x27, \x27*\x27, \x27%\x27], [\x27\\.\x27, \x27\\*\x27, \x27.*\x27], \$filterVal);
                    \$groups[\$groupNum] = 1 === preg_match(\x27/\x27.\$filterVal.\x27/\x27, \$leadVal);
                    break;
                case \x27!like\x27:
                    \$filterVal         = str_replace([\x27.\x27, \x27*\x27], [\x27\\.\x27, \x27\\*\x27], \$filterVal);
                    \$filterVal         = str_replace(\x27%\x27, \x27.*\x27, \$filterVal);
                    \$groups[\$groupNum] = 1 !== preg_match(\x27/\x27.\$filterVal.\x27/\x27, \$leadVal);
                    break;

                case OperatorOptions::INCLUDING_ANY:
                    \$groups[\$groupNum] = \$this->checkLeadValueIsInFilter(\$leadVal, \$filterVal, false);
                    break;
                case OperatorOptions::EXCLUDING_ANY:
                    \$groups[\$groupNum] = \$this->checkLeadValueIsInFilter(\$leadVal, \$filterVal, true);
                    break;
                case OperatorOptions::INCLUDING_ALL:
                    \$groups[\$groupNum] = \$this->checkAllLeadValuesAreInFilter(\$leadVal, \$filterVal, false);
                    break;
                case OperatorOptions::EXCLUDING_ALL:
                    \$groups[\$groupNum] = \$this->checkAllLeadValuesAreInFilter(\$leadVal, \$filterVal, true);
                    break;
                case \x27regexp\x27:
                    \$groups[\$groupNum] = 1 === preg_match(\x27/\x27.\$filterVal.\x27/i\x27, \$leadVal);
                    break;
                case \x27!regexp\x27:
                    \$groups[\$groupNum] = 1 !== preg_match(\x27/\x27.\$filterVal.\x27/i\x27, \$leadVal);
                    break;
                case \x27startsWith\x27:
                    \$groups[\$groupNum] = str_starts_with(\$leadVal, \$filterVal);
                    break;
                case \x27endsWith\x27:
                    \$endOfString       = substr(\$leadVal, strlen(\$leadVal) - strlen(\$filterVal));
                    \$groups[\$groupNum] = 0 === strcmp(\$endOfString, \$filterVal);
                    break;
                case \x27contains\x27:
                    \$groups[\$groupNum] = str_contains((string) \$leadVal, (string) \$filterVal);
                    break;
                default:
                    throw new OperatorsNotFoundException(\x27Operator is not defined or invalid operator found.\x27);
            }
        }

        return in_array(true, \$groups);
    }

    /**
     * @param mixed \$leadVal
     * @param mixed \$filterVal
     */
    private function checkLeadValueIsInFilter(\$leadVal, \$filterVal, bool \$defaultFlag): bool
    {
        \$leadVal    = !is_array(\$leadVal) ? [\$leadVal] : \$leadVal;
        \$filterVal  = !is_array(\$filterVal) ? [\$filterVal] : \$filterVal;
        \$retFlag    = \$defaultFlag;
        foreach (\$leadVal as \$v) {
            if (in_array(\$v, \$filterVal)) {
                \$retFlag = !\$defaultFlag;
                // Break once we find a match
                break;
            }
        }

        return \$retFlag;
    }

    /**
     * @param mixed \$leadVal
     * @param mixed \$filterVal
     */
    private function checkAllLeadValuesAreInFilter(\$leadVal, \$filterVal, bool \$defaultFlag): bool
    {
        \$leadVal       = !is_array(\$leadVal) ? [\$leadVal] : \$leadVal;
        \$filterVal     = !is_array(\$filterVal) ? [\$filterVal] : \$filterVal;
        \$valuesMatched = 0;

        foreach (\$leadVal as \$value) {
            if (in_array(\$value, \$filterVal)) {
                ++\$valuesMatched;
            }
        }

        return \$valuesMatched === count(\$filterVal) ? !\$defaultFlag : \$defaultFlag;
    }

    /**
     * Duplicate method. Needs refactoring.
     *
     * @see \\Mautic\\LeadBundle\\EventListener\\DynamicContentSubscriber::isContactSegmentRelationshipValid
     *
     * @param string \$operator   empty, !empty, in, !in
     * @param int[]  \$segmentIds
     */
    private function isContactSegmentRelationshipValid(LeadListRepository \$segmentRepository, int \$contactId, string \$operator, ?array \$segmentIds = null): bool
    {
        return match (\$operator) {
            OperatorOptions::EMPTY         => \$segmentRepository->isNotContactInAnySegment(\$contactId), // Contact is not in any segment
            OperatorOptions::NOT_EMPTY     => \$segmentRepository->isContactInAnySegment(\$contactId), // Contact is in any segment
            OperatorOptions::INCLUDING_ANY => \$segmentRepository->isContactInSegments(\$contactId, \$segmentIds), // Contact is in one of the segment provided in \$segmentsIds
            OperatorOptions::EXCLUDING_ANY => \$segmentRepository->isNotContactInSegments(\$contactId, \$segmentIds), // Contact is not in some segments provided in \$segmentsIds
            OperatorOptions::INCLUDING_ALL => \$segmentRepository->isContactInAllSegments(\$contactId, \$segmentIds), // Contact is in all segments provided in \$segmentsIds
            OperatorOptions::EXCLUDING_ALL => \$segmentRepository->isNotContactInAllSegments(\$contactId, \$segmentIds), // Contact is not in all segments provided in \$segmentsIds
            default                        => throw new \\InvalidArgumentException(sprintf(\"Unexpected operator \x27%s\x27\", \$operator)),
        };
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
        return "@bundles/EmailBundle/EventListener/MatchFilterForLeadTrait.php";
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
        return new Source("", "@bundles/EmailBundle/EventListener/MatchFilterForLeadTrait.php", "/var/www/html/mautic/app/bundles/EmailBundle/EventListener/MatchFilterForLeadTrait.php");
    }
}
