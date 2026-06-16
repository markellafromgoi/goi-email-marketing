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

/* @bundles/CoreBundle/Form/Type/PropertiesTrait.php */
class __TwigTemplate_83ad0297ca978174b44d6a643eeeddf1 extends Template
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

namespace Mautic\\CoreBundle\\Form\\Type;

use Symfony\\Component\\Form\\Form;
use Symfony\\Component\\Form\\FormBuilderInterface;

trait PropertiesTrait
{
    /**
     * @param FormBuilderInterface|Form \$builder
     */
    protected function addPropertiesType(\$builder, array \$options, array &\$masks)
    {
        \$properties = null;
        if (!empty(\$options[\x27data\x27])) {
            if (is_array(\$options[\x27data\x27])) {
                \$properties = (!empty(\$options[\x27data\x27][\x27properties\x27])) ? \$options[\x27data\x27][\x27properties\x27] : null;

                // Merge the parent data over so the child forms could use them
                if (is_array(\$properties)) {
                    \$properties = array_merge(\$options[\x27data\x27], \$properties);
                }
            } elseif (is_object(\$options[\x27data\x27]) && method_exists(\$options[\x27data\x27], \x27getProperties\x27)) {
                \$properties = \$options[\x27data\x27]->getProperties();
            }
        }

        \$formTypeOptions = [
            \x27label\x27 => false,
            \x27data\x27  => \$properties,
        ];
        if (isset(\$options[\x27settings\x27][\x27formTypeCleanMasks\x27])) {
            \$masks[\x27properties\x27] = \$options[\x27settings\x27][\x27formTypeCleanMasks\x27];
        }
        if (!empty(\$options[\x27settings\x27][\x27formTypeOptions\x27])) {
            \$formTypeOptions = array_merge(\$formTypeOptions, \$options[\x27settings\x27][\x27formTypeOptions\x27]);
        }

        \$builder->add(\x27properties\x27, \$options[\x27settings\x27][\x27formType\x27], \$formTypeOptions);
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
        return "@bundles/CoreBundle/Form/Type/PropertiesTrait.php";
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
        return new Source("", "@bundles/CoreBundle/Form/Type/PropertiesTrait.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/Type/PropertiesTrait.php");
    }
}
