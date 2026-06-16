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

/* @bundles/PageBundle/Form/Type/RedirectListType.php */
class __TwigTemplate_c7d77d9d650fb8189a223e3872c5651e extends Template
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

namespace Mautic\\PageBundle\\Form\\Type;

use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\HttpFoundation\\Response;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<array<mixed>>
 */
class RedirectListType extends AbstractType
{
    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$choices = [
            \x27mautic.page.form.redirecttype.permanent\x27     => Response::HTTP_MOVED_PERMANENTLY,
            \x27mautic.page.form.redirecttype.temporary\x27     => Response::HTTP_FOUND,
            \x27mautic.page.form.redirecttype.303_temporary\x27 => Response::HTTP_SEE_OTHER,
            \x27mautic.page.form.redirecttype.307_temporary\x27 => Response::HTTP_TEMPORARY_REDIRECT,
            \x27mautic.page.form.redirecttype.308_permanent\x27 => Response::HTTP_PERMANENTLY_REDIRECT,
        ];

        \$resolver->setDefaults([
            \x27choices\x27     => \$choices,
            \x27expanded\x27    => false,
            \x27multiple\x27    => false,
            \x27label\x27       => \x27mautic.page.form.redirecttype\x27,
            \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
            \x27placeholder\x27 => false,
            \x27required\x27    => false,
            \x27attr\x27        => [\x27class\x27 => \x27form-control\x27],
            \x27feature\x27     => \x27all\x27,
        ]);

        \$resolver->setDefined([\x27feature\x27]);
    }

    public function getParent(): ?string
    {
        return ChoiceType::class;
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
        return "@bundles/PageBundle/Form/Type/RedirectListType.php";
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
        return new Source("", "@bundles/PageBundle/Form/Type/RedirectListType.php", "/var/www/html/mautic/app/bundles/PageBundle/Form/Type/RedirectListType.php");
    }
}
