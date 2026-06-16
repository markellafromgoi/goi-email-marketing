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

/* @bundles/CoreBundle/Form/Type/ConfigType.php */
class __TwigTemplate_4711530e2041df7687a62b50524bf8f3 extends Template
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

use Mautic\\CoreBundle\\Factory\\IpLookupFactory;
use Mautic\\CoreBundle\\Form\\DataTransformer\\ArrayLinebreakTransformer;
use Mautic\\CoreBundle\\Form\\DataTransformer\\ArrayStringTransformer;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\CoreBundle\\Helper\\LanguageHelper;
use Mautic\\CoreBundle\\IpLookup\\AbstractLookup;
use Mautic\\CoreBundle\\IpLookup\\IpLookupFormInterface;
use Mautic\\CoreBundle\\Shortener\\Shortener;
use Mautic\\PageBundle\\Form\\Type\\PageListType;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\HiddenType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\IntegerType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TimezoneType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\UrlType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Form\\FormEvent;
use Symfony\\Component\\Form\\FormEvents;
use Symfony\\Component\\Form\\FormInterface;
use Symfony\\Component\\Form\\FormView;
use Symfony\\Component\\Validator\\Constraints\\Callback;
use Symfony\\Component\\Validator\\Constraints\\GreaterThanOrEqual;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Component\\Validator\\Context\\ExecutionContextInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<mixed>
 */
class ConfigType extends AbstractType
{
    public function __construct(private TranslatorInterface \$translator, private LanguageHelper \$langHelper, private IpLookupFactory \$ipLookupFactory, private ?AbstractLookup \$ipLookup, private Shortener \$shortenerFactory, private CoreParametersHelper \$coreParametersHelper)
    {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->add(\x27last_shown_tab\x27, HiddenType::class);

        \$builder->add(
            \x27site_url\x27,
            UrlType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.site.url\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.site.url.tooltip\x27,
                ],
                \x27default_protocol\x27 => \x27https\x27,
                \x27constraints\x27      => [
                    new NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27webroot\x27,
            PageListType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.webroot\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27help\x27       => \x27mautic.core.config.form.webroot.help\x27,
                \x27attr\x27       => [
                    \x27class\x27            => \x27form-control\x27,
                    \x27tooltip\x27          => \x27mautic.core.config.form.webroot.tooltip\x27,
                    \x27data-placeholder\x27 => \$this->translator->trans(\x27mautic.core.config.form.webroot.dashboard\x27),
                ],
                \x27multiple\x27    => false,
                \x27placeholder\x27 => \x27\x27,
                \x27required\x27    => false,
            ]
        );

        \$builder->add(
            \x27404_page\x27,
            PageListType::class,
            [
                \x27label\x27         => \x27mautic.core.config.form.404_page\x27,
                \x27label_attr\x27    => [\x27class\x27 => \x27control-label\x27],
                \x27help\x27          => \x27mautic.core.config.form.404_page.help\x27,
                \x27attr\x27          => [
                    \x27class\x27            => \x27form-control\x27,
                    \x27tooltip\x27          => \x27mautic.core.config.form.404_page.tooltip\x27,
                ],
                \x27multiple\x27       => false,
                \x27placeholder\x27    => \x27\x27,
                \x27published_only\x27 => true,
            ]
        );

