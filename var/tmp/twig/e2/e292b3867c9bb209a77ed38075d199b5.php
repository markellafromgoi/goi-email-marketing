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

/* @bundles/EmailBundle/MonitoredEmail/Processor/Bounce/BodyParser.php */
class __TwigTemplate_b209796deb245c396673ff5d3bd121cb extends Template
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

namespace Mautic\\EmailBundle\\MonitoredEmail\\Processor\\Bounce;

use Mautic\\EmailBundle\\MonitoredEmail\\Exception\\BounceNotFound;
use Mautic\\EmailBundle\\MonitoredEmail\\Message;
use Mautic\\EmailBundle\\MonitoredEmail\\Processor\\Bounce\\Definition\\Category;
use Mautic\\EmailBundle\\MonitoredEmail\\Processor\\Bounce\\Definition\\Type;
use Mautic\\EmailBundle\\MonitoredEmail\\Processor\\Bounce\\Mapper\\CategoryMapper;

class BodyParser
{
    /**
     * @throws BounceNotFound
     */
    public function getBounce(Message \$message, \$contactEmail = null): BouncedEmail
    {
        \$report = \$this->parse(\$message->textPlain, \$contactEmail);

        if (!\$report[\x27email\x27]) {
            throw new BounceNotFound();
        }

        \$bounce = new BouncedEmail();
        \$bounce->setContactEmail(\$report[\x27email\x27])
            ->setType(\$report[\x27bounce_type\x27])
            ->setRuleCategory(\$report[\x27rule_cat\x27])
            ->setRuleNumber(\$report[\x27rule_no\x27])
            ->setIsFinal(\$report[\x27remove\x27]);

        return \$bounce;
    }

