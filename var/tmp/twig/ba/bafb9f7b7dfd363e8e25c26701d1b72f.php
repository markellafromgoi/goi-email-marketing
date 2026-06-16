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

/* @bundles/FormBundle/Helper/PropertiesAccessor.php */
class __TwigTemplate_4efefb111816fa3adf5fdba7a1fbae60 extends Template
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

namespace Mautic\\FormBundle\\Helper;

use Mautic\\FormBundle\\Model\\FormModel;

class PropertiesAccessor
{
    public function __construct(
        private FormModel \$formModel,
    ) {
    }

    /**
     * @param mixed[] \$field
     *
     * @return mixed[]
     */
    public function getProperties(array \$field)
    {
        \$hasContactFieldMapped = !empty(\$field[\x27mappedField\x27]) && !empty(\$field[\x27mappedObject\x27]) && \x27contact\x27 === \$field[\x27mappedObject\x27];
        if (\x27country\x27 === \$field[\x27type\x27] || (\$hasContactFieldMapped && !empty(\$field[\x27properties\x27][\x27syncList\x27]))) {
            return \$this->formModel->getContactFieldPropertiesList((string) \$field[\x27mappedField\x27]);
        } elseif (!empty(\$field[\x27properties\x27])) {
            return \$this->getOptionsListFromProperties(\$field[\x27properties\x27]);
        }

        return [];
    }

    /**
     * @param string|mixed[] \$options
     *
     * @return string[]
     */
    public function getChoices(\$options): array
    {
        \$choices = [];

        if (is_array(\$options) && !isset(\$options[0][\x27value\x27])) {
            return array_flip(\$options);
        }

        if (!is_array(\$options)) {
            \$options = explode(\x27|\x27, (string) \$options);
        }

        foreach (\$options as \$option) {
            if (is_array(\$option)) {
                if (isset(\$option[\x27label\x27]) && isset(\$option[\x27alias\x27])) {
                    \$choices[\$option[\x27label\x27]] = \$option[\x27alias\x27];
                } elseif (isset(\$option[\x27label\x27]) && isset(\$option[\x27value\x27])) {
                    \$choices[\$option[\x27label\x27]] = \$option[\x27value\x27];
                } else {
                    foreach (\$option as \$opt) {
                        \$choices[\$opt] = \$opt;
                    }
                }
            } else {
                \$choices[\$option] = \$option;
            }
        }

        return \$choices;
    }

    /**
     * @param array<string,mixed> \$properties
     *
     * @return mixed[]
     */
    private function getOptionsListFromProperties(array \$properties)
    {
        if (!empty(\$properties[\x27list\x27][\x27list\x27])) {
            return \$properties[\x27list\x27][\x27list\x27];
        } elseif (!empty(\$properties[\x27optionlist\x27][\x27list\x27])) {
            return \$properties[\x27optionlist\x27][\x27list\x27];
        }

        return [];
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
        return "@bundles/FormBundle/Helper/PropertiesAccessor.php";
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
        return new Source("", "@bundles/FormBundle/Helper/PropertiesAccessor.php", "/var/www/html/mautic/app/bundles/FormBundle/Helper/PropertiesAccessor.php");
    }
}
