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

/* @bundles/LeadBundle/Controller/EntityContactsTrait.php */
class __TwigTemplate_44175762f756ea658630dc45129cf5c5 extends Template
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

namespace Mautic\\LeadBundle\\Controller;

use Mautic\\CoreBundle\\Factory\\PageHelperFactoryInterface;
use Mautic\\LeadBundle\\Entity\\LeadRepository;
use Symfony\\Component\\HttpFoundation\\Request;

trait EntityContactsTrait
{
    /**
     * @param string|int              \$entityId
     * @param int                     \$page
     * @param string[]|string         \$permission
     * @param string                  \$sessionVar
     * @param string                  \$entityJoinTable    Table to join to obtain list of related contacts or a DBAL QueryBuilder object defining custom joins
     * @param string|null             \$dncChannel         Channel for this entity to get do not contact records for
     * @param string|null             \$entityIdColumnName If the entity ID in \$joinTable is not \"id\", set the column name here
     * @param array|null              \$contactFilter      Array of additional filters for the getEntityContactsWithFields() function
     * @param array|null              \$additionalJoins    [ [\x27type\x27 => \x27join|leftJoin\x27, \x27from_alias\x27 => \x27\x27, \x27table\x27 => \x27\x27, \x27condition\x27 => \x27\x27], ... ]
     * @param string|null             \$contactColumnName  Column of the contact in the join table
     * @param string|null             \$paginationTarget   DOM selector for injecting new content when pagination is used
     * @param string|null             \$orderBy            optional OrderBy column, to be used to increase performance with joins
     * @param string|null             \$orderByDir         optional \$orderBy direction, to be used to increase performance with joins
     * @param int|null                \$count              optional \$count if already known to avoid an extra query
     * @param \\DateTimeInterface|null \$dateFrom           optionally limit to leads added between From and To dates
     * @param \\DateTimeInterface|null \$dateTo             optionally limit to leads added between From and To dates
     *
     * @return mixed
     */
    protected function generateContactsGrid(
        Request \$request,
        PageHelperFactoryInterface \$pageHelperFactory,
        \$entityId,
        \$page,
        \$permission,
        \$sessionVar,
        \$entityJoinTable,
        \$dncChannel = null,
        \$entityIdColumnName = \x27id\x27,
        ?array \$contactFilter = null,
        ?array \$additionalJoins = null,
        \$contactColumnName = null,
        ?array \$routeParameters = [],
        \$paginationTarget = null,
        \$orderBy = null,
        \$orderByDir = null,
        \$count = null,
        ?\\DateTimeInterface \$dateFrom = null,
        ?\\DateTimeInterface \$dateTo = null,
    ) {
        if (\$permission && !\$this->security->isGranted(\$permission)) {
            return \$this->delegateView(
                [
                    \x27viewParameters\x27 => [
                        \x27page\x27            => \$page,
                        \x27items\x27           => [], // return 0 contacts if user has no permissions
                        \x27totalItems\x27      => 0,
                        \x27tmpl\x27            => \$sessionVar.\x27Contacts\x27,
                        \x27indexMode\x27       => \x27grid\x27,
                        \x27routeParameters\x27 => \$routeParameters,
                        \x27sessionVar\x27      => \$sessionVar.\x27.contact\x27,
                        \x27objectId\x27        => \$entityId,
                        \x27target\x27          => \$paginationTarget,
                    ],
                    \x27contentTemplate\x27 => \x27@MauticLead/Lead/grid.html.twig\x27,
                    \x27passthroughVars\x27 => [
                        \x27mauticContent\x27 => \$sessionVar.\x27Contacts\x27,
                        \x27route\x27         => false,
                    ],
                ]
            );
        }

        // Set the route if not standardized
        \$route = \"mautic_{\$sessionVar}_contacts\";
        if (method_exists(\$this, \x27getRouteBase\x27) && \$this->getRouteBase()) {
            \$route = \x27mautic_\x27.\$this->getRouteBase().\x27_contacts\x27;
        }

        // Apply filters
        if (\x27POST\x27 == \$request->getMethod()) {
            \$this->setListFilters(\$sessionVar.\x27.contact\x27);
        }

        \$search = \$request->get(\x27search\x27, \$request->getSession()->get(\x27mautic.\x27.\$sessionVar.\x27.contact.filter\x27, \x27\x27));
        \$request->getSession()->set(\x27mautic.\x27.\$sessionVar.\x27.contact.filter\x27, \$search);

        \$pageHelper = \$pageHelperFactory->make(\"mautic.{\$sessionVar}\", \$page);

        \$filter     = [\x27string\x27 => \$search, \x27force\x27 => []];
        \$orderBy    = \$orderBy ?: \$request->getSession()->get(\x27mautic.\x27.\$sessionVar.\x27.contact.orderby\x27, \x27l.id\x27);
        \$orderByDir = \$orderByDir ?: \$request->getSession()->get(\x27mautic.\x27.\$sessionVar.\x27.contact.orderbydir\x27, \x27DESC\x27);

        \$limit = \$request->getSession()->get(
            \x27mautic.\x27.\$sessionVar.\x27.contact.limit\x27,
            \$this->coreParametersHelper->get(\x27default_pagelimit\x27)
        );

        \$start = (1 === \$page) ? 0 : ((\$page - 1) * \$limit);
        if (\$start < 0) {
            \$start = 0;
        }

        /** @var LeadRepository \$repo */
        \$repo     = \$this->getModel(\x27lead\x27)->getRepository();
        \$contacts = \$repo->getEntityContacts(
            [
                \x27withTotalCount\x27 => (null === \$count),
                \x27start\x27          => \$start,
                \x27limit\x27          => \$limit,
                \x27filter\x27         => \$filter,
                \x27orderBy\x27        => \$orderBy,
                \x27orderByDir\x27     => \$orderByDir,
                \x27select\x27         => ListController::SEGMENT_CONTACT_FIELDS,
                \x27route\x27          => \$route,
            ],
            \$entityJoinTable,
            \$entityId,
            \$contactFilter,
            \$entityIdColumnName,
            \$additionalJoins,
            \$contactColumnName,
            \$dateFrom,
            \$dateTo
        );

        // Normalize results regarding withTotalCount.
        if (isset(\$contacts[\x27count\x27])) {
            \$count = (int) \$contacts[\x27count\x27];
        } else {
            \$contacts = [
                \x27results\x27 => \$contacts,
                \x27count\x27   => \$count,
            ];
        }

        if (\$count && \$count < (\$start + 1)) {
            // the number of entities are now less then the current page so redirect to the last page
            \$lastPage = \$pageHelper->countPage(\$count);
            \$pageHelper->rememberPage(\$lastPage);
            \$returnUrl = \$this->generateUrl(\$route, array_merge([\x27objectId\x27 => \$entityId, \x27page\x27 => \$lastPage], \$routeParameters));

            return \$this->postActionRedirect(
                [
                    \x27returnUrl\x27         => \$returnUrl,
                    \x27viewParameters\x27    => [\x27page\x27 => \$lastPage, \x27objectId\x27 => \$entityId],
                    \x27contentTemplate\x27   => \x27@MauticLead/Lead/grid.html.twig\x27,
                    \x27forwardController\x27 => false,
                    \x27passthroughVars\x27   => [
                        \x27mauticContent\x27 => \$sessionVar.\x27Contacts\x27,
                    ],
                ]
            );
        }

        \$pageHelper->rememberPage(\$page);

        // Get DNC for the contact
        \$dnc = [];
        if (\$dncChannel && \$count > 0) {
            \$dnc = \$this->doctrine->getManager()->getRepository(\\Mautic\\LeadBundle\\Entity\\DoNotContact::class)->getChannelList(
                \$dncChannel,
                array_keys(\$contacts[\x27results\x27])
            );
        }

        return \$this->delegateView(
            [
                \x27viewParameters\x27 => [
                    \x27page\x27            => \$page,
                    \x27items\x27           => \$contacts[\x27results\x27],
                    \x27totalItems\x27      => \$contacts[\x27count\x27],
                    \x27tmpl\x27            => \$sessionVar.\x27Contacts\x27,
                    \x27indexMode\x27       => \x27grid\x27,
                    \x27route\x27           => \$route,
                    \x27routeParameters\x27 => \$routeParameters,
                    \x27sessionVar\x27      => \$sessionVar.\x27.contact\x27,
                    \x27limit\x27           => \$limit,
                    \x27objectId\x27        => \$entityId,
                    \x27noContactList\x27   => \$dnc,
                    \x27target\x27          => \$paginationTarget,
                ],
                \x27contentTemplate\x27 => \x27@MauticLead/Lead/grid.html.twig\x27,
                \x27passthroughVars\x27 => [
                    \x27mauticContent\x27 => \$sessionVar.\x27Contacts\x27,
                    \x27route\x27         => false,
                ],
            ]
        );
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
        return "@bundles/LeadBundle/Controller/EntityContactsTrait.php";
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
        return new Source("", "@bundles/LeadBundle/Controller/EntityContactsTrait.php", "/var/www/html/mautic/app/bundles/LeadBundle/Controller/EntityContactsTrait.php");
    }
}
