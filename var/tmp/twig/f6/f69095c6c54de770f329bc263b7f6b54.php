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

/* @bundles/CoreBundle/Twig/Helper/AnalyticsHelper.php */
class __TwigTemplate_4c7f57454b8800bf9cbac424ba16f6a5 extends Template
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

namespace Mautic\\CoreBundle\\Twig\\Helper;

use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;

final class AnalyticsHelper
{
    private string \$code;

    public function __construct(CoreParametersHelper \$parametersHelper)
    {
        \$this->code = htmlspecialchars_decode((string) \$parametersHelper->get(\x27google_analytics\x27));
    }

    public function getCode(): string
    {
        return \$this->code;
    }

    /**
     * @param string \$content
     */
    public function addCode(\$content): string
    {
        // Add analytics
        \$analytics = \$this->getCode();

        // Check for html doc
        if (!str_contains(\$content, \x27<html\x27)) {
            \$content = \"<html>\\n<head>{\$analytics}</head>\\n<body>{\$content}</body>\\n</html>\";
        } elseif (!str_contains(\$content, \x27<head>\x27)) {
            \$content = str_replace(\x27<html>\x27, \"<html>\\n<head>\\n{\$analytics}\\n</head>\", \$content);
        } elseif (!empty(\$analytics)) {
            \$content = str_replace(\x27</head>\x27, \$analytics.\"\\n</head>\", \$content);
        }

        return \$content;
    }

    public function getName(): string
    {
        return \x27analytics\x27;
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
        return "@bundles/CoreBundle/Twig/Helper/AnalyticsHelper.php";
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
        return new Source("", "@bundles/CoreBundle/Twig/Helper/AnalyticsHelper.php", "/var/www/html/mautic/app/bundles/CoreBundle/Twig/Helper/AnalyticsHelper.php");
    }
}
