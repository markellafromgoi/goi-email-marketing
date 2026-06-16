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

/* @bundles/FormBundle/EventListener/FormSubscriber.php */
class __TwigTemplate_1de7f1b6e2499028a2ebe87317d539d9 extends Template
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

use GuzzleHttp\\Client;
use GuzzleHttp\\Exception\\ClientException;
use GuzzleHttp\\Exception\\ServerException;
use GuzzleHttp\\Psr7\\Response;
use Mautic\\CoreBundle\\Helper\\IpLookupHelper;
use Mautic\\CoreBundle\\Helper\\LanguageHelper;
use Mautic\\CoreBundle\\Model\\AuditLogModel;
use Mautic\\EmailBundle\\Helper\\MailHelper;
use Mautic\\FormBundle\\Event as Events;
use Mautic\\FormBundle\\Exception\\ValidationException;
use Mautic\\FormBundle\\Form\\Type\\SubmitActionEmailType;
use Mautic\\FormBundle\\Form\\Type\\SubmitActionRepostType;
use Mautic\\FormBundle\\FormEvents;
use Mautic\\LeadBundle\\Entity\\Lead;
use Symfony\\Component\\EventDispatcher\\EventSubscriberInterface;
use Symfony\\Component\\HttpFoundation\\RedirectResponse;
use Symfony\\Component\\Routing\\Generator\\UrlGeneratorInterface;
use Symfony\\Component\\Routing\\RouterInterface;
use Symfony\\Contracts\\Translation\\TranslatorInterface;

class FormSubscriber implements EventSubscriberInterface
{
    private MailHelper \$mailer;

    public function __construct(
        private IpLookupHelper \$ipLookupHelper,
        private AuditLogModel \$auditLogModel,
        MailHelper \$mailer,
        private TranslatorInterface \$translator,
        private RouterInterface \$router,
        private LanguageHelper \$languageHelper,
    ) {
        \$this->mailer = \$mailer->getMailer();
    }

    public static function getSubscribedEvents(): array
    {
        return [
            FormEvents::FORM_POST_SAVE           => [\x27onFormPostSave\x27, 0],
            FormEvents::FORM_POST_DELETE         => [\x27onFormDelete\x27, 0],
            FormEvents::FORM_ON_BUILD            => [\x27onFormBuilder\x27, 0],
            FormEvents::ON_EXECUTE_SUBMIT_ACTION => [
                [\x27onFormSubmitActionSendEmail\x27, 0],
                [\x27onFormSubmitActionRepost\x27, 0],
            ],
        ];
    }

    /**
     * Add an entry to the audit log.
     */
    public function onFormPostSave(Events\\FormEvent \$event): void
    {
        \$form = \$event->getForm();
        if (\$details = \$event->getChanges()) {
            \$log = [
                \x27bundle\x27    => \x27form\x27,
                \x27object\x27    => \x27form\x27,
                \x27objectId\x27  => \$form->getId(),
                \x27action\x27    => (\$event->isNew()) ? \x27create\x27 : \x27update\x27,
                \x27details\x27   => \$details,
                \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
            ];
            \$this->auditLogModel->writeToLog(\$log);
        }
        if (!array_key_exists(\$form->getLanguage() ?? \x27\x27, \$this->languageHelper->getSupportedLanguages())) {
            \$this->languageHelper->extractLanguagePackage(\$form->getLanguage());
        }
    }

    /**
     * Add a delete entry to the audit log.
     */
    public function onFormDelete(Events\\FormEvent \$event): void
    {
        \$form = \$event->getForm();
        \$log  = [
            \x27bundle\x27    => \x27form\x27,
            \x27object\x27    => \x27form\x27,
            \x27objectId\x27  => \$form->deletedId,
            \x27action\x27    => \x27delete\x27,
            \x27details\x27   => [\x27name\x27 => \$form->getName()],
            \x27ipAddress\x27 => \$this->ipLookupHelper->getIpAddressFromRequest(),
        ];
        \$this->auditLogModel->writeToLog(\$log);
    }

