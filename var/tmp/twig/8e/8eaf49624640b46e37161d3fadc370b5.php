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

/* @bundles/FormBundle/Helper/FormFieldHelper.php */
class __TwigTemplate_17c491ee806c5e134f810dd8dd56af18 extends Template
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

namespace Mautic\\FormBundle\\Helper;

use Mautic\\CoreBundle\\Helper\\AbstractFormFieldHelper;
use Mautic\\CoreBundle\\Helper\\InputHelper;
use Mautic\\CoreBundle\\Translation\\Translator;
use Mautic\\FormBundle\\Entity\\Field;
use Symfony\\Component\\Validator\\Constraints\\Blank;
use Symfony\\Component\\Validator\\Constraints\\Email;
use Symfony\\Component\\Validator\\Constraints\\EqualTo;
use Symfony\\Component\\Validator\\Constraints\\NotBlank;
use Symfony\\Component\\Validator\\Constraints\\Url;
use Symfony\\Component\\Validator\\ConstraintViolation;
use Symfony\\Component\\Validator\\ConstraintViolationList;
use Symfony\\Component\\Validator\\Validation;
use Symfony\\Component\\Validator\\Validator\\ValidatorInterface;

class FormFieldHelper extends AbstractFormFieldHelper
{
    private ValidatorInterface \$validator;

    private array \$types = [
        \x27captcha\x27 => [
            \x27constraints\x27 => [
                NotBlank::class => [\x27message\x27 => \x27mautic.form.submission.captcha.invalid\x27],

                EqualTo::class => [\x27message\x27 => \x27mautic.form.submission.captcha.invalid\x27],

                Blank::class => [\x27message\x27 => \x27mautic.form.submission.captcha.invalid\x27],
            ],
        ],
        \x27checkboxgrp\x27 => [
            \x27filter\x27 => \x27raw\x27,
        ],
        \x27country\x27     => [],
        \x27date\x27        => [],
        \x27datetime\x27    => [],
        \x27email\x27       => [
            \x27filter\x27      => \x27email\x27,
            \x27constraints\x27 => [
                Email::class => [\x27message\x27 => \x27mautic.form.submission.email.invalid\x27],
            ],
        ],
        \x27freetext\x27      => [],
        \x27freehtml\x27      => [],
        \x27hidden\x27        => [],
        \x27companyLookup\x27 => [],
        \x27number\x27        => [
            \x27filter\x27 => \x27float\x27,
        ],
        \x27slider\x27        => [
            \x27filter\x27 => \x27float\x27,
        ],
        \x27pagebreak\x27 => [],
        \x27password\x27  => [],
        \x27radiogrp\x27  => [
            \x27filter\x27 => \x27raw\x27,
        ],
        \x27select\x27    => [
            \x27filter\x27 => \x27raw\x27,
        ],
        \x27tel\x27       => [],
        \x27text\x27      => [],
        \x27textarea\x27  => [],
        \x27url\x27       => [
            \x27filter\x27      => \x27url\x27,
            \x27constraints\x27 => [
                Url::class => [\x27message\x27 => \x27mautic.form.submission.url.invalid\x27],
            ],
        ],
        \x27file\x27 => [],
    ];

    public function __construct(Translator \$translator, ?ValidatorInterface \$validator = null)
    {
        \$this->translator = \$translator;

        if (null === \$validator) {
            \$validator = \$validator = Validation::createValidator();
        }
        \$this->validator = \$validator;

        parent::__construct();
    }

    /**
     * Set the translation key prefix.
     */
    public function setTranslationKeyPrefix(): void
    {
        \$this->translationKeyPrefix = \x27mautic.form.field.type.\x27;
    }

    public function getTypes(): array
    {
        return \$this->types;
    }

    public function getFieldFilter(string \$type): string
    {
        return \$this->types[\$type][\x27filter\x27] ?? \x27string\x27;
    }

    /**
     * @param Field \$f
     */
    public function validateFieldValue(\$type, \$value, \$f = null): array
    {
        \$errors = [];
        if (isset(\$this->types[\$type][\x27constraints\x27])) {
            foreach (\$this->types[\$type][\x27constraints\x27] as \$constraint => \$opts) {
                // don\x27t check empty values unless the constraint is NotBlank
                if (NotBlank::class === \$constraint && empty(\$value)) {
                    continue;
                }

                if (\x27captcha\x27 == \$type) {
                    \$captcha = \$f->getProperties()[\x27captcha\x27];
                    if (empty(\$captcha) && Blank::class !== \$constraint) {
                        // Used as a honeypot
                        \$captcha = \x27\x27;
                    } elseif (Blank::class === \$constraint) {
                        continue;
                    }

                    if (EqualTo::class == \$constraint) {
                        \$opts[\x27value\x27] = \$captcha;
                    }
                }

                /** @var ConstraintViolationList \$violations */
                \$violations = \$this->validator->validate(\$value, new \$constraint(\$opts));

                if (count(\$violations)) {
                    /** @var ConstraintViolation \$v */
                    foreach (\$violations as \$v) {
                        \$transParameters = \$v->getParameters();

                        if (null !== \$f) {
                            \$transParameters[\x27%label%\x27] = \x27&quot;\x27.\$f->getLabel().\x27&quot;\x27;
                        }

                        \$errors[] = \$this->translator->trans(\$v->getMessage(), \$transParameters, \x27validators\x27);
                    }
                }
            }
        }

        return \$errors;
    }