        \$builder->add(
            \x27cache_path\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.cache.path\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.cache.path.tooltip\x27,
                ],
                \x27constraints\x27 => [
                    new NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27log_path\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.log.path\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.log.path.tooltip\x27,
                ],
                \x27constraints\x27 => [
                    new NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27image_path\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.image.path\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.image.path.tooltip\x27,
                ],
                \x27constraints\x27 => [
                    new NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                    new Callback([\$this, \x27validateImagePath\x27]),
                ],
            ]
        );

        \$builder->add(
            \x27composer_updates\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.core.config.form.update.composer\x27,
                \x27data\x27  => (array_key_exists(\x27composer_updates\x27, \$options[\x27data\x27]) && !empty(\$options[\x27data\x27][\x27composer_updates\x27])),
                \x27attr\x27  => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.update.composer.tooltip\x27,
                ],
            ]
        );

        \$builder->add(
            \x27locale\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => \$this->langHelper->getLanguageChoices(),
                \x27label\x27             => \x27mautic.core.config.form.locale\x27,
                \x27required\x27          => false,
                \x27attr\x27              => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.locale.tooltip\x27,
                ],
                \x27help\x27              => \x27mautic.core.config.form.locale.help\x27,
                \x27placeholder\x27       => false,
            ]
        );

        \$arrayStringTransformer = new ArrayStringTransformer();
        \$builder->add(
            \$builder->create(
                \x27trusted_hosts\x27,
                TextType::class,
                [
                    \x27label\x27      => \x27mautic.core.config.form.trusted.hosts\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.core.config.form.trusted.hosts.tooltip\x27,
                    ],
                    \x27help\x27        => \x27mautic.core.config.form.trusted_hosts.help\x27,
                    \x27required\x27    => false,
                    \x27constraints\x27 => [
                        new Callback(static function (?array \$values, ExecutionContextInterface \$context): void {
                            if (null === \$values) {
                                return;
                            }

                            if ([] === \$values) {
                                return;
                            }

                            foreach (\$values as \$value) {
                                // Valid domain name. @see https://stackoverflow.com/questions/10306690/what-is-a-regular-expression-which-will-match-a-valid-domain-name-without-a-subd
                                if (0 !== preg_match(\x27/^(((?!-))(xn--|_)?[a-z0-9-]{0,61}[a-z0-9]{1,1}\\.)*(xn--)?([a-z0-9][a-z0-9\\-]{0,60}|[a-z0-9-]{1,30}\\.[a-z]{2,})\$/\x27, \$value)) {
                                    continue;
                                }

                                // Allowed characters are a-z, 0-9 and \"-\".
                                if (0 === preg_match(\x27/^[a-z0-9\\-.]+\$/i\x27, \$value)) {
                                    // Regexp given

                                    // In environments, which set the `error_reporting` to ALL the code need to be executed without warnings.
                                    \$regexpError = false;
                                    set_error_handler(static function (int \$errorNo, string \$errorString) use (&\$regexpError): bool {
                                        \$regexpError = str_contains(\$errorString, \x27preg_match\x27);

                                        return true;
                                    });

                                    // There is no way Mautic can validate rexep better than PCRE library.
                                    \$pregMatchResult = @preg_match(\x27/\x27.\$value.\x27/\x27, \x27\x27);

                                    restore_error_handler();

                                    if (false === \$pregMatchResult || \$regexpError) {
                                        \$context->buildViolation(\x27mautic.core.config.form.trusted_hosts.invalid.regexp\x27)->atPath(\x27trusted_hosts\x27)->addViolation();

                                        break;
                                    }
                                } else {
                                    \$context->buildViolation(\x27mautic.core.config.form.trusted_hosts.invalid.domain\x27)->atPath(\x27trusted_hosts\x27)->addViolation();

                                    break;
                                }
                            }
                        }),
                    ],
                ]
            )->addViewTransformer(\$arrayStringTransformer)
        );

        \$builder->add(
            \$builder->create(
                \x27trusted_proxies\x27,
                TextType::class,
                [
                    \x27label\x27      => \x27mautic.core.config.form.trusted.proxies\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.core.config.form.trusted.proxies.tooltip\x27,
                    ],
                    \x27required\x27 => false,
                ]
            )->addViewTransformer(\$arrayStringTransformer)
        );

        \$arrayLinebreakTransformer = new ArrayLinebreakTransformer();
        \$builder->add(
            \$builder->create(
                \x27do_not_track_ips\x27,
                TextareaType::class,
                [
                    \x27label\x27      => \x27mautic.core.config.form.do_not_track_ips\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.core.config.form.do_not_track_ips.tooltip\x27,
                        \x27rows\x27    => 8,
                    ],
                    \x27required\x27 => false,
                ]
            )->addViewTransformer(\$arrayLinebreakTransformer)
        );

        \$builder->add(
            \$builder->create(
                \x27do_not_track_bots\x27,
                TextareaType::class,
                [
                    \x27label\x27      => \x27mautic.core.config.form.do_not_track_bots\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27   => \x27form-control\x27,
                        \x27tooltip\x27 => \x27mautic.core.config.form.do_not_track_bots.tooltip\x27,
                        \x27rows\x27    => 8,
                    ],
                    \x27required\x27 => false,
                ]
            )->addViewTransformer(\$arrayLinebreakTransformer)
        );

        \$builder->add(
            \x27default_pagelimit\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => [
                    \x27mautic.core.pagination.5\x27   => 5,
                    \x27mautic.core.pagination.10\x27  => 10,
                    \x27mautic.core.pagination.15\x27  => 15,
                    \x27mautic.core.pagination.20\x27  => 20,
                    \x27mautic.core.pagination.25\x27  => 25,
                    \x27mautic.core.pagination.30\x27  => 30,
                    \x27mautic.core.pagination.50\x27  => 50,
                    \x27mautic.core.pagination.100\x27 => 100,
                ],
                \x27expanded\x27          => false,
                \x27multiple\x27          => false,
                \x27label\x27             => \x27mautic.core.config.form.default.pagelimit\x27,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27              => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.default.pagelimit.tooltip\x27,
                ],
                \x27required\x27          => false,
                \x27placeholder\x27       => false,
            ]
        );

        \$builder->add(
            \x27default_timezone\x27,
            TimezoneType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.default.timezone\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.default.timezone.tooltip\x27,
                ],
                \x27multiple\x27    => false,
                \x27placeholder\x27 => \x27mautic.user.user.form.defaulttimezone\x27,
                \x27required\x27    => false,
            ]
        );

        \$builder->add(
            \x27cached_data_timeout\x27,
            NumberType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.cached.data.timeout\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27          => \x27form-control\x27,
                    \x27tooltip\x27        => \x27mautic.core.config.form.cached.data.timeout.tooltip\x27,
                    \x27postaddon\x27      => \x27\x27,
                    \x27postaddon_text\x27 => \$this->translator->trans(\x27mautic.core.time.minutes\x27),
                ],
                \x27constraints\x27 => [
                    new NotBlank([
                        \x27message\x27 => \x27mautic.core.value.required\x27,
                    ]),
                    new GreaterThanOrEqual([
                        \x27value\x27 => 0,
                    ]),
                ],
            ]
        );

        \$builder->add(
            \x27date_format_full\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.date.format.full\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.date.format.full.tooltip\x27,
                ],
                \x27constraints\x27 => [
                    new NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27date_format_short\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.date.format.short\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.date.format.short.tooltip\x27,
                ],
                \x27constraints\x27 => [
                    new NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27date_format_dateonly\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.date.format.dateonly\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.date.format.dateonly.tooltip\x27,
                ],
                \x27constraints\x27 => [
                    new NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27date_format_timeonly\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.date.format.timeonly\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.date.format.timeonly.tooltip\x27,
                ],
                \x27constraints\x27 => [
                    new NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.value.required\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27default_daterange_filter\x27,
            ChoiceType::class,
            [
                \x27choices\x27 => [
                    \x27mautic.core.daterange.0days\x27                                                                 => \x27midnight\x27,
                    \x27mautic.core.daterange.1days\x27                                                                 => \x27-24 hours\x27,
                    \$this->translator->trans(\x27mautic.core.daterange.week\x27, [\x27%count%\x27 => 1])                      => \x27-1 week\x27,
                    \$this->translator->trans(\x27mautic.core.daterange.week\x27, [\x27%count%\x27 => 2])                      => \x27-2 weeks\x27,
                    \$this->translator->trans(\x27mautic.core.daterange.week\x27, [\x27%count%\x27 => 3])                      => \x27-3 weeks\x27,
                    \$this->translator->trans(\x27mautic.core.daterange.month\x27, [\x27%count%\x27 => 1])                     => \x27-1 month\x27,
                    \$this->translator->trans(\x27mautic.core.daterange.month\x27, [\x27%count%\x27 => 2])                     => \x27-2 months\x27,
                    \$this->translator->trans(\x27mautic.core.daterange.month\x27, [\x27%count%\x27 => 3])                     => \x27-3 months\x27,
                    \$this->translator->trans(\x27mautic.core.daterange.year\x27, [\x27%count%\x27 => 1])                      => \x27-1 year\x27,
                    \$this->translator->trans(\x27mautic.core.daterange.year\x27, [\x27%count%\x27 => 2])                      => \x27-2 years\x27,
                ],
                \x27expanded\x27          => false,
                \x27multiple\x27          => false,
                \x27label\x27             => \x27mautic.core.config.form.default.daterange_default\x27,
                \x27label_attr\x27        => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27              => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.default.daterange_default.tooltip\x27,
                ],
                \x27required\x27          => false,
                \x27placeholder\x27       => false,
            ]
        );

        \$builder->add(
            \x27ip_lookup_service\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => \$this->getIpServicesChoices(),
                \x27label\x27             => \x27mautic.core.config.form.ip.lookup.service\x27,
                \x27label_attr\x27        => [
                    \x27class\x27 => \x27control-label\x27,
                ],
                \x27help\x27              => \x27mautic.core.config.form.ip.lookup.service.help\x27,
                \x27required\x27          => false,
                \x27attr\x27              => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.core.config.form.ip.lookup.service.tooltip\x27,
                    \x27onchange\x27 => \x27Mautic.getIpLookupFormConfig()\x27,
                ],
            ]
        );

        \$builder->add(
            \x27ip_lookup_auth\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.ip.lookup.auth\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.ip.lookup.auth.tooltip\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27ip_lookup_create_organization\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.core.config.create.organization.from.ip.lookup\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.create.organization.from.ip.lookup.tooltip\x27,
                ],
                \x27data\x27     => isset(\$options[\x27data\x27][\x27ip_lookup_create_organization\x27]) && (bool) \$options[\x27data\x27][\x27ip_lookup_create_organization\x27],
                \x27required\x27 => false,
            ]
        );

        \$ipLookupFactory = \$this->ipLookupFactory;
        \$formModifier    = function (FormEvent \$event) use (\$ipLookupFactory): void {
            \$data = \$event->getData();
            \$form = \$event->getForm();

            \$ipServiceName = \$data[\x27ip_lookup_service\x27] ?? null;
            if (\$ipServiceName && \$lookupService = \$ipLookupFactory->getService(\$ipServiceName)) {
                if (\$lookupService instanceof IpLookupFormInterface && \$formType = \$lookupService->getConfigFormService()) {
                    \$form->add(
                        \x27ip_lookup_config\x27,
                        \$formType,
                        [
                            \x27label\x27             => false,
                            \x27ip_lookup_service\x27 => \$lookupService,
                        ]
                    );
                }
            }
        };

        \$builder->addEventListener(
            FormEvents::PRE_SET_DATA,
            function (FormEvent \$event) use (\$formModifier): void {
                \$formModifier(\$event);
            }
        );

        \$builder->addEventListener(
            FormEvents::PRE_SUBMIT,
            function (FormEvent \$event) use (\$formModifier): void {
                \$formModifier(\$event);
            }
        );

        \$builder->add(
            \x27update_stability\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => [
                    \x27mautic.core.config.update_stability.alpha\x27  => \x27alpha\x27,
                    \x27mautic.core.config.update_stability.beta\x27   => \x27beta\x27,
                    \x27mautic.core.config.update_stability.rc\x27     => \x27rc\x27,
                    \x27mautic.core.config.update_stability.stable\x27 => \x27stable\x27,
                ],
                \x27label\x27             => \x27mautic.core.config.form.update.stability\x27,
                \x27required\x27          => false,
                \x27attr\x27              => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.update.stability.tooltip\x27,
                ],
                \x27placeholder\x27       => false,
            ]
        );

        \$enabledServices = \$this->shortenerFactory->getEnabledServices();
        \$choices         = array_flip(array_map(fn (\$enabledService) => \$enabledService->getPublicName(), \$enabledServices));

        \$builder->add(
            Shortener::SHORTENER_SERVICE,
            ChoiceType::class,
            [
                \x27choices\x27           => \$choices,
                \x27label\x27             => \x27mautic.core.config.form.shortener\x27,
                \x27required\x27          => false,
                \x27attr\x27              => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.shortener.tooltip\x27,
                ],
            ]
        );

        \$builder->add(
            \x27shortener_email_enable\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.shortener.enable_email\x27,
                \x27data\x27       => (array_key_exists(\x27shortener_email_enable\x27, \$options[\x27data\x27]) && !empty(\$options[\x27data\x27][\x27shortener_email_enable\x27])),
                \x27attr\x27       => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27tooltip\x27      => \x27mautic.core.config.form.shortener.enable_email.tooltip\x27,
                ],
            ]
        );

        \$builder->add(
            \x27shortener_sms_enable\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.shortener.enable_sms\x27,
                \x27data\x27       => (array_key_exists(\x27shortener_sms_enable\x27, \$options[\x27data\x27]) && !empty(\$options[\x27data\x27][\x27shortener_sms_enable\x27])),
                \x27attr\x27       => [
                    \x27class\x27        => \x27form-control\x27,
                    \x27tooltip\x27      => \x27mautic.core.config.form.shortener.enable_sms.tooltip\x27,
                ],
            ]
        );
        \$builder->add(
            \x27max_entity_lock_time\x27,
            NumberType::class,
            [
                \x27label\x27      => \x27mautic.core.config.form.link.max_entity_lock_time\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27help\x27       => \x27mautic.core.config.form.link.max_entity_lock_time.help\x27,
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.link.max_entity_lock_time.tooltip\x27,
                ],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27transliterate_page_title\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.core.config.form.transliterate.page.title\x27,
                \x27data\x27  => (array_key_exists(\x27transliterate_page_title\x27, \$options[\x27data\x27]) && !empty(\$options[\x27data\x27][\x27transliterate_page_title\x27])),
                \x27attr\x27  => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.form.transliterate.page.title.tooltip\x27,
                ],
            ]
        );

        \$builder->add(
            \x27cors_restrict_domains\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.core.config.cors.restrict.domains\x27,
                \x27help\x27  => \x27mautic.core.config.cors.restrict.domains.help\x27,
                \x27data\x27  => (array_key_exists(\x27cors_restrict_domains\x27, \$options[\x27data\x27]) && !empty(\$options[\x27data\x27][\x27cors_restrict_domains\x27])),
                \x27attr\x27  => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.cors.restrict.domains.tooltip\x27,
                ],
            ]
        );

        \$arrayLinebreakTransformer = new ArrayLinebreakTransformer();
        \$builder->add(
            \$builder->create(
                \x27cors_valid_domains\x27,
                TextareaType::class,
                [
                    \x27label\x27      => \x27mautic.core.config.cors.valid.domains\x27,
                    \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                    \x27attr\x27       => [
                        \x27class\x27        => \x27form-control\x27,
                        \x27tooltip\x27      => \x27mautic.core.config.cors.valid.domains.tooltip\x27,
                        \x27data-show-on\x27 => \x27{\"config_coreconfig_cors_restrict_domains_1\":\"checked\"}\x27,
                    ],
                    \x27help\x27       => \x27mautic.core.config.form.cors_valid_domains.help\x27,
                ]
            )->addViewTransformer(\$arrayLinebreakTransformer)
        );

        if (\$this->coreParametersHelper->get(\x27validate_remote_domains\x27)) {
            \$builder->add(
                \$builder->create(
                    \x27allowed_remote_domains\x27,
                    TextareaType::class,
                    [
                        \x27label\x27      => \x27mautic.core.config.allowed.remote.domains\x27,
                        \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                        \x27attr\x27       => [
                            \x27class\x27   => \x27form-control\x27,
                            \x27tooltip\x27 => \x27mautic.core.config.allowed.remote.domains.tooltip\x27,
                            \x27rows\x27    => 8,
                        ],
                        \x27required\x27   => false,
                    ]
                )->addViewTransformer(\$arrayLinebreakTransformer)
            );
        }

        \$builder->add(
            \x27headers_sts\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.core.config.response.headers.sts\x27,
                \x27data\x27  => (array_key_exists(\x27headers_sts\x27, \$options[\x27data\x27]) && !empty(\$options[\x27data\x27][\x27headers_sts\x27])),
                \x27attr\x27  => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.core.config.response.headers.sts.tooltip\x27,
                ],
            ]
        );

        \$builder->add(
            \x27headers_sts_expire_time\x27,
            IntegerType::class,
            [
                \x27label\x27 => \x27mautic.core.config.response.headers.sts.expire_time\x27,
                \x27data\x27  => \$options[\x27data\x27][\x27headers_sts_expire_time\x27] ?? 60,
                \x27attr\x27  => [
                    \x27class\x27          => \x27form-control\x27,
                    \x27data-enable-on\x27 => \x27{\"config_coreconfig_headers_sts_1\":\"checked\"}\x27,
                    \x27min\x27            => 60,
                ],
            ]
        );

        \$builder->add(
            \x27headers_sts_subdomains\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.core.config.response.headers.sts.subdomains\x27,
                \x27data\x27  => (array_key_exists(\x27headers_sts_subdomains\x27, \$options[\x27data\x27]) && !empty(\$options[\x27data\x27][\x27headers_sts_subdomains\x27])),
                \x27attr\x27  => [
                    \x27class\x27          => \x27form-control\x27,
                    \x27tooltip\x27        => \x27mautic.core.config.response.headers.sts.subdomains.tooltip\x27,
                    \x27data-enable-on\x27 => \x27{\"config_coreconfig_headers_sts_1\":\"checked\"}\x27,
                ],
            ]
        );

        \$builder->add(
            \x27headers_sts_preload\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27 => \x27mautic.core.config.response.headers.sts.preload\x27,
                \x27data\x27  => (array_key_exists(\x27headers_sts_preload\x27, \$options[\x27data\x27]) && !empty(\$options[\x27data\x27][\x27headers_sts_preload\x27])),
                \x27attr\x27  => [
                    \x27class\x27          => \x27form-control\x27,
                    \x27tooltip\x27        => \x27mautic.core.config.response.headers.sts.preload.tooltip\x27,
                    \x27data-enable-on\x27 => \x27{\"config_coreconfig_headers_sts_1\":\"checked\"}\x27,
                ],
            ]
        );
    }

    // Validate \$value to check ../ and denied system folders
    public function validateImagePath(?string \$value, ExecutionContextInterface \$context): void
    {
        \$isValid = true;

        \$normalizedValue = str_replace([\x27/\x27, \x27\\\\\x27], DIRECTORY_SEPARATOR, \$value);

        if (
            empty(\$normalizedValue)
            || str_contains(\$normalizedValue, \x27..\x27)
            || str_contains(\$normalizedValue, \x27.\x27.DIRECTORY_SEPARATOR)
            || DIRECTORY_SEPARATOR === \$normalizedValue
        ) {
            \$isValid = false;
        }

        \$mediaFile = substr(\$value, 0, 6);

        if (\x27media/\x27 !== \$mediaFile) {
            \$isValid = false;
        }

        if (!is_dir(\$value)) {
            \$isValid = false;
        }

        if (!\$isValid) {
            \$context->buildViolation(\x27mautic.core.config.form.image.path.invalid\x27)->atPath(\x27image_path\x27)->addViolation();
        }
    }

    public function buildView(FormView \$view, FormInterface \$form, array \$options): void
    {
        \$view->vars[\x27ipLookupAttribution\x27] = (null !== \$this->ipLookup) ? \$this->ipLookup->getAttribution() : \x27\x27;
    }

    public function getBlockPrefix(): string
    {
        return \x27coreconfig\x27;
    }

    private function getIpServicesChoices(): array
    {
        \$choices          = [];
        \$ipLookupServices = \$this->coreParametersHelper->get(\x27ip_lookup_services\x27) ?? [];
        foreach (\$ipLookupServices as \$name => \$service) {
            \$choices[\$service[\x27display_name\x27]] = \$name;
        }

        ksort(\$choices, SORT_FLAG_CASE | SORT_NATURAL);

        return \$choices;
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
        return "@bundles/CoreBundle/Form/Type/ConfigType.php";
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
        return new Source("", "@bundles/CoreBundle/Form/Type/ConfigType.php", "/var/www/html/mautic/app/bundles/CoreBundle/Form/Type/ConfigType.php");
    }
}