    /**
     * Add a simple email form.
     */
    public function onFormBuilder(Events\\FormBuilderEvent \$event): void
    {
        \$event->addSubmitAction(\x27form.email\x27, [
            \x27group\x27              => \x27mautic.email.actions\x27,
            \x27label\x27              => \x27mautic.form.action.sendemail\x27,
            \x27description\x27        => \x27mautic.form.action.sendemail.descr\x27,
            \x27formType\x27           => SubmitActionEmailType::class,
            \x27formTheme\x27          => \x27@MauticForm/FormTheme/FormAction/_formaction_properties_row.html.twig\x27,
            \x27formTypeCleanMasks\x27 => [
                \x27message\x27 => \x27raw\x27,
            ],
            \x27eventName\x27 => FormEvents::ON_EXECUTE_SUBMIT_ACTION,
            \x27template\x27  => \x27@MauticForm/Action/form_email.html.twig\x27,
        ]);

        \$event->addSubmitAction(\x27form.repost\x27, [
            \x27group\x27              => \x27mautic.form.actions\x27,
            \x27label\x27              => \x27mautic.form.action.repost\x27,
            \x27description\x27        => \x27mautic.form.action.repost.descr\x27,
            \x27formType\x27           => SubmitActionRepostType::class,
            \x27formTheme\x27          => \x27@MauticForm/FormTheme/SubmitAction/_submit_action_repost_widget.html.twig\x27,
            \x27formTypeCleanMasks\x27 => [
                \x27post_url\x27             => \x27url\x27,
                \x27failure_email\x27        => \x27string\x27,
                \x27authorization_header\x27 => \x27string\x27,
            ],
            \x27eventName\x27 => FormEvents::ON_EXECUTE_SUBMIT_ACTION,
        ]);
    }

    public function onFormSubmitActionSendEmail(Events\\SubmissionEvent \$event): void
    {
        if (!\$event->checkContext(\x27form.email\x27)) {
            return;
        }

        // replace line brakes with <br> for textarea values
        if (\$tokens = \$event->getTokens()) {
            foreach (\$tokens as &\$value) {
                \$value = nl2br(html_entity_decode(\$value, ENT_QUOTES));
            }
            unset(\$value);
        }

        \$config    = \$event->getActionConfig();
        \$lead      = \$event->getSubmission()->getLead();
        \$leadEmail = null !== \$lead ? \$lead->getEmail() : null;
        \$ccEmails  = \$bccEmails = [];
        \$emails    = \$this->getEmailsFromString(\$config[\x27to\x27]);

        if (isset(\$config[\x27cc\x27]) && \x27\x27 !== \$config[\x27cc\x27]) {
            \$ccEmails = \$this->getEmailsFromString(\$config[\x27cc\x27]);
            unset(\$config[\x27cc\x27]);
        }

        if (isset(\$config[\x27bcc\x27]) && \x27\x27 !== \$config[\x27bcc\x27]) {
            \$bccEmails = \$this->getEmailsFromString(\$config[\x27bcc\x27]);
            unset(\$config[\x27bcc\x27]);
        }

        if (count(\$emails) > 0 || count(\$ccEmails) > 0 || count(\$bccEmails) > 0) {
            \$this->setMailer(\$config, \$tokens, \$emails, \$lead);

            // Check for !isset to keep BC to existing behavior prior to 2.13.0
            if ((!isset(\$config[\x27set_replyto\x27]) || !empty(\$config[\x27set_replyto\x27])) && !empty(\$leadEmail)) {
                // Reply to lead for user convenience
                \$this->mailer->setReplyTo(\$leadEmail);
            }

            if (count(\$ccEmails) > 0) {
                \$this->mailer->setCc(\$ccEmails);
            }

            if (count(\$bccEmails) > 0) {
                \$this->mailer->setBcc(\$bccEmails);
            }

            \$this->mailer->send(true);
        }

        if (\$config[\x27copy_lead\x27] && !empty(\$leadEmail)) {
            // Send copy to lead
            \$this->setMailer(\$config, \$tokens, [\$leadEmail => null], \$lead, false);

            \$this->mailer->send(true);
        }

        \$owner = null !== \$lead ? \$lead->getOwner() : null;
        if (!empty(\$config[\x27email_to_owner\x27]) && \$config[\x27email_to_owner\x27] && null !== \$owner) {
            // Send copy to owner
            \$this->setMailer(\$config, \$tokens, [\$owner->getEmail() => null], \$lead);

            \$this->mailer->send(true);
        }
    }