    /**
     * Search and replace the HTML of the form field with the value.
     */
    public function populateField(\$field, \$value, \$formName, &\$formHtml): void
    {
        \$alias = \$field->getAlias();

        // Adds the \"readonly\" attribute to a field if it is configured as read-only with auto-fill enabled and a sanitized value exists.
        \$fieldAttributeReadOnly = fn (\$field, \$sanitizedValue) => (\$field->isAutoFillReadOnly() && \$sanitizedValue) ? \x27 readonly \x27 : \x27\x27;

        switch (\$field->getType()) {
            case \x27text\x27:
            case \x27number\x27:
            case \x27email\x27:
            case \x27hidden\x27:
            case \x27tel\x27:
            case \x27url\x27:
            case \x27date\x27:
            case \x27datetime\x27:
                if (\x27tel\x27 === \$field->getType()) {
                    \$sanitizedValue = InputHelper::clean(\$value);
                } else {
                    \$sanitizedValue = \$this->sanitizeValue(\$value);
                }
                if (preg_match(\x27/<input(.*?)value=\"(.*?)\"(.*?)id=\"mauticform_input_\x27.\$formName.\x27_\x27.\$alias.\x27\"(.*?)\\/?>/i\x27, \$formHtml, \$match)) {
                    \$replace = \x27<input\x27.\$match[1].\x27id=\"mauticform_input_\x27.\$formName.\x27_\x27.\$alias.\x27\"\x27.\$match[3].\x27value=\"\x27.\$sanitizedValue.\x27\"\x27
                        .\$match[4].\$fieldAttributeReadOnly(\$field, \$sanitizedValue).\x27/>\x27;
                    \$formHtml = str_replace(\$match[0], \$replace, \$formHtml);
                }
                break;
            case \x27textarea\x27:
                if (preg_match(\x27/<textarea(.*?)id=\"mauticform_input_\x27.\$formName.\x27_\x27.\$alias.\x27\"(.*?)>(.*?)<\\/textarea>/i\x27, \$formHtml, \$match)) {
                    \$value    = \$this->sanitizeValue(\$value);
                    \$replace  = \x27<textarea\x27.\$match[1].\x27id=\"mauticform_input_\x27.\$formName.\x27_\x27.\$alias.\x27\"\x27.\$match[2].\$fieldAttributeReadOnly(\$field, \$value).\x27>\x27.\$value.\x27</textarea>\x27;
                    \$formHtml = str_replace(\$match[0], \$replace, \$formHtml);
                }
                break;
            case \x27checkboxgrp\x27:
                \$isUrlEncoded = is_string(\$value) && str_contains(\$value, \x27%7C\x27);
                \$separator    = \$isUrlEncoded ? urlencode(\x27|\x27) : \x27|\x27;
                if (is_string(\$value) && strrpos(\$value, \$separator) > 0) {
                    \$value = explode(\$separator, \$value);
                } elseif (!is_array(\$value)) {
                    \$value = [\$value];
                }

                foreach (\$value as \$val) {
                    \$val = \$this->sanitizeValue(\$val);
                    if (preg_match(
                        \x27/<input(.*?)id=\"mauticform_checkboxgrp_checkbox_\x27.\$alias.\x27(.*?)\"(.*?)value=\"\x27.\$val.\x27\"(.*?)\\/?>/i\x27,
                        \$formHtml,
                        \$match
                    )) {
                        \$replace = \x27<input\x27.\$match[1].\x27id=\"mauticform_checkboxgrp_checkbox_\x27.\$alias.\$match[2].\x27\"\x27.\$match[3].\x27value=\"\x27.\$val.\x27\"\x27
                            .\$match[4].\x27 checked />\x27;
                        \$formHtml = str_replace(\$match[0], \$replace, \$formHtml);
                    }
                }
                break;
            case \x27radiogrp\x27:
                \$value = \$this->sanitizeValue(\$value);
                if (preg_match(\x27/<input(.*?)id=\"mauticform_radiogrp_radio_\x27.\$alias.\x27(.*?)\"(.*?)value=\"\x27.\$value.\x27\"(.*?)\\/?>/i\x27, \$formHtml, \$match)) {
                    \$replace = \x27<input\x27.\$match[1].\x27id=\"mauticform_radiogrp_radio_\x27.\$alias.\$match[2].\x27\"\x27.\$match[3].\x27value=\"\x27.\$value.\x27\"\x27.\$match[4]
                        .\x27 checked />\x27;
                    \$formHtml = str_replace(\$match[0], \$replace, \$formHtml);
                }
                break;
            case \x27select\x27:
            case \x27country\x27:
                \$regex = \x27/<select\\s*id=\"mauticform_input_\x27.\$formName.\x27_\x27.\$alias.\x27\"(.*?)<\\/select>/is\x27;
                if (preg_match(\$regex, \$formHtml, \$match)) {
                    \$origText = \$match[0];
                    \$replace  = str_replace(
                        \x27<option value=\"\x27.\$this->sanitizeValue(\$value).\x27\">\x27,
                        \x27<option value=\"\x27.\$this->sanitizeValue(\$value).\x27\" selected=\"selected\">\x27,
                        \$origText
                    );
                    \$formHtml = str_replace(\$origText, \$replace, \$formHtml);
                }

                break;
        }
    }

    /**
     * @param string \$value
     *
     * @return string
     */
    public function sanitizeValue(\$value)
    {
        \$valueType = gettype(\$value);
        \$value     = str_replace([\x27\"\x27, \x27>\x27, \x27<\x27], [\x27&quot;\x27, \x27&gt;\x27, \x27&lt;\x27], strip_tags(rawurldecode(\$value)));
        // for boolean expect 0 or 1
        if (\x27boolean\x27 === \$valueType) {
            return (int) \$value;
        }

        return \$value;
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
        return "@bundles/FormBundle/Helper/FormFieldHelper.php";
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
        return new Source("", "@bundles/FormBundle/Helper/FormFieldHelper.php", "/var/www/html/mautic/app/bundles/FormBundle/Helper/FormFieldHelper.php");
    }
}
