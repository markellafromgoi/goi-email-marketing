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

/* @bundles/PointBundle/Config/config.php */
class __TwigTemplate_829974299217576b87528764e2e3a3f4 extends Template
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
    \x27routes\x27 => [
        \x27main\x27 => [
            \x27mautic_pointtriggerevent_action\x27 => [
                \x27path\x27       => \x27/points/triggers/events/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\PointBundle\\Controller\\TriggerEventController::executeAction\x27,
            ],
            \x27mautic_pointtrigger_index\x27 => [
                \x27path\x27       => \x27/points/triggers/{page}\x27,
                \x27controller\x27 => \x27Mautic\\PointBundle\\Controller\\TriggerController::indexAction\x27,
            ],
            \x27mautic_pointtrigger_action\x27 => [
                \x27path\x27       => \x27/points/triggers/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\PointBundle\\Controller\\TriggerController::executeAction\x27,
            ],
            \x27mautic_point.group_index\x27 => [
                \x27path\x27       => \x27/points/groups/{page}\x27,
                \x27controller\x27 => \x27Mautic\\PointBundle\\Controller\\GroupController::indexAction\x27,
            ],
            \x27mautic_point.group_action\x27 => [
                \x27path\x27       => \x27/points/groups/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\PointBundle\\Controller\\GroupController::executeAction\x27,
            ],
            \x27mautic_point_index\x27 => [
                \x27path\x27       => \x27/points/{page}\x27,
                \x27controller\x27 => \x27Mautic\\PointBundle\\Controller\\PointController::indexAction\x27,
            ],
            \x27mautic_point_action\x27 => [
                \x27path\x27       => \x27/points/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\PointBundle\\Controller\\PointController::executeAction\x27,
            ],
        ],
        \x27api\x27 => [
            \x27mautic_api_pointactionsstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27points\x27,
                \x27path\x27            => \x27/points\x27,
                \x27controller\x27      => Mautic\\PointBundle\\Controller\\Api\\PointApiController::class,
            ],
            \x27mautic_api_getpointactiontypes\x27 => [
                \x27path\x27       => \x27/points/actions/types\x27,
                \x27controller\x27 => \x27Mautic\\PointBundle\\Controller\\Api\\PointApiController::getPointActionTypesAction\x27,
            ],
            \x27mautic_api_pointtriggersstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27triggers\x27,
                \x27path\x27            => \x27/points/triggers\x27,
                \x27controller\x27      => Mautic\\PointBundle\\Controller\\Api\\TriggerApiController::class,
            ],
            \x27mautic_api_getpointtriggereventtypes\x27 => [
                \x27path\x27       => \x27/points/triggers/events/types\x27,
                \x27controller\x27 => \x27Mautic\\PointBundle\\Controller\\Api\\TriggerApiController::getPointTriggerEventTypesAction\x27,
            ],
            \x27mautic_api_pointtriggerdeleteevents\x27 => [
                \x27path\x27       => \x27/points/triggers/{triggerId}/events/delete\x27,
                \x27controller\x27 => \x27Mautic\\PointBundle\\Controller\\Api\\TriggerApiController::deletePointTriggerEventsAction\x27,
                \x27method\x27     => \x27DELETE\x27,
            ],
            \x27mautic_api_adjustcontactpoints\x27 => [
                \x27path\x27       => \x27/contacts/{leadId}/points/{operator}/{delta}\x27,
                \x27controller\x27 => \x27Mautic\\PointBundle\\Controller\\Api\\PointApiController::adjustPointsAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
            \x27mautic_api_pointgroupsstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27pointGroups\x27,
                \x27path\x27            => \x27/points/groups\x27,
                \x27controller\x27      => Mautic\\PointBundle\\Controller\\Api\\PointGroupsApiController::class,
            ],
            \x27mautic_api_getcontactpointgroups\x27 => [
                \x27path\x27       => \x27/contacts/{contactId}/points/groups\x27,
                \x27controller\x27 => \x27Mautic\\PointBundle\\Controller\\Api\\PointGroupsApiController::getContactPointGroupsAction\x27,
            ],
            \x27mautic_api_getcontactpointgroup\x27 => [
                \x27path\x27       => \x27/contacts/{contactId}/points/groups/{groupId}\x27,
                \x27controller\x27 => \x27Mautic\\PointBundle\\Controller\\Api\\PointGroupsApiController::getContactPointGroupAction\x27,
            ],
            \x27mautic_api_adjustcontactgrouppoints\x27 => [
                \x27path\x27       => \x27/contacts/{contactId}/points/groups/{groupId}/{operator}/{value}\x27,
                \x27controller\x27 => \x27Mautic\\PointBundle\\Controller\\Api\\PointGroupsApiController::adjustGroupPointsAction\x27,
                \x27method\x27     => \x27POST\x27,
            ],
        ],
    ],

    \x27menu\x27 => [
        \x27main\x27 => [
            \x27mautic.points.menu.root\x27 => [
                \x27id\x27        => \x27mautic_points_root\x27,
                \x27iconClass\x27 => \x27ri-coins-fill\x27,
                \x27access\x27    => [\x27point:points:view\x27, \x27point:triggers:view\x27, \x27point:groups:view\x27],
                \x27priority\x27  => 30,
                \x27children\x27  => [
                    \x27mautic.point.menu.index\x27 => [
                        \x27route\x27  => \x27mautic_point_index\x27,
                        \x27access\x27 => \x27point:points:view\x27,
                    ],
                    \x27mautic.point.trigger.menu.index\x27 => [
                        \x27route\x27  => \x27mautic_pointtrigger_index\x27,
                        \x27access\x27 => \x27point:triggers:view\x27,
                    ],
                    \x27mautic.point.group.menu.index\x27 => [
                        \x27route\x27  => \x27mautic_point.group_index\x27,
                        \x27access\x27 => \x27point:groups:view\x27,
                    ],
                ],
            ],
        ],
    ],

    \x27categories\x27 => [
        \x27point\x27 => [
            \x27class\x27 => Mautic\\PointBundle\\Entity\\Point::class,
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
        return "@bundles/PointBundle/Config/config.php";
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
        return new Source("", "@bundles/PointBundle/Config/config.php", "/var/www/html/mautic/app/bundles/PointBundle/Config/config.php");
    }
}