    public function onFormSubmitActionRepost(Events\\SubmissionEvent \$event): void
    {
        if (!\$event->checkContext(\x27form.repost\x27)) {
            return;
        }

        \$post          = \$event->getPost();
        \$results       = \$event->getResults();
        \$config        = \$event->getActionConfig();
        \$fields        = \$event->getFields();
        \$lead          = \$event->getSubmission()->getLead();
        \$matchedFields = [];
        \$payload       = [
            \x27mautic_contact\x27 => \$lead->getProfileFields(),
            \x27mautic_form\x27    => [
                \x27id\x27   => \$post[\x27formId\x27],
                \x27name\x27 => \$post[\x27formName\x27],
                \x27url\x27  => \$post[\x27return\x27],
            ],
        ];
        \$fieldTypes = [];
        foreach (\$fields as \$field) {
            \$fieldTypes[\$field[\x27alias\x27]] = \$field[\x27type\x27];
            if (!isset(\$post[\$field[\x27alias\x27]]) || \x27button\x27 == \$field[\x27type\x27]) {
                continue;
            }

            \$key = (!empty(\$config[\$field[\x27alias\x27]])) ? \$config[\$field[\x27alias\x27]] : \$field[\x27alias\x27];

            // Use the cleaned value by default - but if set to not save result, get from post
            \$value               = \$results[\$field[\x27alias\x27]] ?? \$post[\$field[\x27alias\x27]];
            \$matchedFields[\$key] = \$field[\x27alias\x27];

            // decode html chars and quotes before posting to next form
            \$payload[\$key]       = html_entity_decode(htmlspecialchars_decode(\$value, ENT_QUOTES), ENT_QUOTES);
        }

        \$event->setPostSubmitPayload(\$payload);

        \$headers = [
            \x27X-Forwarded-For\x27 => \$event->getSubmission()->getIpAddress()->getIpAddress(),
        ];

        if (!empty(\$config[\x27authorization_header\x27])) {
            if (str_contains(\$config[\x27authorization_header\x27], \x27:\x27)) {
                [\$key, \$value] = explode(\x27:\x27, \$config[\x27authorization_header\x27]);
            } else {
                \$key   = \x27Authorization\x27;
                \$value = \$config[\x27authorization_header\x27];
            }
            \$headers[trim(\$key)] = trim(\$value);
        }

        try {
            \$client   = new Client([\x27timeout\x27 => 15]);
            \$response = \$client->post(
                \$config[\x27post_url\x27],
                [
                    \x27form_params\x27 => \$payload,
                    \x27headers\x27     => \$headers,
                ]
            );

            if (\$redirect = \$this->parseResponse(\$response, \$matchedFields)) {
                \$event->setPostSubmitCallbackResponse(\x27form.repost\x27, new RedirectResponse(\$redirect));
            }
        } catch (ClientException|ServerException \$exception) {
            \$this->parseResponse(\$exception->getResponse(), \$matchedFields);
        } catch (\\Exception \$exception) {
            if (\$exception instanceof ValidationException) {
                if (\$violations = \$exception->getViolations()) {
                    throw \$exception;
                }
            }

            \$email = \$config[\x27failure_email\x27];
            // Failed so send email if applicable
            if (!empty(\$email)) {
                // Remove Mautic values and password fields
                foreach (\$post as \$key => \$value) {
                    if (in_array(\$key, [\x27messenger\x27, \x27submit\x27, \x27formId\x27, \x27formid\x27, \x27formName\x27, \x27return\x27])) {
                        unset(\$post[\$key]);
                    }
                    if (isset(\$fieldTypes[\$key]) && in_array(\$fieldTypes[\$key], [\x27password\x27])) {
                        \$post[\$key] = \x27*********\x27;
                    }
                }
                \$post[\x27mautic_contact\x27] = array_filter(\$payload[\x27mautic_contact\x27]);
                \$post[\x27mautic_form\x27]    = \$payload[\x27mautic_form\x27];

                \$results    = \$this->postToHtml(\$post);
                \$submission = \$event->getSubmission();
                \$emails     = \$emails     = \$this->getEmailsFromString(\$email);
                \$this->mailer->setTo(\$emails);
                \$this->mailer->setSubject(
                    \$this->translator->trans(\x27mautic.form.action.repost.failed_subject\x27, [\x27%form%\x27 => \$submission->getForm()->getName()])
                );
                \$this->mailer->setBody(
                    \$this->translator->trans(
                        \x27mautic.form.action.repost.failed_message\x27,
                        [
                            \x27%link%\x27 => \$this->router->generate(
                                \x27mautic_form_results\x27,
                                [\x27objectId\x27 => \$submission->getForm()->getId(), \x27result\x27 => \$submission->getId()],
                                UrlGeneratorInterface::ABSOLUTE_URL
                            ),
                            \x27%message%\x27 => \$exception->getMessage(),
                            \x27%results%\x27 => \$results,
                        ]
                    )
                );
                \$this->mailer->parsePlainText();

                \$this->mailer->send();
            }
        }
    }

