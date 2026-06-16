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

/* @bundles/CategoryBundle/Config/config.php */
class __TwigTemplate_911f0f30c5af7a79f274d61a61ba8e54 extends Template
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
            \x27mautic_category_batch_contact_set\x27 => [
                \x27path\x27       => \x27/categories/batch/contact/set\x27,
                \x27controller\x27 => \x27Mautic\\CategoryBundle\\Controller\\BatchContactController::execAction\x27,
            ],
            \x27mautic_category_batch_contact_view\x27 => [
                \x27path\x27       => \x27/categories/batch/contact/view\x27,
                \x27controller\x27 => \x27Mautic\\CategoryBundle\\Controller\\BatchContactController::indexAction\x27,
            ],
            \x27mautic_category_index\x27 => [
                \x27path\x27       => \x27/categories/{bundle}/{page}\x27,
                \x27controller\x27 => \x27Mautic\\CategoryBundle\\Controller\\CategoryController::indexAction\x27,
                \x27defaults\x27   => [
                    \x27bundle\x27 => \x27category\x27,
                ],
            ],
            \x27mautic_category_action\x27 => [
                \x27path\x27       => \x27/categories/{bundle}/{objectAction}/{objectId}\x27,
                \x27controller\x27 => \x27Mautic\\CategoryBundle\\Controller\\CategoryController::executeCategoryAction\x27,
                \x27defaults\x27   => [
                    \x27bundle\x27 => \x27category\x27,
                ],
            ],
        ],
        \x27api\x27 => [
            \x27mautic_api_categoriesstandard\x27 => [
                \x27standard_entity\x27 => true,
                \x27name\x27            => \x27categories\x27,
                \x27path\x27            => \x27/categories\x27,
                \x27controller\x27      => Mautic\\CategoryBundle\\Controller\\Api\\CategoryApiController::class,
            ],
        ],
    ],

    \x27menu\x27 => [
        \x27admin\x27 => [
            \x27mautic.category.menu.index\x27 => [
                \x27route\x27     => \x27mautic_category_index\x27,
                \x27access\x27    => \x27category:categories:view\x27,
                \x27iconClass\x27 => \x27ri-folder-6-line\x27,
                \x27id\x27        => \x27mautic_category_index\x27,
                \x27parent\x27    => \x27mautic.core.general\x27,
                \x27priority\x27  => 20,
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
        return "@bundles/CategoryBundle/Config/config.php";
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
        return new Source("", "@bundles/CategoryBundle/Config/config.php", "/var/www/html/mautic/app/bundles/CategoryBundle/Config/config.php");
    }
}
