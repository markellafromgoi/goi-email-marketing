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

/* @bundles/CoreBundle/Entity/DynamicContentEntityTrait.php */
class __TwigTemplate_4bc12dd81b45f8f621f3e7a6ab7e1ceb extends Template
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

namespace Mautic\\CoreBundle\\Entity;

use Mautic\\CoreBundle\\Doctrine\\Mapping\\ClassMetadataBuilder;
use Symfony\\Component\\Serializer\\Attribute\\Groups;

trait DynamicContentEntityTrait
{
    /**
     * Keep the default content set outside of \$dynamicContent so that it can be used if \$dynamicContent is emptied.
     *
     * @var array
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27])]
    public static \$defaultDynamicContent = [
        [
            \x27tokenName\x27 => \x27Dynamic Content 1\x27,
            \x27content\x27   => \x27Default Dynamic Content\x27,
            \x27filters\x27   => [
                [
                    \x27content\x27 => null,
                    \x27filters\x27 => [
                        [
                            \x27glue\x27     => null,
                            \x27field\x27    => null,
                            \x27object\x27   => null,
                            \x27type\x27     => null,
                            \x27operator\x27 => null,
                            \x27display\x27  => null,
                            \x27filter\x27   => null,
                        ],
                    ],
                ],
            ],
        ],
    ];

    /**
     * @var array
     */
    #[Groups([\x27email:read\x27, \x27email:write\x27])]
    private \$dynamicContent = [];

    protected static function addDynamicContentMetadata(ClassMetadataBuilder \$builder)
    {
        \$builder->createField(\x27dynamicContent\x27, \x27array\x27)
            ->columnName(\x27dynamic_content\x27)
            ->nullable()
            ->build();
    }

    /**
     * @return array
     */
    public function getDynamicContent()
    {
        return (empty(\$this->dynamicContent)) ? \$this->getDefaultDynamicContent() : \$this->dynamicContent;
    }

    /**
     * @return \$this
     */
    public function setDynamicContent(\$dynamicContent)
    {
        if (empty(\$dynamicContent)) {
            \$dynamicContent = \$this->getDefaultDynamicContent();
        }

        \$this->dynamicContent = \$dynamicContent;

        return \$this;
    }

    /**
     * @return array
     */
    public function getDefaultDynamicContent()
    {
        return self::\$defaultDynamicContent;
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
        return "@bundles/CoreBundle/Entity/DynamicContentEntityTrait.php";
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
        return new Source("", "@bundles/CoreBundle/Entity/DynamicContentEntityTrait.php", "/var/www/html/mautic/app/bundles/CoreBundle/Entity/DynamicContentEntityTrait.php");
    }
}
