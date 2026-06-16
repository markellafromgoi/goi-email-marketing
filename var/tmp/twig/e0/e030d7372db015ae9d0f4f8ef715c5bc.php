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

/* @bundles/EmailBundle/Form/Type/ConfigType.php */
class __TwigTemplate_ac521d6df2c5ee677ad4df2b263ca4f7 extends Template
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

use Mautic\\ConfigBundle\\Form\\Type\\DsnType;
use Mautic\\CoreBundle\\Form\\EventListener\\CleanFormSubscriber;
use Mautic\\CoreBundle\\Form\\Type\\SortableListType;
use Mautic\\CoreBundle\\Form\\Type\\YesNoButtonGroupType;
use Mautic\\EmailBundle\\Validator\\Dsn;
use Symfony\\Component\\Form\\AbstractType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\ChoiceType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\NumberType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextareaType;
use Symfony\\Component\\Form\\Extension\\Core\\Type\\TextType;
use Symfony\\Component\\Form\\FormBuilderInterface;
use Symfony\\Component\\Validator\\Constraints\\Email;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

/**
 * @extends AbstractType<mixed>
 */
class ConfigType extends AbstractType
{
    public const MINIFY_EMAIL_HTML = \x27minify_email_html\x27;

    public function __construct(
        private TranslatorInterface \$translator,
    ) {
    }

    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder->addEventSubscriber(
            new CleanFormSubscriber(
                [
                    \x27mailer_from_email\x27      => \x27email\x27,
                    \x27mailer_return_path\x27     => \x27email\x27,
                    \x27default_signature_text\x27 => \x27html\x27,
                    \x27unsubscribe_text\x27       => \x27html\x27,
                    \x27unsubscribe_message\x27    => \x27html\x27,
                    \x27resubscribe_message\x27    => \x27html\x27,
                    \x27webview_text\x27           => \x27html\x27,
                    // Encode special chars to keep congruent with Email entity custom headers
                    \x27mailer_custom_headers\x27  => \x27clean\x27,
                ]
            )
        );

