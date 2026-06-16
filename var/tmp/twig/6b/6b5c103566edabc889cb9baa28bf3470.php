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

/* @bundles/ChannelBundle/Form/Type/MessageListType.php */
class __TwigTemplate_fb6cd51cb9a934302e36c1c64f4a09fa extends Template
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

namespace Mautic\\ChannelBundle\\Form\\Type;

use Mautic\\CoreBundle\\Form\\Type\\EntityLookupType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\OptionsResolver\\Options;
use Symfony\\Component\\OptionsResolver\\OptionsResolver;

/**
 * @extends AbstractType<mixed>
 */
class MessageListType extends AbstractType
{
    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults(
            [
                \x27required\x27           => false,
                \x27modal_route\x27        => \x27mautic_message_action\x27,
                \x27model\x27              => \x27channel.message\x27,
                \x27multiple\x27           => true,
                \x27ajax_lookup_action\x27 => function (Options \$options): string {
                    \$query = [
                        \x27is_published\x27 => \$options[\x27is_published\x27],
                    ];

                    return \x27channel:getLookupChoiceList&\x27.http_build_query(\$query);
                },
                \x27model_lookup_method\x27 => \x27getLookupResults\x27,
                \x27lookup_arguments\x27    => fn (Options \$options): array => [
                    \x27type\x27    => \x27channel.message\x27,
                    \x27filter\x27  => \x27\$data\x27,
                    \x27limit\x27   => 0,
                    \x27start\x27   => 0,
                    \x27options\x27 => [
                        \x27is_published\x27 => \$options[\x27is_published\x27],
                    ],
                ],
                \x27is_published\x27 => true,
            ]
        );
    }

    public function getParent(): ?string
    {
        return EntityLookupType::class;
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
        return "@bundles/ChannelBundle/Form/Type/MessageListType.php";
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
        return new Source("", "@bundles/ChannelBundle/Form/Type/MessageListType.php", "/var/www/html/mautic/app/bundles/ChannelBundle/Form/Type/MessageListType.php");
    }
}
