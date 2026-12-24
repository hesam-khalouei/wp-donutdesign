<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handle Contact and Project Brief submissions.
 */
function donut_design_handle_contact() {

    // Resolve a safe internal redirect destination.
    $default_redirect = donut_design_page_url('contact');

    $requested_redirect = isset($_POST['redirect_to'])
        ? esc_url_raw(wp_unslash($_POST['redirect_to']))
        : '';

    $redirect = wp_validate_redirect($requested_redirect, $default_redirect);

    // Verify nonce.
    $nonce = isset($_POST['donut_contact_nonce'])
        ? sanitize_text_field(wp_unslash($_POST['donut_contact_nonce']))
        : '';

    if (!$nonce || !wp_verify_nonce($nonce, 'donut_contact_form')) {
        wp_safe_redirect(add_query_arg('error', 'security', $redirect));
        exit;
    }

    // Honeypot: silently accept bot submissions.
    if (!empty($_POST['company_website'])) {
        wp_safe_redirect(add_query_arg('sent', '1', $redirect));
        exit;
    }

    // Determine form type.
    $form_type = isset($_POST['form_type'])
        ? sanitize_key(wp_unslash($_POST['form_type']))
        : 'contact';

    if (!in_array($form_type, ['contact', 'project_brief'], true)) {
        wp_safe_redirect(add_query_arg('error', 'invalid', $redirect));
        exit;
    }

    // Sanitize common fields.
    $name = isset($_POST['name'])
        ? sanitize_text_field(wp_unslash($_POST['name']))
        : '';

    $email = isset($_POST['email'])
        ? sanitize_email(wp_unslash($_POST['email']))
        : '';

    $message = isset($_POST['message'])
        ? sanitize_textarea_field(wp_unslash($_POST['message']))
        : '';

    $phone = isset($_POST['phone'])
        ? sanitize_text_field(wp_unslash($_POST['phone']))
        : '';

    // Basic length validation.
    if (
        !$name ||
        mb_strlen($name) > 120 ||
        !is_email($email) ||
        strlen($email) > 254 ||
        mb_strlen($message) > 10000 ||
        !$message
    ) {
        wp_safe_redirect(add_query_arg('error', 'required', $redirect));
        exit;
    }

    if (mb_strlen($phone) > 40) {
        wp_safe_redirect(add_query_arg('error', 'invalid', $redirect));
        exit;
    }

    // Contact form fields.
    $subject_type = isset($_POST['subject'])
        ? sanitize_key(wp_unslash($_POST['subject']))
        : '';

    $allowed_subjects = ['project', 'question', 'other'];

    if (
        $form_type === 'contact' &&
        !in_array($subject_type, $allowed_subjects, true)
    ) {
        $subject_type = 'other';
    }

    // Project brief fields.
    $project_type = isset($_POST['project_type'])
        ? sanitize_text_field(wp_unslash($_POST['project_type']))
        : '';

    $budget = isset($_POST['budget'])
        ? sanitize_text_field(wp_unslash($_POST['budget']))
        : '';

    $timeline = isset($_POST['timeline'])
        ? sanitize_text_field(wp_unslash($_POST['timeline']))
        : '';

    $allowed_project_types = [
        'Brand identity',
        'Website',
        'Mobile app',
        'UI/UX or product design',
        'Graphic or motion design',
        'Other',
    ];

    $allowed_budgets = [
        'Not decided',
        'Under $5k',
        '$5k–$15k',
        '$15k–$30k',
        '$30k+',
        'Discuss together',
    ];

    $allowed_timelines = [
        'Flexible',
        'Within 1 month',
        '1–3 months',
        '3+ months',
    ];

    if ($form_type === 'project_brief') {

        if (!in_array($project_type, $allowed_project_types, true)) {
            wp_safe_redirect(add_query_arg('error', 'invalid', $redirect));
            exit;
        }

        if (!in_array($budget, $allowed_budgets, true)) {
            $budget = 'Not decided';
        }

        if (!in_array($timeline, $allowed_timelines, true)) {
            $timeline = 'Flexible';
        }
    }

    // Build email.
    $subject = $form_type === 'project_brief'
        ? 'New project enquiry — Donut Design'
        : 'New website message — Donut Design';

    $body = implode("\n", [
        'Name: ' . $name,
        'Email: ' . $email,
        'Phone: ' . $phone,
        'Subject: ' . $subject_type,
        'Project type: ' . $project_type,
        'Budget: ' . $budget,
        'Timeline: ' . $timeline,
        '',
        'Message:',
        $message,
    ]);

    // Safe Reply-To header.
    $headers = [
        'Reply-To: ' . $email,
    ];

    // Send notification.
    $sent = wp_mail(
        get_option('admin_email'),
        $subject,
        $body,
        $headers
    );

    // Redirect with status.
    if ($sent) {
        wp_safe_redirect(add_query_arg('sent', '1', $redirect));
    } else {
        wp_safe_redirect(add_query_arg('error', 'mail', $redirect));
    }

    exit;
}

add_action('admin_post_nopriv_donut_contact', 'donut_design_handle_contact');
add_action('admin_post_donut_contact', 'donut_design_handle_contact');
