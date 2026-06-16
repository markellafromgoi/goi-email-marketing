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

/* @bundles/FormBundle/EventListener/FormValidationSubscriber.php */
class __TwigTemplate_b79dd6ee7649761c470528ba9596b0f9 extends Template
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

namespace Mautic\\FormBundle\\EventListener;

use libphonenumber\\NumberParseException;
use libphonenumber\\PhoneNumberUtil;
use Mautic\\CoreBundle\\Helper\\CoreParametersHelper;
use Mautic\\FormBundle\\Event as Events;
use Mautic\\FormBundle\\Form\\Type\\FormFieldCheckboxGroupType;
use Mautic\\FormBundle\\Form\\Type\\FormFieldEmailType;
use Mautic\\FormBundle\\Form\\Type\\FormFieldTelType;
use Mautic\\FormBundle\\FormEvents;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class FormValidationSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private TranslatorInterface \$translator,
        private CoreParametersHelper \$coreParametersHelper,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            FormEvents::FORM_ON_BUILD    => [\x27onFormBuilder\x27, 0],
            FormEvents::ON_FORM_VALIDATE => [\x27onFormValidate\x27, 0],
        ];
    }

    /**
     * Add a simple email form.
     */
    public function onFormBuilder(Events\\FormBuilderEvent \$event): void
    {
        \$event->addValidator(
            \x27phone.validation\x27,
            [
                \x27eventName\x27 => FormEvents::ON_FORM_VALIDATE,
                \x27fieldType\x27 => \x27tel\x27,
                \x27formType\x27  => FormFieldTelType::class,
            ]
        );

        if (!empty(\$this->coreParametersHelper->get(\x27do_not_submit_emails\x27))
            || !empty(\$this->coreParametersHelper->get(\x27blocked_free_email_providers\x27))
        ) {
            \$event->addValidator(
                \x27email.validation\x27,
                [
                    \x27eventName\x27 => FormEvents::ON_FORM_VALIDATE,
                    \x27fieldType\x27 => \x27email\x27,
                    \x27formType\x27  => FormFieldEmailType::class,
                ]
            );
        }

        \$event->addValidator(
            \x27checkboxgrp.validation\x27,
            [
                \x27eventName\x27 => FormEvents::ON_FORM_VALIDATE,
                \x27fieldType\x27 => \x27checkboxgrp\x27,
                \x27formType\x27  => FormFieldCheckboxGroupType::class,
            ]
        );
    }

    /**
     * Custom validation.
     */
    public function onFormValidate(Events\\ValidationEvent \$event): void
    {
        \$value = \$event->getValue();

        if (!empty(\$value)) {
            \$this->fieldTelValidation(\$event);
            \$this->fieldEmailValidation(\$event);
        }

        \$this->fieldCheckboxGroupValidation(\$event);
    }

    private function fieldEmailValidation(Events\\ValidationEvent \$event): void
    {
        \$field = \$event->getField();
        \$value = \$event->getValue();

        if (\x27email\x27 !== \$field->getType()) {
            return;
        }

        if (!empty(\$field->getValidation()[\x27donotsubmit\x27])) {
            // Check the domains using shell wildcard patterns
            \$donotSubmitFilter  = fn (\$doNotSubmitArray): bool => fnmatch(\$doNotSubmitArray, \$value, FNM_CASEFOLD);
            \$notNotSubmitEmails = \$this->coreParametersHelper->get(\x27do_not_submit_emails\x27);
            if (array_filter(\$notNotSubmitEmails, \$donotSubmitFilter)) {
                \$validationMsg = \$field->getValidation()[\x27donotsubmit_validationmsg\x27] ?? \$this->translator->trans(\x27mautic.form.submission.email.donotsubmit.invalid\x27, [], \x27validators\x27);
                \$event->failedValidation(\$validationMsg);
            }
        }

        if (!empty(\$field->getValidation()[\x27blockfreeemail\x27])) {
            \$blockedProviders = \$this->coreParametersHelper->get(\x27blocked_free_email_providers\x27) ?? [];
            \$domain           = strtolower((string) substr(strrchr(\$value, \x27@\x27), 1));
            if (\$domain && in_array(\$domain, \$blockedProviders, true)) {
                \$validationMsg = \$field->getValidation()[\x27blockfreeemail_validationmsg\x27] ?? \$this->translator->trans(\x27mautic.form.submission.email.freeproviders.invalid\x27, [], \x27validators\x27);
                \$event->failedValidation(\$validationMsg);
            }
        }
    }

    private function fieldTelValidation(Events\\ValidationEvent \$event): void
    {
        \$field = \$event->getField();
        \$value = \$event->getValue();

        if (\x27tel\x27 === \$field->getType() && !empty(\$field->getValidation()[\x27international\x27])) {
            \$phoneUtil = PhoneNumberUtil::getInstance();
            try {
                \$phoneUtil->parse(\$value, PhoneNumberUtil::UNKNOWN_REGION);
            } catch (NumberParseException) {
                if (!empty(\$field->getValidation()[\x27international_validationmsg\x27])) {
                    \$event->failedValidation(\$field->getValidation()[\x27international_validationmsg\x27]);
                } else {
                    \$event->failedValidation(\$this->translator->trans(\x27mautic.form.submission.phone.invalid\x27, [], \x27validators\x27));
                }
            }
        }
    }

    private function fieldCheckboxGroupValidation(Events\\ValidationEvent \$event): void
    {
        \$field = \$event->getField();
        if (\x27checkboxgrp\x27 !== \$field->getType()) {
            return;
        }

        \$value       = \$event->getValue();
        \$selectedCnt = 0;

        if (!is_array(\$value)) {
            \$value = [\$value];
        }

        foreach (\$value as \$v) {
            if (\x27\x27 !== \$v && null !== \$v) {
                ++\$selectedCnt;
            }
        }

        \$validation = \$field->getValidation();

        if (!empty(\$validation[\x27minimum\x27]) && \$selectedCnt < (int) \$validation[\x27minimum\x27]) {
            \$message = !empty(\$validation[\x27min_message\x27])
                ? \$validation[\x27min_message\x27]
                : \$this->translator->trans(
                    \x27mautic.form.submission.checkboxgrp.minimum\x27,
                    [\x27%min%\x27 => (int) \$validation[\x27minimum\x27]],
                    \x27validators\x27
                );

            \$event->failedValidation(\$message);

            return;
        }

        if (!empty(\$validation[\x27maximum\x27]) && \$selectedCnt > (int) \$validation[\x27maximum\x27]) {
            \$message = !empty(\$validation[\x27max_message\x27])
                ? \$validation[\x27max_message\x27]
                : \$this->translator->trans(
                    \x27mautic.form.submission.checkboxgrp.maximum\x27,
                    [\x27%max%\x27 => (int) \$validation[\x27maximum\x27]],
                    \x27validators\x27
                );

            \$event->failedValidation(\$message);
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
        return "@bundles/FormBundle/EventListener/FormValidationSubscriber.php";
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
        return new Source("", "@bundles/FormBundle/EventListener/FormValidationSubscriber.php", "/var/www/html/mautic/app/bundles/FormBundle/EventListener/FormValidationSubscriber.php");
    }
}
