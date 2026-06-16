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

/* @bundles/CoreBundle/DependencyInjection/Compiler/ServicePass.php */
class __TwigTemplate_aef79fbea1aa83292fcfd5f6ee494c71 extends Template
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

namespace Mautic\\CoreBundle\\DependencyInjection\\Compiler;

use Symfony\\Component\\DependencyInjection\\Alias;
use Symfony\\Component\\DependencyInjection\\Compiler\\CompilerPassInterface;
use Symfony\\Component\\DependencyInjection\\ContainerBuilder;
use Symfony\\Component\\DependencyInjection\\Definition;
use Symfony\\Component\\DependencyInjection\\Exception\\InvalidArgumentException;
use Symfony\\Component\\DependencyInjection\\Reference;
use Symfony\\Component\\ExpressionLanguage\\Expression;

final class ServicePass implements CompilerPassInterface
{
    public function process(ContainerBuilder \$container): void
    {
        \$bundles = array_merge(\$container->getParameter(\x27mautic.bundles\x27), \$container->getParameter(\x27mautic.plugin.bundles\x27));

        // Store menu renderer options to create unique renderering classes per menu
        // since KNP menus doesn\x27t seem to support a Renderer factory
        \$menus = [];

        // Keep track of names used to prevent overwriting any and thus losing functionality
        \$serviceNames = [];

        foreach (\$bundles as \$bundle) {
            if (!empty(\$bundle[\x27config\x27][\x27services\x27])) {
                \$config = \$bundle[\x27config\x27][\x27services\x27];
                foreach (\$config as \$type => \$services) {
                    switch (\$type) {
                        case \x27events\x27:
                            \$defaultTag = \x27kernel.event_subscriber\x27;
                            break;
                        case \x27forms\x27:
                            \$defaultTag = \x27form.type\x27;
                            break;
                        case \x27helpers\x27:
                            \$defaultTag = \x27twig.helper\x27;
                            break;
                        case \x27menus\x27:
                            \$defaultTag = \x27knp_menu.menu\x27;
                            break;
                        case \x27models\x27:
                            \$defaultTag = \x27mautic.model\x27;
                            @trigger_error(\x27Setting \"models\" in config is deprecated. Convert to using autowiring.\x27, E_USER_DEPRECATED);
                            break;
                        case \x27permissions\x27:
                            \$defaultTag = \x27mautic.permissions\x27;
                            break;
                        case \x27integrations\x27:
                            \$defaultTag = \x27mautic.integration\x27;
                            break;
                        case \x27controllers\x27:
                            \$defaultTag = \x27controller.service_arguments\x27;
                            break;
                        default:
                            \$defaultTag = false;
                            break;
                    }

                    foreach (\$services as \$name => \$details) {
                        if (isset(\$serviceNames[\$name])) {
                            throw new \\InvalidArgumentException(\"\$name is already registered\");
                        }
                        \$serviceNames[\$name] = true;

                        if (!is_array(\$details)) {
                            // Set parameter
                            \$container->setParameter(\$name, \$details);
                            continue;
                        }

                        // Setup default menu details
                        if (\x27menus\x27 == \$type) {
                            \$details = array_merge(
                                [
                                    \x27class\x27   => \\Knp\\Menu\\MenuItem::class,
                                    \x27factory\x27 => [\x27@mautic.menu.builder\x27, \$details[\x27alias\x27].\x27Menu\x27],
                                ],
                                \$details
                            );

                            \$menus[\$details[\x27alias\x27]] = \$details[\x27options\x27] ?? [];
                        }

                        // Set service alias
                        \$alias = new Alias(\$name);
                        \$alias->setPublic(true);
                        if (isset(\$details[\x27serviceAlias\x27])) {
                            // Fix escaped sprintf placeholders
                            \$details[\x27serviceAlias\x27] = str_replace(\x27%%\x27, \x27%\x27, \$details[\x27serviceAlias\x27]);
                            \$container->setAlias(sprintf(\$details[\x27serviceAlias\x27], \$name), \$alias);
                        } elseif (isset(\$details[\x27serviceAliases\x27])) {
                            foreach (\$details[\x27serviceAliases\x27] as \$aliasName) {
                                \$aliasName = str_replace(\x27%%\x27, \x27%\x27, \$aliasName);
                                \$container->setAlias(sprintf(\$aliasName, \$name), \$alias);
                            }
                        }
                        // Symfony 4 is requiring the classname for some auto-wired services (controllers)
                        if (\$name !== \$details[\x27class\x27]) {
                            \$container->setAlias(\$details[\x27class\x27], \$alias);
                        }

                        // Generate definition arguments
                        \$definitionArguments = [];
                        if (!isset(\$details[\x27arguments\x27])) {
                            \$details[\x27arguments\x27] = [];
                        } elseif (!is_array(\$details[\x27arguments\x27])) {
                            \$details[\x27arguments\x27] = [\$details[\x27arguments\x27]];
                        }

                        foreach (\$details[\x27arguments\x27] as \$argument) {
                            \$this->processArgument(\$argument, \$container, \$definitionArguments);
                        }

                        if (\$container->hasDefinition(\$details[\x27class\x27])) {
                            \$definition = \$container->getDefinition(\$details[\x27class\x27]);

                            if (\$definitionArguments) {
                                \$definition->setArguments(\$definitionArguments);
                            }
                        } else {
                            \$definition = new Definition(\$details[\x27class\x27], \$definitionArguments);
                            \$container->setDefinition(\$name, \$definition);
                        }

                        if (!\$container->hasDefinition(\$name) && !\$container->hasAlias(\$name) && \$name !== \$details[\x27class\x27]) {
                            \$container->setAlias(\$name, new Alias(\$details[\x27class\x27], true));
                        }

                        // Generate tag and tag arguments
                        if (isset(\$details[\x27tags\x27])) {
                            \$tagArguments = (!empty(\$details[\x27tagArguments\x27])) ? \$details[\x27tagArguments\x27] : [];
                            foreach (\$details[\x27tags\x27] as \$k => \$tag) {
                                if (!isset(\$tagArguments[\$k])) {
                                    \$tagArguments[\$k] = [];
                                }

                                if (!empty(\$details[\x27alias\x27])) {
                                    \$tagArguments[\$k][\x27alias\x27] = \$details[\x27alias\x27];
                                }

                                \$definition->addTag(\$tag, \$tagArguments[\$k]);
                            }
                        } else {
                            \$tag          = (!empty(\$details[\x27tag\x27])) ? \$details[\x27tag\x27] : \$defaultTag;
                            \$tagArguments = (!empty(\$details[\x27tagArguments\x27])) ? \$details[\x27tagArguments\x27] : [];

                            if (!empty(\$tag)) {
                                if (!empty(\$details[\x27alias\x27])) {
                                    \$tagArguments[\x27alias\x27] = \$details[\x27alias\x27];
                                }

                                \$definition->addTag(\$tag, \$tagArguments);
                            }

                            if (\x27events\x27 == \$type) {
                                \$definition->addTag(\x27mautic.event_subscriber\x27);
                            }
                        }

                        // Default to a public service
                        \$public = \$details[\x27public\x27] ?? true;
                        \$definition->setPublic(\$public);

                        // Set lazy service
                        if (!empty(\$details[\x27lazy\x27])) {
                            \$definition->setLazy(\$details[\x27lazy\x27]);
                        }

                        // Set synthetic service
                        if (!empty(\$details[\x27synthetic\x27])) {
                            \$definition->setSynthetic(\$details[\x27synthetic\x27]);
                        }

                        // Set abstract service
                        if (!empty(\$details[\x27abstract\x27])) {
                            \$definition->setAbstract(\$details[\x27abstract\x27]);
                        }

                        // Set include file
                        if (!empty(\$details[\x27file\x27])) {
                            \$definition->setFile(\$details[\x27file\x27]);
                        }

                        // Set service configurator
                        if (!empty(\$details[\x27configurator\x27])) {
                            \$definition->setConfigurator(\$details[\x27configurator\x27]);
                        }

                        // Set factory - Preferred API since Symfony 2.6
                        if (!empty(\$details[\x27factory\x27])) {
                            \$factory = \$details[\x27factory\x27];

                            /*
                             * Standardize to an array then convert a service to a Reference if needed
                             *
                             * This supports three syntaxes:
                             *
                             * 1) @service::method or Class::method
                             * 2) array(\x27@service\x27, \x27method\x27) or array(\x27Class\x27, \x27method\x27)
                             * 3) \"Unknown\" - Just pass it to the definition
                             *
                             * Services must always be prefaced with an @ symbol (similar to \"normal\" config files)
                             */
                            if (is_string(\$factory) && str_contains(\$factory, \x27::\x27)) {
                                \$factory = explode(\x27::\x27, \$factory, 2);
                            }

                            // Check if the first item in the factory array is a service and if so fetch its reference
                            if (is_array(\$factory) && str_starts_with(\$factory[0], \x27@\x27)) {
                                // Exclude the leading @ character in the service ID
                                \$factory[0] = new Reference(substr(\$factory[0], 1));
                            }

                            \$definition->setFactory(\$factory);
                        }

                        // Set method calls
                        if (!empty(\$details[\x27methodCalls\x27])) {
                            foreach (\$details[\x27methodCalls\x27] as \$method => \$methodArguments) {
                                \$methodCallArguments = [];
                                foreach (\$methodArguments as \$argument) {
                                    \$this->processArgument(\$argument, \$container, \$methodCallArguments);
                                }

                                \$definition->addMethodCall(\$method, \$methodCallArguments);
                            }
                        }

                        // Set deprecated service
                        if (!empty(\$details[\x27decoratedService\x27])) {
                            // This should be an array and the first parameter cannot be empty
                            if (!is_array(\$details[\x27decoratedService\x27])) {
                                throw new InvalidArgumentException(\x27The \"decoratedService\" definition must be an array.\x27);
                            }

                            // The second parameter of setDecoratedService is optional, check if there is a second key in the array
                            \$secondParam = !empty(\$details[\x27decoratedService\x27][1]) ? \$details[\x27decoratedService\x27][1] : null;

                            \$definition->setDecoratedService(\$details[\x27decoratedService\x27][0], \$secondParam);
                        }

                        unset(\$definition);
                    }
                }
            }
        }

        foreach (\$menus as \$alias => \$options) {
            \$container->setDefinition(\x27mautic.menu_renderer.\x27.\$alias, new Definition(
                \\Mautic\\CoreBundle\\Menu\\MenuRenderer::class,
                [
                    new Reference(\x27knp_menu.matcher\x27),
                    new Reference(\x27twig\x27),
                    \$options,
                ]
            ))
                ->addTag(\x27knp_menu.renderer\x27,
                    [
                        \x27alias\x27 => \$alias,
                    ]
                );
        }

        unset(\$bundles);
    }

    /**
     * @param mixed   \$argument
     * @param mixed[] \$definitionArguments
     */
    private function processArgument(\$argument, ContainerBuilder \$container, &\$definitionArguments): void
    {
        if (\x27\x27 === \$argument) {
            // To be added during compilation
            \$definitionArguments[] = \x27\x27;
        } elseif (is_array(\$argument) || is_object(\$argument)) {
            foreach (\$argument as &\$v) {
                if (str_starts_with(\$v, \x27%\x27)) {
                    \$v = str_replace(\x27%%\x27, \x27%\x27, \$v);
                    \$v = \$container->getParameter(substr(\$v, 1, -1));
                }
            }
            \$definitionArguments[] = \$argument;
        } elseif (str_starts_with(\$argument, \x27%\x27)) {
            // Parameter
            \$argument              = str_replace(\x27%%\x27, \x27%\x27, \$argument);
            \$definitionArguments[] = \$container->getParameter(substr(\$argument, 1, -1));
        } elseif (is_bool(\$argument) || str_contains(\$argument, \x27\\\\\x27)) {
            // Parameter or Class
            \$definitionArguments[] = \$argument;
        } elseif (str_starts_with(\$argument, \x27\"\x27)) {
            // String
            \$definitionArguments[] = substr(\$argument, 1, -1);
        } elseif (str_starts_with(\$argument, \x27@=\x27)) {
            // Expression
            \$argument              = substr(\$argument, 2);
            \$definitionArguments[] = new Expression(\$argument);
        } elseif (str_starts_with(\$argument, \x27@\x27)) {
            // Service
            \$argument              = substr(\$argument, 1);
            \$definitionArguments[] = new Reference(\$argument);
        } else {
            // Reference
            \$definitionArguments[] = new Reference(\$argument);
        }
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
        return "@bundles/CoreBundle/DependencyInjection/Compiler/ServicePass.php";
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
        return new Source("", "@bundles/CoreBundle/DependencyInjection/Compiler/ServicePass.php", "/var/www/html/mautic/app/bundles/CoreBundle/DependencyInjection/Compiler/ServicePass.php");
    }
}