        \$builder->add(
            \x27unsubscribe_text\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.email.config.unsubscribe_text\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.unsubscribe_text.tooltip\x27,
                ],
                \x27required\x27   => false,
                \x27data\x27       => (array_key_exists(\x27unsubscribe_text\x27, \$options[\x27data\x27]) && !empty(\$options[\x27data\x27][\x27unsubscribe_text\x27]))
                    ? \$options[\x27data\x27][\x27unsubscribe_text\x27]
                    : \$this->translator->trans(
                        \x27mautic.email.unsubscribe.text\x27,
                        [\x27%link%\x27 => \x27|URL|\x27]
                    ),
            ]
        );

        \$builder->add(
            \x27webview_text\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.email.config.webview_text\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.webview_text.tooltip\x27,
                ],
                \x27required\x27   => false,
                \x27data\x27       => (array_key_exists(\x27webview_text\x27, \$options[\x27data\x27]) && !empty(\$options[\x27data\x27][\x27webview_text\x27]))
                    ? \$options[\x27data\x27][\x27webview_text\x27]
                    : \$this->translator->trans(
                        \x27mautic.email.webview.text\x27,
                        [\x27%link%\x27 => \x27|URL|\x27]
                    ),
            ]
        );

        \$builder->add(
            \x27unsubscribe_message\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.email.config.unsubscribe_message\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.unsubscribe_message.tooltip\x27,
                ],
                \x27required\x27   => false,
                \x27data\x27       => (array_key_exists(\x27unsubscribe_message\x27, \$options[\x27data\x27]) && !empty(\$options[\x27data\x27][\x27unsubscribe_message\x27]))
                    ? \$options[\x27data\x27][\x27unsubscribe_message\x27]
                    : \$this->translator->trans(
                        \x27mautic.email.unsubscribed.success\x27,
                        [
                            \x27%resubscribeUrl%\x27 => \x27|URL|\x27,
                            \x27%email%\x27          => \x27|EMAIL|\x27,
                        ]
                    ),
            ]
        );

        \$builder->add(
            \x27resubscribe_message\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.email.config.resubscribe_message\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.resubscribe_message.tooltip\x27,
                ],
                \x27required\x27   => false,
                \x27data\x27       => (array_key_exists(\x27resubscribe_message\x27, \$options[\x27data\x27]) && !empty(\$options[\x27data\x27][\x27resubscribe_message\x27]))
                    ? \$options[\x27data\x27][\x27resubscribe_message\x27]
                    : \$this->translator->trans(
                        \x27mautic.email.resubscribed.success\x27,
                        [
                            \x27%unsubscribeUrl%\x27 => \x27|URL|\x27,
                            \x27%email%\x27          => \x27|EMAIL|\x27,
                        ]
                    ),
            ]
        );

        \$builder->add(
            \x27default_signature_text\x27,
            TextareaType::class,
            [
                \x27label\x27      => \x27mautic.email.config.default_signature_text\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.default_signature_text.tooltip\x27,
                ],
                \x27required\x27   => false,
                \x27data\x27       => (!empty(\$options[\x27data\x27][\x27default_signature_text\x27]))
                    ? \$options[\x27data\x27][\x27default_signature_text\x27]
                    : \$this->translator->trans(
                        \x27mautic.email.default.signature\x27,
                        [
                            \x27%from_name%\x27 => \x27|FROM_NAME|\x27,
                        ]
                    ),
            ]
        );

        \$builder->add(
            \x27mailer_from_name\x27,
            TextType::class,
            [
                \x27label\x27       => \x27mautic.email.config.mailer.from.name\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.email.config.mailer.from.name.tooltip\x27,
                    \x27onchange\x27 => \x27Mautic.disableSendTestEmailButton(this)\x27,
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
            \x27mailer_from_email\x27,
            TextType::class,
            [
                \x27label\x27       => \x27mautic.email.config.mailer.from.email\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.email.config.mailer.from.email.tooltip\x27,
                    \x27onchange\x27 => \x27Mautic.disableSendTestEmailButton(this)\x27,
                ],
                \x27constraints\x27 => [
                    new NotBlank(
                        [
                            \x27message\x27 => \x27mautic.core.email.required\x27,
                        ]
                    ),
                    new Email(
                        [
                            \x27message\x27 => \x27mautic.core.email.required\x27,
                            \x27mode\x27    => Email::VALIDATION_MODE_HTML5,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27mailer_reply_to_email\x27,
            TextType::class,
            [
                \x27label\x27       => \x27mautic.email.reply_to_email\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.email.reply_to_email.tooltip\x27,
                    \x27onchange\x27 => \x27Mautic.disableSendTestEmailButton(this)\x27,
                ],
                \x27required\x27    => false,
                \x27constraints\x27 => [
                    new Email(
                        [
                            \x27message\x27 => \x27mautic.core.email.required\x27,
                            \x27mode\x27    => Email::VALIDATION_MODE_HTML5,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27mailer_reply_to_email\x27,
            TextType::class,
            [
                \x27label\x27       => \x27mautic.email.reply_to_email\x27,
                \x27label_attr\x27  => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27        => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.email.reply_to_email.tooltip\x27,
                    \x27onchange\x27 => \x27Mautic.disableSendTestEmailButton(this)\x27,
                ],
                \x27required\x27    => false,
                \x27constraints\x27 => [
                    new Email(
                        [
                            \x27message\x27 => \x27mautic.core.email.required\x27,
                        ]
                    ),
                ],
            ]
        );

        \$builder->add(
            \x27mailer_return_path\x27,
            TextType::class,
            [
                \x27label\x27      => \x27mautic.email.config.mailer.return.path\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.email.config.mailer.return.path.tooltip\x27,
                    \x27onchange\x27 => \x27Mautic.disableSendTestEmailButton(this)\x27,
                ],
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            \x27mailer_address_length_limit\x27,
            NumberType::class,
            [
                \x27scale\x27      => 0,
                \x27label\x27      => \x27mautic.email.config.mailer.address.length.limit\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27    => \x27form-control\x27,
                    \x27tooltip\x27  => \x27mautic.email.config.mailer.address.length.limit.tooltip\x27,
                ],
                \x27required\x27   => true,
            ]
        );

        \$builder->add(
            \x27mailer_dsn\x27,
            DsnType::class,
            [
                \x27constraints\x27 => [new Dsn()],
                \x27test_button\x27 => [
                    \x27action\x27 => \x27email:sendTestEmail\x27,
                    \x27label\x27  => \$this->translator->trans(\x27mautic.email.config.mailer.transport.test_send\x27),
                ],
            ]
        );

        \$builder->add(
            \x27mailer_convert_embed_images\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.email.config.mailer.convert.embed.images\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.mailer.convert.embed.images.tooltip\x27,
                ],
                \x27data\x27       => empty(\$options[\x27data\x27][\x27mailer_convert_embed_images\x27]) ? false : true,
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            \x27mailer_append_tracking_pixel\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.email.config.mailer.append.tracking.pixel\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.mailer.append.tracking.pixel.tooltip\x27,
                ],
                \x27data\x27       => empty(\$options[\x27data\x27][\x27mailer_append_tracking_pixel\x27]) ? false : true,
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            \x27disable_trackable_urls\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.email.config.mailer.disable.trackable.urls\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.mailer.disable.trackable.urls.tooltip\x27,
                ],
                \x27data\x27       => empty(\$options[\x27data\x27][\x27disable_trackable_urls\x27]) ? false : true,
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            self::MINIFY_EMAIL_HTML,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.email.config.mailer.minify.html\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.mailer.minify.html.tooltip\x27,
                ],
                \x27data\x27       => \$options[\x27data\x27][self::MINIFY_EMAIL_HTML] ?? false,
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            \x27mailer_custom_headers\x27,
            SortableListType::class,
            [
                \x27required\x27        => false,
                \x27label\x27           => \x27mautic.email.custom_headers\x27,
                \x27attr\x27            => [
                    \x27tooltip\x27  => \x27mautic.email.custom_headers.config.tooltip\x27,
                    \x27onchange\x27 => \x27Mautic.disableSendTestEmailButton(this)\x27,
                ],
                \x27option_required\x27 => false,
                \x27with_labels\x27     => true,
                \x27key_value_pairs\x27 => true, // do not store under a `list` key and use label as the key
            ]
        );

        \$builder->add(
            \x27monitored_email\x27,
            ConfigMonitoredEmailType::class,
            [
                \x27label\x27    => false,
                \x27data\x27     => (array_key_exists(\x27monitored_email\x27, \$options[\x27data\x27])) ? \$options[\x27data\x27][\x27monitored_email\x27] : [],
                \x27required\x27 => false,
            ]
        );

        \$builder->add(
            \x27mailer_is_owner\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.email.config.mailer.is.owner\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.mailer.is.owner.tooltip\x27,
                ],
                \x27data\x27       => empty(\$options[\x27data\x27][\x27mailer_is_owner\x27]) ? false : true,
                \x27required\x27   => false,
            ]
        );
        \$builder->add(
            \x27email_frequency_number\x27,
            NumberType::class,
            [
                \x27scale\x27      => 0,
                \x27label\x27      => \x27mautic.lead.list.frequency.number\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27required\x27   => false,
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control frequency\x27,
                ],
            ]
        );
        \$builder->add(
            \x27email_frequency_time\x27,
            ChoiceType::class,
            [
                \x27choices\x27           => [
                    \x27day\x27   => \x27DAY\x27,
                    \x27week\x27  => \x27WEEK\x27,
                    \x27month\x27 => \x27MONTH\x27,
                ],
                \x27label\x27      => \x27mautic.lead.list.frequency.times\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27required\x27   => false,
                \x27multiple\x27   => false,
                \x27attr\x27       => [
                    \x27class\x27 => \x27form-control frequency\x27,
                ],
            ]
        );
        \$builder->add(
            \x27show_contact_segments\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.email.config.show.contact.segments\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.show.contact.segments.tooltip\x27,
                ],
                \x27data\x27       => empty(\$options[\x27data\x27][\x27show_contact_segments\x27]) ? false : true,
                \x27required\x27   => false,
            ]
        );
        \$builder->add(
            \x27show_contact_preferences\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.email.config.show.preference.options\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.show.preference.options.tooltip\x27,
                ],
                \x27data\x27       => empty(\$options[\x27data\x27][\x27show_contact_preferences\x27]) ? false : true,
                \x27required\x27   => false,
            ]
        );
        \$builder->add(
            \x27show_contact_frequency\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.email.config.show.contact.frequency\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.show.contact.frequency.tooltip\x27,
                ],
                \x27data\x27       => empty(\$options[\x27data\x27][\x27show_contact_frequency\x27]) ? false : true,
                \x27required\x27   => false,
            ]
        );
        \$builder->add(
            \x27show_contact_pause_dates\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.email.config.show.contact.pause.dates\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.show.contact.pause.dates.tooltip\x27,
                ],
                \x27data\x27       => empty(\$options[\x27data\x27][\x27show_contact_pause_dates\x27]) ? false : true,
                \x27required\x27   => false,
            ]
        );
        \$builder->add(
            \x27show_contact_categories\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.email.config.show.contact.categories\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.show.contact.categories.tooltip\x27,
                ],
                \x27data\x27       => empty(\$options[\x27data\x27][\x27show_contact_categories\x27]) ? false : true,
                \x27required\x27   => false,
            ]
        );
        \$builder->add(
            \x27show_contact_preferred_channels\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.email.config.show.contact.preferred.channels\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.show.contact.preferred.channels\x27,
                ],
                \x27data\x27       => empty(\$options[\x27data\x27][\x27show_contact_preferred_channels\x27]) ? false : true,
                \x27required\x27   => false,
            ]
        );

        \$builder->add(
            \x27email_draft_enabled\x27,
            YesNoButtonGroupType::class,
            [
                \x27label\x27      => \x27mautic.email.config.enable.draft\x27,
                \x27label_attr\x27 => [\x27class\x27 => \x27control-label\x27],
                \x27data\x27       => \$options[\x27data\x27][\x27email_draft_enabled\x27] ?? false,
                \x27required\x27   => false,
                \x27attr\x27       => [
                    \x27class\x27   => \x27form-control\x27,
                    \x27tooltip\x27 => \x27mautic.email.config.enable.draft.tooltip\x27,
                ],
            ]
        );
    }

    public function getBlockPrefix(): string
    {
        return \x27emailconfig\x27;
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
        return "@bundles/EmailBundle/Form/Type/ConfigType.php";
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
        return new Source("", "@bundles/EmailBundle/Form/Type/ConfigType.php", "/var/www/html/mautic/app/bundles/EmailBundle/Form/Type/ConfigType.php");
    }
}