    /**
     * @return bool|mixed
     */
    private function parseResponse(Response \$response, array \$matchedFields = [])
    {
        \$body       = (string) \$response->getBody();
        \$error      = false;
        \$redirect   = false;
        \$violations = [];

        if (\$json = json_decode(\$body, true)) {
            \$body = \$json;
        } else {
            parse_str(\$body, \$output);
            if (\$output) {
                \$body = \$output;
            }
        }

        if (is_array(\$body)) {
            if (isset(\$body[\x27error\x27])) {
                \$error = \$body[\x27error\x27];
            } elseif (isset(\$body[\x27errors\x27])) {
                \$error = implode(\x27, \x27, \$body[\x27errors\x27]);
            } elseif (isset(\$body[\x27violations\x27])) {
                \$error          = \$this->translator->trans(\x27mautic.form.action.repost.validation_failed\x27);
                \$formViolations = \$body[\x27violations\x27];

                // Ensure the violations match up to Mautic\x27s
                foreach (\$formViolations as \$field => \$violation) {
                    if (isset(\$matchedFields[\$field])) {
                        \$violations[\$matchedFields[\$field]] = \$violation;
                    } else {
                        \$error .= \x27 \x27.\$violation;
                    }
                }
            } elseif (isset(\$body[\x27redirect\x27])) {
                \$redirect = \$body[\x27redirect\x27];
            }
        }

        if (!\$error && 200 !== \$response->getStatusCode()) {
            \$error = (string) \$response->getBody();
        }

        if (\$error || \$violations) {
            \$exception = (new ValidationException(\$error))
                ->setViolations(\$violations);

            throw \$exception;
        }

        return \$redirect;
    }

    private function postToHtml(\$post): string
    {
        \$output = \x27<table>\x27;
        foreach (\$post as \$key => \$row) {
            \$output .= \"<tr><td style=\x27vertical-align: top\x27><strong>\$key</strong></td><td>\";
            if (is_array(\$row)) {
                \$output .= \$this->postToHtml(\$row);
            } else {
                \$output .= \$row;
            }
            \$output .= \x27</td></tr>\x27;
        }

        return \$output.\x27</table>\x27;
    }

    /**
     * @return array<string, null>
     */
    private function getEmailsFromString(\$emailString): array
    {
        return (!empty(\$emailString)) ? array_fill_keys(array_map(\x27trim\x27, explode(\x27,\x27, \$emailString)), null) : [];
    }

    /**
     * @param array<mixed>               \$config
     * @param array<mixed>               \$tokens
     * @param array<string, string|null> \$to
     */
    private function setMailer(array \$config, array \$tokens, array \$to, ?Lead \$lead = null, bool \$internalSend = true): void
    {
        \$this->mailer->reset();

        if (count(\$to)) {
            \$this->mailer->setTo(\$to);
        }

        \$this->mailer->setSubject(\$config[\x27subject\x27]);
        \$this->mailer->addTokens(\$tokens);
        \$this->mailer->setBody(\$config[\x27message\x27]);
        \$this->mailer->parsePlainText(\$config[\x27message\x27]);

        if (\$lead) {
            \$this->mailer->setLead(\$lead->getProfileFields(), \$internalSend);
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
        return "@bundles/FormBundle/EventListener/FormSubscriber.php";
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
        return new Source("", "@bundles/FormBundle/EventListener/FormSubscriber.php", "/var/www/html/mautic/app/bundles/FormBundle/EventListener/FormSubscriber.php");
    }
}
