<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="wrap lmcp-admin-wrapper">

    <!-- Page Header -->
    <div class="lmcp-page-header">
        <div>
            <h1><?php echo esc_html__('Search Settings', 'lm-certificate-publisher'); ?></h1>
            <p class="lmcp-page-description"><?php echo esc_html__('Select your field ID as the search field. You can add multiple fields by separating commas, and manage labels of the search form', 'lm-certificate-publisher'); ?></p>
        </div>
    </div>

    <!-- Success Notice -->
    <?php
    $lmcp_search_message = filter_input( INPUT_GET, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS );
    if ( $lmcp_search_message === 'saved' ) :
    ?>
        <div class="lmcp-notice success"><?php echo esc_html__( 'Search settings have been saved successfully.', 'lm-certificate-publisher' ); ?></div>
    <?php endif; ?>

    <!-- Search Configuration Card -->
    <div class="lmcp-card">
        <div class="lmcp-card-header">
            <h2><?php echo esc_html__('Search Form Configuration', 'lm-certificate-publisher'); ?></h2>
        </div>
        <div class="lmcp-card-body">
            <?php
            $lmcp_current_search_fields  = get_option('lmcp_search_fields', '');
            $lmcp_current_search_label   = get_option('lmcp_search_label', 'Search Certificate');
            $lmcp_current_category_label = get_option('lmcp_category_label', 'Category');
            $lmcp_current_tag_label      = get_option('lmcp_tag_label', 'Tag');
            ?>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="lmcp_process_search_settings_form">
                <?php wp_nonce_field('lmcp_save_search_field', 'lmcp_search_field_nonce'); ?>

                <table class="lmcp-form-table">
                    <tr>
                        <th><label for="search_fields"><?php echo esc_html__('Searchable Field Slugs', 'lm-certificate-publisher'); ?></label></th>
                        <td>
                            <input type="text" name="search_fields" id="search_fields" value="<?php echo esc_attr($lmcp_current_search_fields); ?>" placeholder="<?php echo esc_attr__('e.g. student_id, certificate_number', 'lm-certificate-publisher'); ?>">
                            <?php /* translators: %s: URL to custom fields admin page */ ?>
                            <span class="description"><?php echo wp_kses_post(sprintf(__('Enter comma-separated field slugs that users can search by. Get slugs from the <a href="%s">Custom Fields</a> page.', 'lm-certificate-publisher'), esc_url(admin_url('admin.php?page=lmcp_custom_fields')))); ?></span>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="search_label"><?php echo esc_html__('Search Input Label', 'lm-certificate-publisher'); ?></label></th>
                        <td>
                            <input type="text" name="search_label" id="search_label" value="<?php echo esc_attr($lmcp_current_search_label); ?>">
                            <span class="description"><?php echo esc_html__('Label text for the main search input field', 'lm-certificate-publisher'); ?></span>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="category_label"><?php echo esc_html__('Category Selector Label', 'lm-certificate-publisher'); ?></label></th>
                        <td>
                            <input type="text" name="category_label" id="category_label" value="<?php echo esc_attr($lmcp_current_category_label); ?>">
                            <span class="description"><?php echo esc_html__('Label text for the category dropdown', 'lm-certificate-publisher'); ?></span>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="tag_label"><?php echo esc_html__('Tag Selector Label', 'lm-certificate-publisher'); ?></label></th>
                        <td>
                            <input type="text" name="tag_label" id="tag_label" value="<?php echo esc_attr($lmcp_current_tag_label); ?>">
                            <span class="description"><?php echo esc_html__('Label text for the tag dropdown', 'lm-certificate-publisher'); ?></span>
                        </td>
                    </tr>
                </table>

                <div class="lmcp-form-actions">
                    <button type="submit" class="lmcp-button lmcp-button-primary"><?php echo esc_html__('Save Settings', 'lm-certificate-publisher'); ?></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Available Shortcodes Card -->
    <div class="lmcp-card">
        <div class="lmcp-card-header">
            <h2><?php echo esc_html__('Available Shortcodes', 'lm-certificate-publisher'); ?></h2>
        </div>
        <div class="lmcp-card-body">
            <p class="description" style="margin-bottom: 16px;"><?php echo esc_html__('Copy and paste these shortcodes into any page or post to display the search form.', 'lm-certificate-publisher'); ?></p>

            <div class="lmcp-shortcode-box">
    <ul>
        <li>
            <strong><?php echo esc_html__('Simple Search Form', 'lm-certificate-publisher'); ?></strong>

            <code class="lmcp-copy-shortcode" data-shortcode="[lmc_certificate_search]">
                [lmc_certificate_search]
            </code>
        </li>

        <li>
            <strong><?php echo esc_html__('Search with Categories', 'lm-certificate-publisher'); ?></strong>

            <code class="lmcp-copy-shortcode" data-shortcode="[lmc_certificate_search_categories]">
                [lmc_certificate_search_categories]
            </code>
        </li>

        <li>
            <strong><?php echo esc_html__('Search with Tags & Categories', 'lm-certificate-publisher'); ?></strong>

            <code class="lmcp-copy-shortcode" data-shortcode="[lmc_certificate_search_tags_categories]">
                [lmc_certificate_search_tags_categories]
            </code>
        </li>
    </ul>
</div>
        </div>
    </div>

</div>