    /**
     * @todo - refactor to get rid of the if/else statements
     *
     * @param string \$knownEmail
     */
    public function parse(\$body, \$knownEmail = \x27\x27): array
    {
        // initialize the result array
        \$result = [
            \x27email\x27       => \$knownEmail,
            \x27bounce_type\x27 => false,
            \x27remove\x27      => 0,
            \x27rule_cat\x27    => Category::UNRECOGNIZED,
            \x27rule_no\x27     => \x270000\x27,
        ];

        // ======== rule =========

        /*
         * Email is already known likely for a x-failed-recipients header; most likely Gmail bounce
         */
        if (\x27\x27 !== \$knownEmail) {
            /*
             * rule: mailbox unknown;
             * sample:
             * The error that the other server returned was:
             * 550-5.1.1 The email account that you tried to reach does not exist.
             */
            if (preg_match(\x27/email.*?does not exist/i\x27, \$body, \$match)) {
                \$result[\x27rule_cat\x27] = Category::UNKNOWN;
                \$result[\x27rule_no\x27]  = \x270237\x27;
            }

            /*
             * rule: mailbox unknown;
             * sample:
             * The error that the other server returned was:
             * 553-5.1.2 We weren\x27t able to find the recipient domain.
             */
            elseif (preg_match(\x27/find the recipient domain/i\x27, \$body, \$match)) {
                \$result[\x27rule_cat\x27] = Category::UNKNOWN;
                \$result[\x27rule_no\x27]  = \x270237\x27;
            }

            /*
             * rule: mailbox unknown;
             * sample:
             * The error that the other server returned was:
             * 550 5.1.1 RESOLVER.ADR.RecipNotFound; not found
             */
            elseif (preg_match(\x27/RecipNotFound/i\x27, \$body, \$match)) {
                \$result[\x27rule_cat\x27] = Category::UNKNOWN;
                \$result[\x27rule_no\x27]  = \x270237\x27;
            }

            /*
             * rule: user reject;
             * sample:
             * The error that the other server returned was:
             * 554 5.7.1 Your mail could not be delivered because the recipient is only accepting mail from specific email addresses.
             */
            elseif (preg_match(\x27/accepting mail from specific email addresses/i\x27, \$body, \$match)) {
                \$result[\x27rule_cat\x27] = Category::USER_REJECT;
                \$result[\x27rule_no\x27]  = \x270156\x27;
            }

            /*
             * rule: mailbox inactive;
             * sample:
             * The error that the other server returned was:
             * 550-5.2.1 The email account that you tried to reach is disabled.
             */
            elseif (preg_match(\x27/email.*?disabled/i\x27, \$body, \$match)) {
                \$result[\x27rule_cat\x27] = Category::INACTIVE;
                \$result[\x27rule_no\x27]  = \x270171\x27;
            }

            /*
             * rule: mailbox warning;
             * sample:
             * The error that the other server returned was:
             * 550-5.2.1 The user you are trying to contact is receiving mail at a rate that prevents additional messages from being delivered.
             */
            elseif (preg_match(\x27/user.*?rate that prevents/i\x27, \$body, \$match)) {
                \$result[\x27rule_cat\x27] = Category::WARNING;
                \$result[\x27rule_no\x27]  = \x270000\x27;
            }

            /*
            * rule: mailbox full;
            * sample:
            * The error that the other server returned was:
            * 550-5.7.1 Email quota exceeded.
            */
            elseif (preg_match(\x27/email quota exceeded/i\x27, \$body, \$match)) {
                \$result[\x27rule_cat\x27] = Category::FULL;
                \$result[\x27rule_no\x27]  = \x270219\x27;
            }

            /*
            * rule: mailbox full;
            * sample:
            * The error that the other server returned was:
            * 552-5.2.2 The email account that you tried to reach is over quota.
            */
            if (preg_match(\x27/email.*?over quota/i\x27, \$body, \$match)) {
                \$result[\x27rule_cat\x27] = Category::FULL;
                \$result[\x27rule_no\x27]  = \x270219\x27;
            }

            /*
            * rule: mailbox antispam;
            * sample:
            * The error that the other server returned was:
            * 550-5.7.1 Our system has detected an unusual rate of unsolicited mail originating from your IP address. To protect our users from spam,
            * mail sent from your IP address has been blocked.
            */
            elseif (preg_match(\x27/unsolicited mail/i\x27, \$body, \$match)) {
                \$result[\x27rule_cat\x27] = Category::ANTISPAM;
                \$result[\x27rule_no\x27]  = \x270230\x27;
            }

            /*
            * rule: mailbox antispam;
            * sample:
            * The error that the other server returned was:
            * 550-5.7.1 The user or domain that you are sending to (or from) has a policy that prohibited the mail that you sent.
            */
            elseif (preg_match(\x27/policy that prohibited/i\x27, \$body, \$match)) {
                \$result[\x27rule_cat\x27] = Category::ANTISPAM;
                \$result[\x27rule_no\x27]  = \x270230\x27;
            }

            /*
            * rule: mailbox oversize;
            * sample:
            * The error that the other server returned was:
            * 552-5.2.3 Your message exceeded Google\x27s message size limits.
            */
            elseif (preg_match(\x27/message size limits/i\x27, \$body, \$match)) {
                \$result[\x27rule_cat\x27] = Category::OVERSIZE;
                \$result[\x27rule_no\x27]  = \x270146\x27;
            }
        }

        /*
        * rule: mailbox unknown;
        * sample:
        * xxxxx@yourdomain.com
        * no such address here
        */
        if (preg_match(\"/(\\S+@\\S+\\w).*\\n?.*no such address here/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::UNKNOWN;
            \$result[\x27rule_no\x27]  = \x270237\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * <xxxxx@yourdomain.com>:
        * 111.111.111.111 does not like recipient.
        * Remote host said: 550 User unknown
        */
        elseif (preg_match(\"/<(\\S+@\\S+\\w)>.*\\n?.*\\n?.*user unknown/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::UNKNOWN;
            \$result[\x27rule_no\x27]  = \x270236\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
         * rule: mailbox unknown;
         * sample:
         * <xxxxx@yourdomain.com>:
         * Sorry, no mailbox here by that name. vpopmail (#5.1.1)
         */
        elseif (preg_match(\"/<(\\S+@\\S+\\w)>.*\\n?.*no mailbox/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::UNKNOWN;
            \$result[\x27rule_no\x27]  = \x270157\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
         * rule: mailbox unknown;
         * sample:
         * xxxxx@yourdomain.com<br>
         * local: Sorry, can\x27t find user\x27s mailbox. (#5.1.1)<br>
         */
        elseif (preg_match(\"/(\\S+@\\S+\\w)<br>.*\\n?.*\\n?.*can\x27t find.*mailbox/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::UNKNOWN;
            \$result[\x27rule_no\x27]  = \x270164\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: mailbox unknown;
        * sample:
        *     ##########################################################
        *     #  This is an automated response from a mail delivery    #
        *     #  program.  Your message could not be delivered to      #
        *     #  the following address:                                #
        *     #                                                        #
        *     #      \"|/usr/local/bin/mailfilt -u #dkms\"               #
        *     #        (reason: Can\x27t create output)                   #
        *     #        (expanded from: <xxxxx@yourdomain.com>)         #
        *     #                                                        #
        */
        elseif (preg_match(\"/Can\x27t create output.*\\n?.*<(\\S+@\\S+\\w)>/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::UNKNOWN;
            \$result[\x27rule_no\x27]  = \x270169\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: mailbox unknown;
        * sample:
        * ????????????????:
        * xxxxx@yourdomain.com : ????, ?????.
        */
        elseif (preg_match(\"/(\\S+@\\S+\\w).*=D5=CA=BA=C5=B2=BB=B4=E6=D4=DA/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::UNKNOWN;
            \$result[\x27rule_no\x27]  = \x270174\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: mailbox unknown;
        * sample:
        * xxxxx@yourdomain.com
        * Unrouteable address
        */
        elseif (preg_match(\"/(\\S+@\\S+\\w).*\\n?.*Unrouteable address/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::UNKNOWN;
            \$result[\x27rule_no\x27]  = \x270179\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: mailbox unknown;
        * sample:
        * Delivery to the following recipients failed.
        * xxxxx@yourdomain.com
        */
        elseif (preg_match(\"/delivery[^\\n\\r]+failed[ \\S]*\\s+(\\S+@\\S+\\w)\\s/is\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::UNKNOWN;
            \$result[\x27rule_no\x27]  = \x270013\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: mailbox error (Amazon SES);
        * sample:
        * An error occurred while trying to deliver the mail to the following recipients:
        * xxxxx@yourdomain.com
        */
        elseif (preg_match(\"/an\\s+error\\s+occurred\\s+while\\s+trying\\s+to\\s+deliver\\s+the\\s+mail\\s+to\\s+the\\s+following\\s+recipients:\\r\\n\\s*(\\S+@\\S+\\w)/is\", \$body, \$match)) {
            \$result[\x27rule_cat\x27]    = Category::UNKNOWN;
            \$result[\x27rule_no\x27]     = \x270013\x27;
            \$result[\x27bounce_type\x27] = Type::HARD;
            \$result[\x27remove\x27]      = 1;
            \$result[\x27email\x27]       = \$match[1];
            \$result[\x27email\x27]       = preg_replace(\"/Reporting\\-MTA/\", \x27\x27, \$result[\x27email\x27]);
        }

        /*
        * rule: mailbox unknown;
        * sample:
        * A message that you sent could not be delivered to one or more of its^M
        * recipients. This is a permanent error. The following address(es) failed:^M
        * ^M
        * xxxxx@yourdomain.com^M
        * unknown local-part \"xxxxx\" in domain \"yourdomain.com\"^M
        */
        elseif (preg_match(\"/(\\S+@\\S+\\w).*\\n?.*unknown local-part/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::UNKNOWN;
            \$result[\x27rule_no\x27]  = \x270232\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: mailbox unknown;
        * sample:
        * <xxxxx@yourdomain.com>:^M
        * 111.111.111.11 does not like recipient.^M
        * Remote host said: 550 Invalid recipient: <xxxxx@yourdomain.com>^M
        */
        elseif (preg_match(\"/Invalid.*(?:alias|account|recipient|address|email|mailbox|user).*<(\\S+@\\S+\\w)>/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::UNKNOWN;
            \$result[\x27rule_no\x27]  = \x270233\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: mailbox unknown;
        * sample:
        * Sent >>> RCPT TO: <xxxxx@yourdomain.com>^M
        * Received <<< 550 xxxxx@yourdomain.com... No such user^M
        * ^M
        * Could not deliver mail to this user.^M
        * xxxxx@yourdomain.com^M
        * *****************     End of message     ***************^M
        */
        elseif (preg_match(\"/\\s(\\S+@\\S+\\w).*[\\r\\n]*.*No such.*(?:alias|account|recipient|address|email|mailbox|user)/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::UNKNOWN;
            \$result[\x27rule_no\x27]  = \x270234\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: mailbox unknown;
        * sample:
        * <xxxxx@yourdomain.com>:^M
        * This address no longer accepts mail.
        */
        elseif (preg_match(\"/<(\\S+@\\S+\\w)>.*\\n?.*(?:alias|account|recipient|address|email|mailbox|user).*no.*accept.*mail>/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::UNKNOWN;
            \$result[\x27rule_no\x27]  = \x270235\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: full
        * sample 1:
        * <xxxxx@yourdomain.com>:
        * This account is over quota and unable to receive mail.
        * sample 2:
        * <xxxxx@yourdomain.com>:
        * Warning: undefined mail delivery mode: normal (ignored).
        * The users mailfolder is over the allowed quota (size). (#5.2.2)
        */
        elseif (preg_match(\"/<(\\S+@\\S+\\w)>.*\\n?.*\\n?.*over.*quota/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::FULL;
            \$result[\x27rule_no\x27]  = \x270182\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: mailbox full;
        * sample:
        *   ----- Transcript of session follows -----
        * mail.local: /var/mail/2b/10/kellen.lee: Disc quota exceeded
        * 554 <xxxxx@yourdomain.com>... Service unavailable
        */
        elseif (preg_match(\"/quota exceeded.*\\n?.*<(\\S+@\\S+\\w)>/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::FULL;
            \$result[\x27rule_no\x27]  = \x270126\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: mailbox full;
        * sample:
        * Hi. This is the qmail-send program at 263.domain.com.
        * <xxxxx@yourdomain.com>:
        * - User disk quota exceeded. (#4.3.0)
        */
        elseif (preg_match(\"/<(\\S+@\\S+\\w)>.*\\n?.*quota exceeded/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::FULL;
            \$result[\x27rule_no\x27]  = \x270158\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: mailbox full;
        * sample:
        * xxxxx@yourdomain.com
        * mailbox is full (MTA-imposed quota exceeded while writing to file /mbx201/mbx011/A100/09/35/A1000935772/mail/.inbox):
        */
        elseif (preg_match(\"/\\s(\\S+@\\S+\\w)\\s.*\\n?.*mailbox.*full/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::FULL;
            \$result[\x27rule_no\x27]  = \x270166\x27;
            \$result[\x27email\x27]    = \$match[1];

        /*
        * rule: mailbox full;
        * sample:
        * name@domain.com
        * Delay reason: LMTP error after end of data: 452 4.2.2 <name@domain.com> Mailbox is full / Blocks limit exceeded / Inode limit exceeded
        */
        } elseif (preg_match(\"/\\s<(\\S+@\\S+\\w)>\\sMailbox.*full/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::FULL;
            \$result[\x27rule_no\x27]  = \x270166\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: mailbox full;
        * sample:
        * The message to xxxxx@yourdomain.com is bounced because : Quota exceed the hard limit
        */
        elseif (preg_match(\"/The message to (\\S+@\\S+\\w)\\s.*bounce.*Quota exceed/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::FULL;
            \$result[\x27rule_no\x27]  = \x270168\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: inactive
        * sample:
        * xxxxx@yourdomain.com<br>
        * 553 user is inactive (eyou mta)
        */
        elseif (preg_match(\"/(\\S+@\\S+\\w)<br>.*\\n?.*\\n?.*user is inactive/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::INACTIVE;
            \$result[\x27rule_no\x27]  = \x270171\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: inactive
        * sample:
        * xxxxx@yourdomain.com [Inactive account]
        */
        elseif (preg_match(\"/(\\S+@\\S+\\w).*inactive account/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::INACTIVE;
            \$result[\x27rule_no\x27]  = \x270181\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: internal_error
        * sample:
        * <xxxxx@yourdomain.com>:
        * Unable to switch to /var/vpopmail/domains/domain.com: input/output error. (#4.3.0)
        */
        elseif (preg_match(\"/<(\\S+@\\S+\\w)>.*\\n?.*input\\/output error/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27]    = Category::INTERNAL_ERROR;
            \$result[\x27rule_no\x27]     = \x270172\x27;
            \$result[\x27bounce_type\x27] = Type::HARD;
            \$result[\x27remove\x27]      = 1;
            \$result[\x27email\x27]       = \$match[1];
        }

        /*
        * rule: internal_error
        * sample:
        * <xxxxx@yourdomain.com>:
        * can not open new email file errno=13 file=/home/vpopmail/domains/fromc.com/0/domain/Maildir/tmp/1155254417.28358.mx05,S=212350
        */
        elseif (preg_match(\"/<(\\S+@\\S+\\w)>.*\\n?.*can not open new email file/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27]    = Category::INTERNAL_ERROR;
            \$result[\x27rule_no\x27]     = \x270173\x27;
            \$result[\x27bounce_type\x27] = Type::HARD;
            \$result[\x27remove\x27]      = 1;
            \$result[\x27email\x27]       = \$match[1];
        }

        /*
        * rule: defer
        * sample:
        * <xxxxx@yourdomain.com>:
        * 111.111.111.111 failed after I sent the message.
        * Remote host said: 451 mta283.mail.scd.yahoo.com Resources temporarily unavailable. Please try again later [#4.16.5].
        */
        elseif (preg_match(\"/<(\\S+@\\S+\\w)>.*\\n?.*\\n?.*Resources temporarily unavailable/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::DEFER;
            \$result[\x27rule_no\x27]  = \x270163\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: autoreply
        * sample:
        * AutoReply message from xxxxx@yourdomain.com
        */
        elseif (preg_match(\"/^AutoReply message from (\\S+@\\S+\\w)/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::AUTOREPLY;
            \$result[\x27rule_no\x27]  = \x270167\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        /*
        * rule: western chars only
        * sample:
        * <xxxxx@yourdomain.com>:
        * The user does not accept email in non-Western (non-Latin) character sets.
        */
        elseif (preg_match(\"/<(\\S+@\\S+\\w)>.*\\n?.*does not accept[^\\r\\n]*non-Western/i\", \$body, \$match)) {
            \$result[\x27rule_cat\x27] = Category::LATIN_ONLY;
            \$result[\x27rule_no\x27]  = \x270043\x27;
            \$result[\x27email\x27]    = \$match[1];
        }

        if (false === \$result[\x27bounce_type\x27]) {
            \$categoryObject        = CategoryMapper::map(\$result[\x27rule_cat\x27]);
            \$result[\x27bounce_type\x27] = \$categoryObject->getType();
            \$result[\x27remove\x27]      = \$categoryObject->isPermanent();
        }

        return \$result;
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
        return "@bundles/EmailBundle/MonitoredEmail/Processor/Bounce/BodyParser.php";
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
        return new Source("", "@bundles/EmailBundle/MonitoredEmail/Processor/Bounce/BodyParser.php", "/var/www/html/mautic/app/bundles/EmailBundle/MonitoredEmail/Processor/Bounce/BodyParser.php");
    }
}
