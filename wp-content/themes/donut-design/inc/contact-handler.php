<?php
if (!defined('ABSPATH')) { exit; }
function donut_design_handle_contact() {
    $redirect = isset($_POST['redirect_to']) ? esc_url_raw(wp_unslash($_POST['redirect_to'])) : donut_design_page_url('contact');
    if (!isset($_POST['donut_contact_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['donut_contact_nonce'])), 'donut_contact_form')) {
        wp_safe_redirect(add_query_arg('error', 'security', $redirect)); exit;
    }
    if (!empty($_POST['company_website'])) { wp_safe_redirect(add_query_arg('sent', '1', $redirect)); exit; }
    $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';
    if (!$name || !is_email($email) || !$message) { wp_safe_redirect(add_query_arg('error', 'required', $redirect)); exit; }
    $subject_type = isset($_POST['subject']) ? sanitize_text_field(wp_unslash($_POST['subject'])) : '';
    $project_type = isset($_POST['project_type']) ? sanitize_text_field(wp_unslash($_POST['project_type'])) : '';
    $budget = isset($_POST['budget']) ? sanitize_text_field(wp_unslash($_POST['budget'])) : '';
    $timeline = isset($_POST['timeline']) ? sanitize_text_field(wp_unslash($_POST['timeline'])) : '';
    $phone = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
    $form_type = isset($_POST['form_type']) ? sanitize_key(wp_unslash($_POST['form_type'])) : 'contact';
    $subject = $form_type === 'project_brief' ? 'New project enquiry — Donut Design' : 'New website message — Donut Design';
    $body = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nSubject: {$subject_type}\nProject type: {$project_type}\nBudget: {$budget}\nTimeline: {$timeline}\n\nMessage:\n{$message}";
    $headers = ['Reply-To: ' . $name . ' <' . $email . '>'];
    $sent = wp_mail(get_option('admin_email'), $subject, $body, $headers);
    wp_safe_redirect(add_query_arg($sent ? 'sent' : 'error', $sent ? '1' : 'mail', $redirect)); exit;
}
add_action('admin_post_nopriv_donut_contact', 'donut_design_handle_contact');
add_action('admin_post_donut_contact', 'donut_design_handle_contact');
