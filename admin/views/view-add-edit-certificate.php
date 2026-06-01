<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$lmcp_editing = false;
$lmcp_certificate_id = filter_input( INPUT_GET, 'edit_certificate', FILTER_VALIDATE_INT );
if ( $lmcp_certificate_id && $lmcp_certificate_id > 0 ) {
    $lmcp_editing = true;
    $lmcp_certificate = get_post( $lmcp_certificate_id );
}
?>

<div class="wrap lmcp-admin-wrapper">
    <!-- Page Header -->
    <div class="lmcp-page-header">
        <div>
            <h1><?php echo $lmcp_editing ? esc_html__('Edit Certificate', 'lm-certificate-publisher') : esc_html__('Add New Certificate', 'lm-certificate-publisher'); ?></h1>
            <p class="lmcp-page-description">
                <?php echo $lmcp_editing ? esc_html__('Update certificate information and details', 'lm-certificate-publisher') : esc_html__('Create a new certificate record with custom fields', 'lm-certificate-publisher'); ?>
            </p>
        </div>
        <div class="lmcp-header-actions">
            <a href="<?php echo esc_url(admin_url('admin.php?page=lmcp_all_certificates')); ?>" class="lmcp-button lmcp-button-secondary"><?php echo esc_html__('Back to All Certificates', 'lm-certificate-publisher'); ?></a>
        </div>
    </div>

    <div class="lmcp-card">
        <div class="lmcp-card-header">
            <h2><?php echo esc_html__('Certificate Information', 'lm-certificate-publisher'); ?></h2>
        </div>
        <div class="lmcp-card-body">
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="lmcp_process_add_edit_certificate">
                <?php wp_nonce_field('lmcp_save_certificate', 'lmcp_certificate_nonce'); ?>

                <?php if($lmcp_editing): ?>
                    <input type="hidden" name="certificate_id" value="<?php echo esc_attr($lmcp_certificate_id); ?>">
                <?php endif; ?>

                <table class="lmcp-form-table">
                    <!-- Title -->
                    <tr>
                        <th><label for="certificate_title"><?php echo esc_html__('Certificate Title', 'lm-certificate-publisher'); ?> *</label></th>
                        <td>
                            <input type="text" name="certificate_title" id="certificate_title" value="<?php echo ( $lmcp_editing && $lmcp_certificate ? esc_attr($lmcp_certificate->post_title) : '' ); ?>" required>
                            <span class="description"><?php echo esc_html__('Enter the main title for this certificate', 'lm-certificate-publisher'); ?></span>
                        </td>
                    </tr>

                    <?php
                    $lmcp_custom_fields = get_option('lmcp_custom_fields', array());
                    $lmcp_all_categories = get_terms(array('taxonomy' => 'lmc_certificate_category', 'hide_empty' => false));
                    $lmcp_all_tags = get_terms(array('taxonomy' => 'lmc_certificate_tag', 'hide_empty' => false));

                    $lmcp_meta_values = array();
                    $lmcp_selected_categories = array();
                    $lmcp_selected_tags = array();

                    if ($lmcp_editing) {
                        foreach ( $lmcp_custom_fields as $lmcp_field ) {
                            $lmcp_meta_values[$lmcp_field['slug']] = get_post_meta($lmcp_certificate_id, $lmcp_field['slug'], true);
                        }
                        $lmcp_cat_terms = wp_get_object_terms($lmcp_certificate_id, 'lmc_certificate_category', array('fields' => 'ids'));
                        if ( ! is_wp_error($lmcp_cat_terms) ) $lmcp_selected_categories = $lmcp_cat_terms;

                        $lmcp_tag_terms = wp_get_object_terms($lmcp_certificate_id, 'lmc_certificate_tag', array('fields' => 'ids'));
                        if ( ! is_wp_error($lmcp_tag_terms) ) $lmcp_selected_tags = $lmcp_tag_terms;
                    }
                    ?>

                    <!-- Custom Fields -->
                    <?php if ( ! empty($lmcp_custom_fields) ) : foreach ( $lmcp_custom_fields as $lmcp_field ) : ?>
                        <?php
                            $lmcp_slug  = $lmcp_field['slug'];
                            $lmcp_label = $lmcp_field['name'];
                            $lmcp_type  = $lmcp_field['type'];
                            $lmcp_value = isset($lmcp_meta_values[$lmcp_slug]) ? $lmcp_meta_values[$lmcp_slug] : '';
                        ?>
                        <tr>
                            <th><label for="<?php echo esc_attr($lmcp_slug); ?>"><?php echo esc_html($lmcp_label); ?></label></th>
                            <td>
                                <?php if ($lmcp_type == 'image' || $lmcp_type == 'file') : ?>
                                    <div class="lmcp-upload-group">
                                        <input type="text" name="<?php echo esc_attr($lmcp_slug); ?>" id="<?php echo esc_attr($lmcp_slug); ?>" value="<?php echo esc_attr($lmcp_value); ?>">
                                        <button type="button" class="lmcp-upload-button" data-target="<?php echo esc_attr($lmcp_slug); ?>"><?php echo esc_html__('Choose File', 'lm-certificate-publisher'); ?></button>
                                    </div>
                                    <?php /* translators: %s: media type (image or file) */ ?>
                            <span class="description"><?php printf(esc_html__('Upload %s', 'lm-certificate-publisher'), $lmcp_type == 'image' ? esc_html__('an image', 'lm-certificate-publisher') : esc_html__('a file', 'lm-certificate-publisher')); ?></span>
                                <?php else : ?>
                                    <input type="<?php echo esc_attr($lmcp_type); ?>" name="<?php echo esc_attr($lmcp_slug); ?>" id="<?php echo esc_attr($lmcp_slug); ?>" value="<?php echo esc_attr($lmcp_value); ?>">
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr>
                            <?php /* translators: %s: URL to custom fields admin page */ ?>
                        <td colspan="2"><div class="lmcp-info-box"><p><?php echo wp_kses_post(sprintf(__('No custom fields have been created yet. <a href="%s">Add custom fields</a> to collect additional certificate information.', 'lm-certificate-publisher'), esc_url(admin_url('admin.php?page=lmcp_custom_fields')))); ?></p></div></td>
                        </tr>
                    <?php endif; ?>

                    <!-- Categories -->
                    <tr>
                        <th><label for="certificate_categories"><?php echo esc_html__('Categories', 'lm-certificate-publisher'); ?></label></th>
                        <td>
                            <select name="certificate_categories[]" id="certificate_categories" multiple="multiple">
                            <?php if ( ! empty($lmcp_all_categories) && ! is_wp_error($lmcp_all_categories) ) : foreach ( $lmcp_all_categories as $lmcp_cat ) : ?>
                                <option value="<?php echo intval($lmcp_cat->term_id); ?>" <?php selected( in_array($lmcp_cat->term_id, $lmcp_selected_categories) ); ?>><?php echo esc_html($lmcp_cat->name); ?></option>
                            <?php endforeach; else: ?>
                                <option value="" disabled><?php echo esc_html__('No categories available', 'lm-certificate-publisher'); ?></option>
                            <?php endif; ?>
                            </select>
                            <span class="description"><?php echo esc_html__('Hold Ctrl (Cmd) to select multiple categories', 'lm-certificate-publisher'); ?></span>
                        </td>
                    </tr>

                    <!-- Tags -->
                    <tr>
                        <th><label for="certificate_tags"><?php echo esc_html__('Tags', 'lm-certificate-publisher'); ?></label></th>
                        <td>
                            <select name="certificate_tags[]" id="certificate_tags" multiple="multiple">
                            <?php if ( ! empty($lmcp_all_tags) && ! is_wp_error($lmcp_all_tags) ) : foreach ( $lmcp_all_tags as $lmcp_tag ) : ?>
                                <option value="<?php echo intval($lmcp_tag->term_id); ?>" <?php selected( in_array($lmcp_tag->term_id, $lmcp_selected_tags) ); ?>><?php echo esc_html($lmcp_tag->name); ?></option>
                            <?php endforeach; else: ?>
                                <option value="" disabled><?php echo esc_html__('No tags available', 'lm-certificate-publisher'); ?></option>
                            <?php endif; ?>
                            </select>
                            <span class="description"><?php echo esc_html__('Hold Ctrl (Cmd) to select multiple tags', 'lm-certificate-publisher'); ?></span>
                        </td>
                    </tr>

                </table>

                <div class="lmcp-form-actions">
                    <button type="submit" name="publish" class="lmcp-button lmcp-button-primary"><?php echo $lmcp_editing ? esc_html__('Update Certificate', 'lm-certificate-publisher') : esc_html__('Publish Certificate', 'lm-certificate-publisher'); ?></button>
                    <button type="submit" name="save_as_draft" class="lmcp-button lmcp-button-secondary"><?php echo esc_html__('Save as Draft', 'lm-certificate-publisher'); ?></button>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=lmcp_all_certificates')); ?>" class="lmcp-button-link"><?php echo esc_html__('Cancel', 'lm-certificate-publisher'); ?></a>
                </div>
            </form>
        </div>
    </div>

    <!-- Pro Features Info -->
    <div class="lmcp-card lmcp-pro-card lmcp-pro-card-mt">
        <div class="lmcp-card-body">
            <div>
                <h3>ℹ️ <?php echo esc_html__('Looking for More Features?', 'lm-certificate-publisher'); ?></h3>
                <p><?php echo esc_html__('The Pro version adds auto serial numbers, certificate expiry dates, PDF generation, QR code verification, and email delivery.', 'lm-certificate-publisher'); ?></p>
            </div>
            <a href="https://lmwebdesigners.com/plugin/lm-certifypress-students-certificates-results/" target="_blank" rel="noopener noreferrer" class="lmcp-button lmcp-button-secondary"><?php echo esc_html__('Learn More', 'lm-certificate-publisher'); ?></a>
        </div>
    </div>

</div>