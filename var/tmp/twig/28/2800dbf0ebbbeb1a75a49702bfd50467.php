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

/* @bundles/LeadBundle/Tests/DataFixtures/ORM/LoadSegmentsData.php */
class __TwigTemplate_9bdf2ea3c5239a39c7c17ad2a35da785 extends Template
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

namespace Mautic\\LeadBundle\\Tests\\DataFixtures\\ORM;

use Doctrine\\Common\\DataFixtures\\AbstractFixture;
use Doctrine\\Common\\DataFixtures\\OrderedFixtureInterface;
use Doctrine\\Persistence\\ObjectManager;
use Mautic\\LeadBundle\\Entity\\LeadList;
use Mautic\\LeadBundle\\Model\\LeadModel;
use Mautic\\LeadBundle\\Model\\ListModel;

class LoadSegmentsData extends AbstractFixture implements OrderedFixtureInterface
{
    public function __construct(
        private ListModel \$listModel,
        private LeadModel \$contactModel,
    ) {
    }

    public function load(ObjectManager \$manager): void
    {
        \$segments = [
            [ // ID 2
                \x27name\x27     => \x27Segment Test 1\x27,
                \x27alias\x27    => \x27segment-test-1\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27lookup\x27,
                        \x27field\x27    => \x27state\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27IA\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => true,
            ],
            [ // ID 3
                \x27name\x27     => \x27Segment Test 2\x27,
                \x27alias\x27    => \x27segment-test-2\x27,
                \x27public\x27   => false,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27lookup\x27,
                        \x27field\x27    => \x27state\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27IA\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                    [
                        \x27glue\x27     => \x27or\x27,
                        \x27type\x27     => \x27lookup\x27,
                        \x27field\x27    => \x27state\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27QLD\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => true,
            ],
            [ // ID 4
                \x27name\x27     => \x27Segment Test 3\x27,
                \x27alias\x27    => \x27segment-test-3\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27lookup\x27,
                        \x27field\x27    => \x27title\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27Mr.\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 5
                \x27name\x27     => \x27Segment Test 4\x27,
                \x27alias\x27    => \x27segment-test-4\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27field\x27    => \x27hit_url\x27,
                        \x27operator\x27 => \x27like\x27,
                        \x27filter\x27   => \x27test.com\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => true,
            ],
            [ // ID 6
                \x27name\x27     => \x27Segment Test 5\x27,
                \x27alias\x27    => \x27segment-test-5\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27field\x27    => \x27hit_url\x27,
                        \x27operator\x27 => \x27!like\x27,
                        \x27filter\x27   => \x27test.com\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => true,
            ],
            [ // ID 7
                \x27name\x27     => \x27Like segment test with field percent sign at end\x27,
                \x27alias\x27    => \x27like-percent-end\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27field\x27    => \x27title\x27,
                        \x27operator\x27 => \x27like\x27,
                        \x27filter\x27   => \x27Mr%\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => true,
            ],
            [ // ID 8
                \x27name\x27     => \x27Segment without filters\x27,
                \x27alias\x27    => \x27segment-test-without-filters\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [],
                \x27populate\x27 => true,
            ],
            [ // ID 9
                \x27name\x27            => \x27Segment with manual members added and removed\x27,
                \x27alias\x27           => \x27segment-test-manual-membership\x27,
                \x27public\x27          => true,
                \x27filters\x27         => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27field\x27    => \x27country\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27United Kingdom\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27        => true,
                \x27manually_add\x27    => [\$this->getReference(\x27lead-1\x27)->id, \$this->getReference(\x27lead-2\x27)->id, \$this->getReference(\x27lead-3\x27)->id],
                \x27manually_remove\x27 => [\$this->getReference(\x27lead-4\x27)->id, \$this->getReference(\x27lead-5\x27)->id],
            ],
            [ // ID 10
                \x27name\x27     => \x27Include segment membership with filters\x27,
                \x27alias\x27    => \x27segment-test-include-segment-with-filters\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27leadlist\x27,
                        \x27field\x27    => \x27leadlist\x27,
                        \x27operator\x27 => \x27in\x27,
                        \x27filter\x27   => [3, 4],
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => true,
            ],
            [ // ID 11
                \x27name\x27     => \x27Exclude segment membership with filters\x27,
                \x27alias\x27    => \x27segment-test-exclude-segment-with-filters\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27field\x27    => \x27country\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27United States\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27leadlist\x27,
                        \x27field\x27    => \x27leadlist\x27,
                        \x27operator\x27 => \x27!in\x27,
                        \x27filter\x27   => [3],
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 12
                \x27name\x27     => \x27Include segment membership without filters\x27,
                \x27alias\x27    => \x27segment-test-include-segment-without-filters\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27field\x27    => \x27country\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27United Kingdom\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27leadlist\x27,
                        \x27field\x27    => \x27leadlist\x27,
                        \x27operator\x27 => \x27in\x27,
                        \x27filter\x27   => [8],
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 13
                \x27name\x27     => \x27Exclude segment membership without filters\x27,
                \x27alias\x27    => \x27segment-test-exclude-segment-without-filters\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27field\x27    => \x27country\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27United Kingdom\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27leadlist\x27,
                        \x27field\x27    => \x27leadlist\x27,
                        \x27operator\x27 => \x27!in\x27,
                        \x27filter\x27   => [8],
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 14
                \x27name\x27     => \x27Include segment membership with mixed filters\x27,
                \x27alias\x27    => \x27segment-test-include-segment-mixed-filters\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27leadlist\x27,
                        \x27field\x27    => \x27leadlist\x27,
                        \x27operator\x27 => \x27in\x27,
                        \x27filter\x27   => [4, 8],
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 15
                \x27name\x27     => \x27Exclude segment membership with mixed filters\x27,
                \x27alias\x27    => \x27segment-test-exclude-segment-mixed-filters\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27leadlist\x27,
                        \x27field\x27    => \x27leadlist\x27,
                        \x27operator\x27 => \x27!in\x27,
                        \x27filter\x27   => [4, 8],
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 16
                \x27name\x27     => \x27Segment membership with mixed include and exclude\x27,
                \x27alias\x27    => \x27segment-test-mixed-include-exclude-filters\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27leadlist\x27,
                        \x27field\x27    => \x27leadlist\x27,
                        \x27operator\x27 => \x27in\x27,
                        \x27filter\x27   => [7],
                        \x27display\x27  => \x27\x27,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27leadlist\x27,
                        \x27field\x27    => \x27leadlist\x27,
                        \x27operator\x27 => \x27!in\x27,
                        \x27filter\x27   => [4],
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => true,
            ],
            [ // ID 17
                \x27name\x27     => \x27Segment membership with including segment that has manual membership\x27,
                \x27alias\x27    => \x27segment-test-include-segment-manual-members\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27leadlist\x27,
                        \x27field\x27    => \x27leadlist\x27,
                        \x27operator\x27 => \x27in\x27,
                        \x27filter\x27   => [9],
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 18
                \x27name\x27     => \x27Segment membership with excluded segment that has manual membership\x27,
                \x27alias\x27    => \x27segment-test-exclude-segment-manual-members\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27field\x27    => \x27title\x27,
                        \x27operator\x27 => \x27like\x27,
                        \x27filter\x27   => \x27Mr%\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27leadlist\x27,
                        \x27field\x27    => \x27leadlist\x27,
                        \x27operator\x27 => \x27!in\x27,
                        \x27filter\x27   => [9],
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 19
                \x27name\x27     => \x27Segment membership with excluded segment without other filters\x27,
                \x27alias\x27    => \x27segment-test-exclude-segment-without-other-filters\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27leadlist\x27,
                        \x27field\x27    => \x27leadlist\x27,
                        \x27operator\x27 => \x27!in\x27,
                        \x27filter\x27   => [9],
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 20
                \x27name\x27            => \x27Segment with filters and only manually removed contacts\x27,
                \x27alias\x27           => \x27segment-test-filters-and-removed\x27,
                \x27public\x27          => true,
                \x27filters\x27         => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27field\x27    => \x27country\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27United Kingdom\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27        => true,
                \x27manually_remove\x27 => [3, 4],
            ],
            [ // ID 21
                \x27name\x27     => \x27Segment with same filters as another that has manually removed contacts\x27,
                \x27alias\x27    => \x27segment-test-include-segment-with-segment-manual-removal-same-filters\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27field\x27    => \x27country\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27United Kingdom\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => true,
            ],
            [ // ID 22
                \x27name\x27     => \x27Segment membership with including segment that has a contact thats been removed from non-related segment\x27,
                \x27alias\x27    => \x27segment-test-include-segment-with-unrelated-segment-manual-removal\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27leadlist\x27,
                        \x27field\x27    => \x27leadlist\x27,
                        \x27operator\x27 => \x27in\x27,
                        \x27filter\x27   => [21],
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => true,
            ],
            [ // ID 23
                \x27name\x27     => \x27Segment membership based on regex with special characters\x27,
                \x27alias\x27    => \x27segment-membership-regexp\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27field\x27    => \x27email\x27,
                        \x27operator\x27 => \x27regexp\x27,
                        \x27filter\x27   => \x27^.*(#|!|\\\\\\\\\$|%|&|\\\\\\\\*|\\\\\\\\(|\\\\\\\\)|\\\\\\\\^|\\\\\\\\?|\\\\\\\\+|-|dayrep\\\\\\\\.com|http|gmail|abc|qwe|[0-9]).*\$\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27field\x27    => \x27email\x27,
                        \x27operator\x27 => \x27!empty\x27,
                        \x27filter\x27   => null,
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => true,
            ],
            [ // ID 24
                \x27name\x27     => \x27Segment membership based on only company fields\x27,
                \x27alias\x27    => \x27segment-company-only-fields\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27company\x27,
                        \x27field\x27    => \x27companycity\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27Houston\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => true,
            ],
            [ // ID 25
                \x27name\x27     => \x27Segment membership with excluded segment without other filters\x27,
                \x27alias\x27    => \x27segment-including-segment-with-company-only-fields\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27company\x27,
                        \x27field\x27    => \x27companyindustry\x27,
                        \x27operator\x27 => \x27in\x27,
                        \x27filter\x27   => [\x27Software\x27, \x27Hardware\x27],
                        \x27display\x27  => \x27\x27,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27leadlist\x27,
                        \x27field\x27    => \x27leadlist\x27,
                        \x27operator\x27 => \x27!in\x27,
                        \x27filter\x27   => [21],
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => true,
            ],
            [ // ID 26
                \x27name\x27     => \x27Segment with relative date - today\x27,
                \x27alias\x27    => \x27segment-with-relative-date-today\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27datetime\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27date_identified\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27today\x27,
                        \x27display\x27  => null,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27lastname\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27Date\x27,
                        \x27display\x27  => null,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 27
                \x27name\x27     => \x27Segment with relative date - tomorrow\x27,
                \x27alias\x27    => \x27segment-with-relative-date-tomorrow\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27datetime\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27date_identified\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27tomorrow\x27,
                        \x27display\x27  => null,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27lastname\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27Date\x27,
                        \x27display\x27  => null,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 28
                \x27name\x27     => \x27Segment with relative date - yesterday\x27,
                \x27alias\x27    => \x27segment-with-relative-date-yesterday\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27datetime\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27date_identified\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27yesterday\x27,
                        \x27display\x27  => null,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27lastname\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27Date\x27,
                        \x27display\x27  => null,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 29
                \x27name\x27     => \x27Segment with relative date - last week\x27,
                \x27alias\x27    => \x27segment-with-relative-date-last-week\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27datetime\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27date_identified\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27last week\x27,
                        \x27display\x27  => null,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27lastname\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27Date\x27,
                        \x27display\x27  => null,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 30
                \x27name\x27     => \x27Segment with relative date - next week\x27,
                \x27alias\x27    => \x27segment-with-relative-date-next-week\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27datetime\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27date_identified\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27next week\x27,
                        \x27display\x27  => null,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27lastname\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27Date\x27,
                        \x27display\x27  => null,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 31
                \x27name\x27     => \x27Segment with relative date - this week\x27,
                \x27alias\x27    => \x27segment-with-relative-date-this-week\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27datetime\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27date_identified\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27this week\x27,
                        \x27display\x27  => null,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27lastname\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27Date\x27,
                        \x27display\x27  => null,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 32
                \x27name\x27     => \x27Segment with relative date - last month\x27,
                \x27alias\x27    => \x27segment-with-relative-date-last-month\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27datetime\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27date_identified\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27last month\x27,
                        \x27display\x27  => null,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27lastname\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27Date\x27,
                        \x27display\x27  => null,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 33
                \x27name\x27     => \x27Segment with relative date - next month\x27,
                \x27alias\x27    => \x27segment-with-relative-date-next-month\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27datetime\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27date_identified\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27next month\x27,
                        \x27display\x27  => null,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27lastname\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27Date\x27,
                        \x27display\x27  => null,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 34
                \x27name\x27     => \x27Segment with relative date - this month\x27,
                \x27alias\x27    => \x27segment-with-relative-date-this-month\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27datetime\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27date_identified\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27this month\x27,
                        \x27display\x27  => null,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27lastname\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27Date\x27,
                        \x27display\x27  => null,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 35
                \x27name\x27     => \x27Segment with relative date - last year\x27,
                \x27alias\x27    => \x27segment-with-relative-date-last-year\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27datetime\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27date_identified\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27last year\x27,
                        \x27display\x27  => null,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27lastname\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27Date\x27,
                        \x27display\x27  => null,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 36
                \x27name\x27     => \x27Segment with relative date - next year\x27,
                \x27alias\x27    => \x27segment-with-relative-date-next-year\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27datetime\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27date_identified\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27next year\x27,
                        \x27display\x27  => null,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27lastname\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27Date\x27,
                        \x27display\x27  => null,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 37
                \x27name\x27     => \x27Segment with relative date - relative plus\x27,
                \x27alias\x27    => \x27segment-with-relative-date-relative-plus\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27datetime\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27date_identified\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27+5 days\x27,
                        \x27display\x27  => null,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27lastname\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27Date\x27,
                        \x27display\x27  => null,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 38
                \x27name\x27     => \x27Segment with relative date - relative minus\x27,
                \x27alias\x27    => \x27segment-with-relative-date-relative-minus\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27datetime\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27date_identified\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27-4 days\x27,
                        \x27display\x27  => null,
                    ],
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27lastname\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27Date\x27,
                        \x27display\x27  => null,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 39
                \x27name\x27     => \x27Name is not equal (not null test)\x27,
                \x27alias\x27    => \x27name-is-not-equal-not-null-test\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27lead\x27,
                        \x27field\x27    => \x27firstname\x27,
                        \x27operator\x27 => \x27!=\x27,
                        \x27filter\x27   => \x27xxxxx\x27,
                        \x27display\x27  => null,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 40
                \x27name\x27    => \x27Include segment membership with or\x27,
                \x27alias\x27   => \x27segment-test-include-segment-with-or\x27,
                \x27public\x27  => true,
                \x27filters\x27 => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27field\x27    => \x27country\x27,
                        \x27operator\x27 => \x27=\x27,
                        \x27filter\x27   => \x27United Kingdom\x27,
                        \x27display\x27  => \x27\x27,
                    ],
                    [
                        \x27glue\x27     => \x27or\x27,
                        \x27type\x27     => \x27leadlist\x27,
                        \x27field\x27    => \x27leadlist\x27,
                        \x27operator\x27 => \x27in\x27,
                        \x27filter\x27   => [8],
                        \x27display\x27  => \x27\x27,
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 41
                \x27name\x27     => \x27Manually unsubscribed SMS\x27,
                \x27alias\x27    => \x27manually-unsubscribed-sms-test\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27       => \x27and\x27,
                        \x27field\x27      => \x27dnc_manual_sms\x27,
                        \x27object\x27     => \x27lead\x27,
                        \x27type\x27       => \x27boolean\x27,
                        \x27operator\x27   => \x27=\x27,
                        \x27properties\x27 => [
                            \x27filter\x27 => 1,
                        ],
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 42 email_id (bc for email_clicked_link
                \x27name\x27     => \x27Clicked link in any email\x27,
                \x27alias\x27    => \x27clicked-link-in-any-email\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27       => \x27and\x27,
                        \x27field\x27      => \x27email_id\x27,
                        \x27object\x27     => \x27behaviors\x27,
                        \x27type\x27       => \x27boolean\x27,
                        \x27operator\x27   => \x27=\x27,
                        \x27properties\x27 => [
                            \x27filter\x27 => 1,
                        ],
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [
                // ID 43 email_id (bc for email_clicked_link
                \x27name\x27     => \x27Did not click link in any email\x27,
                \x27alias\x27    => \x27did-not-click-link-in-any-email\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27       => \x27and\x27,
                        \x27field\x27      => \x27email_id\x27,
                        \x27object\x27     => \x27behaviors\x27,
                        \x27type\x27       => \x27boolean\x27,
                        \x27operator\x27   => \x27=\x27,
                        \x27properties\x27 => [
                            \x27filter\x27 => 0,
                        ],
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 44 email_clicked_link_date
                \x27name\x27     => \x27Clicked link in any email on specific date\x27,
                \x27alias\x27    => \x27clicked-link-in-any-email-on-specific-date\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27       => \x27and\x27,
                        \x27field\x27      => \x27email_clicked_link_date\x27,
                        \x27object\x27     => \x27behaviors\x27,
                        \x27type\x27       => \x27datetime\x27,
                        \x27operator\x27   => \x27gte\x27,
                        \x27properties\x27 => [
                            \x27filter\x27 => (new \\DateTime())->format(\x27Y-m-d H:i\x27),
                        ],
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 45 sms_clicked_link
                \x27name\x27     => \x27Clicked link in any sms\x27,
                \x27alias\x27    => \x27clicked-link-in-any-sms\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27       => \x27and\x27,
                        \x27field\x27      => \x27sms_clicked_link\x27,
                        \x27object\x27     => \x27behaviors\x27,
                        \x27type\x27       => \x27boolean\x27,
                        \x27operator\x27   => \x27=\x27,
                        \x27properties\x27 => [
                            \x27filter\x27 => 1,
                        ],
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 46 sms_clicked_link_date
                \x27name\x27     => \x27Clicked link in any sms on specific date\x27,
                \x27alias\x27    => \x27clicked-link-in-any-sms-on-specific-date\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27       => \x27and\x27,
                        \x27field\x27      => \x27sms_clicked_link_date\x27,
                        \x27object\x27     => \x27behaviors\x27,
                        \x27type\x27       => \x27datetime\x27,
                        \x27operator\x27   => \x27gte\x27,
                        \x27properties\x27 => [
                            \x27filter\x27 => (new \\DateTime())->format(\x27Y-m-d H:i\x27),
                        ],
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 47
                \x27name\x27     => \x27Tags empty\x27,
                \x27alias\x27    => \x27tags-empty\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27       => \x27and\x27,
                        \x27type\x27       => \x27tags\x27,
                        \x27field\x27      => \x27tags\x27,
                        \x27operator\x27   => \x27empty\x27,
                        \x27properties\x27 => [
                            \x27filter\x27 => \x27\x27,
                        ],
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 48
                \x27name\x27     => \x27Tags not empty\x27,
                \x27alias\x27    => \x27tags-not-empty\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27       => \x27and\x27,
                        \x27type\x27       => \x27tags\x27,
                        \x27field\x27      => \x27tags\x27,
                        \x27operator\x27   => \x27notEmpty\x27,
                        \x27properties\x27 => [
                            \x27filter\x27 => \x27\x27,
                        ],
                    ],
                ],
                \x27populate\x27 => false,
            ],
            [ // ID 49
                \x27name\x27     => \x27Has company\x27,
                \x27alias\x27    => \x27segment-having-company\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27       => \x27and\x27,
                        \x27type\x27       => \x27text\x27,
                        \x27object\x27     => \x27lead\x27,
                        \x27field\x27      => \x27company\x27,
                        \x27operator\x27   => \x27!empty\x27,
                        \x27properties\x27 => [\x27filter\x27 => null],
                    ],
                ],
                \x27populate\x27 => true,
            ],
            [ // ID 50
                \x27name\x27     => \x27Has no company\x27,
                \x27alias\x27    => \x27segment-not-having-company\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27       => \x27and\x27,
                        \x27type\x27       => \x27text\x27,
                        \x27object\x27     => \x27lead\x27,
                        \x27field\x27      => \x27company\x27,
                        \x27operator\x27   => \x27empty\x27,
                        \x27properties\x27 => [\x27filter\x27 => null],
                    ],
                ],
                \x27populate\x27 => true,
            ],
            [ // ID 51
                \x27name\x27     => \x27Has Email and visited URL\x27,
                \x27alias\x27    => \x27has-email-and-visited-url\x27,
                \x27public\x27   => true,
                \x27filters\x27  => [
                    [
                        \x27glue\x27       => \x27and\x27,
                        \x27type\x27       => \x27email\x27,
                        \x27object\x27     => \x27lead\x27,
                        \x27field\x27      => \x27email\x27,
                        \x27operator\x27   => \x27!empty\x27,
                        \x27properties\x27 => [\x27filter\x27 => null, \x27display\x27 => null],
                    ],
                    [
                        \x27glue\x27       => \x27and\x27,
                        \x27type\x27       => \x27text\x27,
                        \x27object\x27     => \x27behaviors\x27,
                        \x27field\x27      => \x27hit_url\x27,
                        \x27operator\x27   => \x27regexp\x27,
                        \x27properties\x27 => [\x27filter\x27 => \x27segment-[[:digit:]]+\x27],
                    ],
                ],
                \x27populate\x27 => true,
            ],
            [ // ID 52
                \x27name\x27    => \x27Missing table name\x27,
                \x27alias\x27   => \x27table-name-missing-in-filter\x27,
                \x27public\x27  => true,
                \x27filters\x27 => [
                    [
                        \x27glue\x27     => \x27and\x27,
                        \x27type\x27     => \x27text\x27,
                        \x27object\x27   => \x27custom_object\x27,
                        \x27field\x27    => \x27firstnameLOL\x27,
                        \x27operator\x27 => \x27!=\x27,
                        \x27filter\x27   => \x27xxxxx\x27,
                        \x27display\x27  => null,
                        \x27table\x27    => \x27\x27,
                    ],
                ],
                \x27populate\x27 => false,
            ],
        ];

        foreach (\$segments as \$segmentConfig) {
            \$this->createSegment(\$segmentConfig, \$manager);
        }
    }

    protected function createSegment(\$listConfig, ObjectManager \$manager)
    {
        \$adminUser = \$this->getReference(\x27admin-user\x27);

        \$list = new LeadList();
        \$list->setName(\$listConfig[\x27name\x27]);
        \$list->setPublicName(\$listConfig[\x27name\x27]);
        \$list->setAlias(\$listConfig[\x27alias\x27]);
        \$list->setCreatedBy(\$adminUser);
        \$list->setIsGlobal(\$listConfig[\x27public\x27]);
        \$list->setFilters(\$listConfig[\x27filters\x27]);

        \$this->setReference(\$listConfig[\x27alias\x27], \$list);

        \$manager->persist(\$list);
        \$manager->flush();

        if (\$listConfig[\x27populate\x27]) {
            \$this->listModel->rebuildListLeads(\$list);
        }

        if (!empty(\$listConfig[\x27manually_add\x27])) {
            foreach (\$listConfig[\x27manually_add\x27] as \$lead) {
                \$this->contactModel->addToLists(\$lead, \$list);
            }
        }

        if (!empty(\$listConfig[\x27manually_remove\x27])) {
            foreach (\$listConfig[\x27manually_remove\x27] as \$lead) {
                \$this->contactModel->removeFromLists(\$lead, \$list);
            }
        }
    }

    /**
     * @return int
     */
    public function getOrder()
    {
        return 7;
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
        return "@bundles/LeadBundle/Tests/DataFixtures/ORM/LoadSegmentsData.php";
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
        return new Source("", "@bundles/LeadBundle/Tests/DataFixtures/ORM/LoadSegmentsData.php", "/var/www/html/mautic/app/bundles/LeadBundle/Tests/DataFixtures/ORM/LoadSegmentsData.php");
    }
}
