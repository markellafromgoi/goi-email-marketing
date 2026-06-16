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

/* @bundles/CampaignBundle/Controller/CampaignMapStatsController.php */
class __TwigTemplate_fc133ecc2e71e14fe2aeb58275023da6 extends Template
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

declare(strict_types=1);

namespace Mautic\\CampaignBundle\\Controller;

use Doctrine\\DBAL\\Exception;
use Mautic\\CampaignBundle\\Entity\\Campaign;
use Mautic\\CampaignBundle\\Model\\CampaignModel;
use Mautic\\CoreBundle\\Helper\\MapHelper;
use Mautic\\CoreBundle\\Security\\Permissions\\CorePermissions;
use Symfony\\Bundle\\FrameworkBundle\\Controller\\AbstractController;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\HttpKernel\\Exception\\AccessDeniedHttpException;

class CampaignMapStatsController extends AbstractController
{
    public const MAP_OPTIONS = [
        \x27contacts\x27 => [
            \x27label\x27 => \x27mautic.lead.leads\x27,
            \x27unit\x27  => \x27Contact\x27,
        ],
        \x27read_count\x27 => [
            \x27label\x27 => \x27mautic.email.read\x27,
            \x27unit\x27  => \x27Read\x27,
        ],
        \x27clicked_through_count\x27=> [
            \x27label\x27 => \x27mautic.email.click\x27,
            \x27unit\x27  => \x27Click\x27,
        ],
    ];

    public const LEGEND_TEXT = \x27Total: %total (%withCountry with country)\x27;

    public function __construct(private CampaignModel \$model)
    {
    }

    /**
     * @return array<string, array<int, array<string, int|string>>>
     *
     * @throws Exception
     */
    public function getData(Campaign \$entity, \\DateTimeImmutable \$dateFromObject, \\DateTimeImmutable \$dateToObject): array
    {
        return \$this->model->getCountryStats(\$entity, \$dateFromObject, \$dateToObject);
    }

    public function hasAccess(CorePermissions \$security, Campaign \$entity): bool
    {
        return \$security->hasEntityAccess(
            \x27email:emails:viewown\x27,
            \x27email:emails:viewother\x27,
            \$entity->getCreatedBy()
        );
    }

    /**
     * @return array<string,array<string, string>>
     */
    public function getMapOptions(Campaign \$entity): array
    {
        if (\$entity->isEmailCampaign()) {
            return self::MAP_OPTIONS;
        }

        \$key = array_key_first(self::MAP_OPTIONS);

        return [\$key => self::MAP_OPTIONS[\$key]];
    }

    public function getMapOptionsTitle(): string
    {
        return \x27\x27;
    }

    /**
     * @throws \\Exception
     */
    public function viewAction(
        CorePermissions \$security,
        int \$objectId,
        string \$dateFrom = \x27\x27,
        string \$dateTo = \x27\x27,
    ): Response {
        \$entity = \$this->model->getEntity(\$objectId);

        if (empty(\$entity) || !\$this->hasAccess(\$security, \$entity)) {
            throw new AccessDeniedHttpException();
        }

        \$statsCountries = \$this->getData(\$entity, new \\DateTimeImmutable(\$dateFrom), new \\DateTimeImmutable(\$dateTo));
        \$mapData        = MapHelper::buildMapData(\$statsCountries, \$this->getMapOptions(\$entity), self::LEGEND_TEXT);

        return \$this->render(
            \x27@MauticCore/Helper/map.html.twig\x27,
            [
                \x27data\x27           => \$mapData[0][\x27data\x27],
                \x27height\x27         => 315,
                \x27optionsEnabled\x27 => true,
                \x27optionsTitle\x27   => \$this->getMapOptionsTitle(),
                \x27options\x27        => \$mapData,
                \x27legendEnabled\x27  => true,
                \x27statUnit\x27       => \$mapData[0][\x27unit\x27],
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
        return "@bundles/CampaignBundle/Controller/CampaignMapStatsController.php";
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
        return new Source("", "@bundles/CampaignBundle/Controller/CampaignMapStatsController.php", "/var/www/html/mautic/app/bundles/CampaignBundle/Controller/CampaignMapStatsController.php");
    }
}
