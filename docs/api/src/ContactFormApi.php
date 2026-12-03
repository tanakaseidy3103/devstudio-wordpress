<?php
/**
 * Contact form submission — Contact Form 7 6.1.7 REST endpoint.
 *
 * Route registered by the Contact Form 7 plugin; the form fields are the
 * "DevStudio Contact" form rendered on /contact/ by
 * wp-content/themes/devstudio/page-templates/page-contact.php.
 */

declare(strict_types=1);

namespace DevStudio\ApiDocs;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ContactSubmission',
    description: 'Multipart form fields of the "DevStudio Contact" form. Validation happens server-side.',
    required: ['_wpcf7', '_wpcf7_unit_tag', 'your-name', 'your-email', 'your-service', 'your-budget', 'your-message', 'privacy-consent'],
    properties: [
        new OA\Property(property: '_wpcf7', type: 'integer', description: 'Contact form ID (same as the `{id}` path parameter).', example: 25),
        new OA\Property(property: '_wpcf7_unit_tag', type: 'string', description: 'Unit tag rendered in the form markup. Missing → 400 `wpcf7_unit_tag_not_found`.', example: 'wpcf7-f25-p11-o1'),
        new OA\Property(property: '_wpcf7_version', type: 'string', example: '6.1.7'),
        new OA\Property(property: '_wpcf7_locale', type: 'string', example: 'pt_BR'),
        new OA\Property(property: 'your-name', type: 'string', maxLength: 100),
        new OA\Property(property: 'your-email', type: 'string', format: 'email', maxLength: 150),
        new OA\Property(property: 'your-company', type: 'string', maxLength: 120, description: 'Optional.'),
        new OA\Property(property: 'your-service', type: 'string', enum: ['Web Development', 'UI/UX Design', 'AI Solutions', 'Digital Transformation', 'Other']),
        new OA\Property(property: 'your-budget', type: 'string', enum: ['Under $5,000', '$5,000 – $15,000', '$15,000 – $50,000', 'Over $50,000', 'Not sure yet']),
        new OA\Property(property: 'your-message', type: 'string', minLength: 20, maxLength: 3000),
        new OA\Property(property: 'privacy-consent', type: 'string', enum: ['1'], description: 'Privacy policy acceptance. Missing → status `acceptance_missing`.'),
    ]
)]
#[OA\Schema(
    schema: 'ContactInvalidField',
    properties: [
        new OA\Property(property: 'field', type: 'string', example: 'your-email'),
        new OA\Property(property: 'message', type: 'string', example: 'Please enter a valid email address.'),
        new OA\Property(property: 'idref', type: 'string', nullable: true, example: 'cf-email'),
        new OA\Property(property: 'error_id', type: 'string', example: 'wpcf7-f25-p11-o1-ve-your-email'),
    ]
)]
#[OA\Schema(
    schema: 'ContactFeedback',
    description: 'Submission result. The HTTP status is **200 for every processed submission — including failed ones**. Always read `status` to know the outcome; HTTP 200 does not mean the e-mail was delivered.',
    required: ['contact_form_id', 'status', 'message'],
    properties: [
        new OA\Property(property: 'contact_form_id', type: 'integer', example: 25),
        new OA\Property(
            property: 'status',
            type: 'string',
            enum: ['mail_sent', 'mail_failed', 'validation_failed', 'acceptance_missing', 'spam', 'aborted'],
            description: <<<'MD'
- `mail_sent` — `wp_mail()` returned true: the message was **handed to the mail transport**. This does not guarantee delivery to the inbox (spam filters, SMTP rejection, etc.).
- `mail_failed` — `wp_mail()` returned false. **Current local state:** XAMPP has no SMTP configured, so valid submissions end with `mail_failed`; the message is still stored by the Flamingo plugin.
- `validation_failed` — one or more fields are invalid; see `invalid_fields`.
- `acceptance_missing` — the privacy consent checkbox was not accepted.
- `spam` — rejected by spam checks.
- `aborted` — submission stopped by a plugin hook.

Observed on the local site: `validation_failed`, `acceptance_missing`, `mail_failed`. The other statuses come from the Contact Form 7 6.1.7 source code.
MD
        ),
        new OA\Property(property: 'message', type: 'string', example: 'Thank you! Your message has been sent. We will reply within two business days.'),
        new OA\Property(property: 'invalid_fields', type: 'array', items: new OA\Items(ref: '#/components/schemas/ContactInvalidField')),
        new OA\Property(property: 'posted_data_hash', type: 'string'),
        new OA\Property(property: 'into', type: 'string', description: 'CSS selector of the form instance.', example: '#wpcf7-f25-p11-o1'),
    ]
)]
final class ContactFormApi
{
    #[OA\Post(
        path: '/contact-form-7/v1/contact-forms/{id}/feedback',
        operationId: 'submitContactForm',
        summary: 'Submit the contact form',
        description: 'Public endpoint used by the Contact page (Contact Form 7 JavaScript). No authentication required. Valid messages are stored by the Flamingo plugin and passed to `wp_mail()` for the configured recipient. HTTP 200 is returned for every processed submission, so the `status` field is the only indicator of the result. Note: each call is a real submission — avoid sending test data to a production site.',
        tags: ['Contact Form'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'Contact form ID ("DevStudio Contact" = 25 on the local site).', schema: new OA\Schema(type: 'integer', example: 25)),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(ref: '#/components/schemas/ContactSubmission'))
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Submission processed. **HTTP 200 does not mean the e-mail was sent or delivered** — check `status` (`mail_sent`, `mail_failed`, `validation_failed`, `acceptance_missing`, `spam`, `aborted`).',
                content: new OA\JsonContent(
                    ref: '#/components/schemas/ContactFeedback',
                    examples: [
                        new OA\Examples(example: 'validation_failed', summary: 'Invalid fields', value: ['contact_form_id' => 25, 'status' => 'validation_failed', 'message' => 'Some fields need your attention. Please check them and try again.', 'invalid_fields' => [['field' => 'your-email', 'message' => 'Please enter a valid email address.', 'idref' => 'cf-email', 'error_id' => 'wpcf7-f25-p11-o1-ve-your-email']], 'posted_data_hash' => '', 'into' => '#wpcf7-f25-p11-o1']),
                        new OA\Examples(example: 'acceptance_missing', summary: 'No privacy consent', value: ['contact_form_id' => 25, 'status' => 'acceptance_missing', 'message' => 'Please accept the privacy terms to send your message.', 'invalid_fields' => [], 'posted_data_hash' => '', 'into' => '#wpcf7-f25-p11-o1']),
                        new OA\Examples(example: 'mail_failed', summary: 'Valid submission, e-mail not sent (current local state, no SMTP)', value: ['contact_form_id' => 25, 'status' => 'mail_failed', 'message' => 'Sorry, your message could not be sent right now. Please try again later.', 'invalid_fields' => [], 'posted_data_hash' => '<hash>', 'into' => '#wpcf7-f25-p11-o1']),
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Missing or invalid unit tag (`wpcf7_unit_tag_not_found`).', content: new OA\JsonContent(ref: '#/components/schemas/WpError')),
            new OA\Response(response: 404, description: 'No contact form with this ID (`wpcf7_not_found`).', content: new OA\JsonContent(ref: '#/components/schemas/WpError')),
        ]
    )]
    public function submit(): void
    {
    }
}
