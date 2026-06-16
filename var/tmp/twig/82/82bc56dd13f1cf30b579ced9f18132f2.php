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

/* @bundles/EmailBundle/Form/Type/BatchCategoryType.php */
class __TwigTemplate_de36f4028549de269aaaa931be89be55 extends Template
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

namespace Mautic\\EmailBundle\\Form\\Type;

use Doctrine\\DBAL\\ArrayParameterType;
use Doctrine\\ORM\\QueryBuilder;
use Mautic\\CategoryBundle\\Entity\\Category;
use Mautic\\CategoryBundle\\Entity\\CategoryRepository;
use Mautic\\CoreBundle\\Form\\Type\\FormButtonsType;
use Symfony\\Bridge\\Doctrine\\Form\\Type\\EntityType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\FormBuilderInterface;

/**
 * @extends AbstractType<mixed>
 */
class BatchCategoryType extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(
            \x27newCategory\x27,
            EntityType::class,
            [
                \x27class\x27         => Category::class,
                \x27choice_label\x27  => \x27title\x27,
                \x27required\x27      => true,
                \x27label_attr\x27    => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27          => [\x27class\x27 => \x27form-control\x27],
                \x27query_builder\x27 => function (CategoryRepository \$cr): QueryBuilder {
                    \$qb =\$cr->createQueryBuilder(\x27c\x27);

                    return \$qb->orderBy(\x27c.title\x27, \x27ASC\x27)
                        ->where(\$qb->expr()->in(\x27c.bundle\x27, \x27:bundles\x27))
                        ->setParameter(\x27bundles\x27, [\x27email\x27, \x27global\x27], ArrayParameterType::INTEGER);
                },
            ]
        );

        \$builder->add(\x27ids\x27, HiddenType::class);

        \$builder->add(
            \x27buttons\x27,
            FormButtonsType::class,
            [
                \x27apply_text\x27     => false,
                \x27save_text\x27      => \x27mautic.core.form.save\x27,
                \x27cancel_onclick\x27 => \x27javascript:void(0);\x27,
                \x27cancel_attr\x27    => [
                    \x27data-dismiss\x27 => \x27modal\x27,
                ],
            ]
        );

        if (!empty(\$options[\x27action\x27])) {
            \$builder->setAction(\$options[\x27action\x27]);
        }
    }

    public function getBlockPrefix(): string
    {
        return \x27email_batch\x27;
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
        return "@bundles/EmailBundle/Form/Type/BatchCategoryType.php";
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
        return new Source("", "@bundles/EmailBundle/Form/Type/BatchCategoryType.php", "/var/www/html/mautic/app/bundles/EmailBundle/Form/Type/BatchCategoryType.php");
    }
}
