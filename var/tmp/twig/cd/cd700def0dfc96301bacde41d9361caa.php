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

/* @bundles/DynamicContentBundle/Config/config.php */
class __TwigTemplate_4e074ddb09935d6d1fcacda5b4729e53 extends Template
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

return [
    \x27menu\x27 => [
        \x27main\x27 => [
            \x27items\x27 => [
                \x27mautic.dynamicContent.dynamicContent\x27 => [
                    \x27route\x27    => \x27mautic_dynamicContent_index\x27,
                    \x27access\x27   => [\x27dynamiccontent:dynamiccontents:viewown\x27, \x27dynamiccontent:dynamiccontents:viewother\x27],
                    \x27parent\x27   => \x27mautic.core.components\x27,
                    \x27priority\x27 => 90,
                ],
            ],
        ],
    ],
    \x27categories\x27 => [
        \x27dynamicContent\x27 => [
            \x27class\x27 => Mautic\\DynamicContentBundle\\Entity\\DynamicContent::class,
        ],
    ],
    \x27routes\x27 => [
        \x27main\x27 => [
            \x27mautic_dynamicContent_index\x27 => [
                \x27path\x27       => \x27/dwc/{page}\x27,
                \x27controller\x27 => \x27Mautic\\DynamicContentBundle\\Controller\\DynamicContentController::indexAction\x27,
            ],
            \x27mautic_dynamicContent_action\x27 => [
                \x27path\x27       => \x27/dwc/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\DynamicContentBundle\\Controller\\DynamicContentController::executeAction\x27,
            ],
        ],
        \x27public\x27 => [
            \x27mautic_api_dynamicContent_index\x27 => [
                \x27path\x27       => \x27/dwc\x27,
                \x27controller\x27 => \x27Mautic\\DynamicContentBundle\\Controller\\DynamicContentApiController::getAction\x27,
            ],
            \x27mautic_api_dynamicContent_action\x27 => [
                \x27path\x27       => \x27/dwc/{objectAlias}\x27,
                \x27controller\x27 => \x27Mautic\\DynamicContentBundle\\Controller\\DynamicContentApiController::processAction\x27,
            ],
        ],
        \x27api\x27 => [
            \x27mautic_api_dynamicContent_standard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27dynamicContents\x27,
                \x27path\x27            => \x27/dynamiccontents\x27,
                \x27controller\x27      => Mautic\\DynamicContentBundle\\Controller\\Api\\DynamicContentApiController::class,
            ],
        ],
    ],
    \x27services\x27 => [
        \x27forms\x27 => [
            \x27mautic.form.type.dwc_entry_filters\x27 => [
                \x27class\x27     => Mautic\\DynamicContentBundle\\Form\\Type\\DwcEntryFiltersType::class,
                \x27arguments\x27 => [
                    \x27translator\x27,
                    \x27mautic.lead.model.list\x27,
                ],
                \x27methodCalls\x27 => [
                    \x27setConnection\x27 => [
                        \x27database_connection\x27,
                    ],
                ],
            ],
        ],
        \x27other\x27 => [
            \x27mautic.helper.dynamicContent\x27 => [
                \x27class\x27     => Mautic\\DynamicContentBundle\\Helper\\DynamicContentHelper::class,
                \x27arguments\x27 => [
                    \x27mautic.dynamicContent.model.dynamicContent\x27,
                    \x27mautic.campaign.executioner.realtime\x27,
                    \x27event_dispatcher\x27,
                    \x27mautic.lead.model.lead\x27,
                ],
            ],
        ],
    ],
];
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/DynamicContentBundle/Config/config.php";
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
        return new Source("", "@bundles/DynamicContentBundle/Config/config.php", "/var/www/html/mautic/app/bundles/DynamicContentBundle/Config/config.php");
    }
}
