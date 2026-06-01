<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="wrap lmcp-admin-wrapper">

    <!-- Page Header -->
    <div class="lmcp-page-header">
        <div>
            <h1><?php echo esc_html__('Custom Certificate Fields', 'lm-certificate-publisher'); ?></h1>
            <p class="lmcp-page-description"><?php echo esc_html__('Create and manage custom fields for your certificates', 'lm-certificate-publisher'); ?></p>
        </div>
    </div>

    <!-- Notices -->
    <?php
    $lmcp_message = filter_input( INPUT_GET, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS );
    if ( $lmcp_message === 'added' ) {
        echo '<div class="lmcp-notice success">' . esc_html__( 'Custom field has been added successfully.', 'lm-certificate-publisher' ) . '</div>';
    } elseif ( $lmcp_message === 'deleted' ) {
        echo '<div class="lmcp-notice success">' . esc_html__( 'Custom field has been deleted successfully.', 'lm-certificate-publisher' ) . '</div>';
    } elseif ( $lmcp_message === 'order_saved' ) {
        echo '<div class="lmcp-notice success">' . esc_html__( 'Field order has been saved successfully.', 'lm-certificate-publisher' ) . '</div>';
    } elseif ( $lmcp_message === 'error_duplicate' ) {
        echo '<div class="lmcp-notice error">' . esc_html__( 'A field with this slug already exists. Please use a unique slug.', 'lm-certificate-publisher' ) . '</div>';
    }
    ?>
    <div id="lmcp-copy-notice" class="lmcp-copy-notice" style="display: none;"><?php echo esc_html__('Slug copied to clipboard!', 'lm-certificate-publisher'); ?></div>


    <!-- Add New Field Card -->
    <div class="lmcp-card">
        <div class="lmcp-card-header">
            <h2><?php echo esc_html__('Add New Field', 'lm-certificate-publisher'); ?></h2>
        </div>
        <div class="lmcp-card-body">
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="lmcp_add_field">
                <?php wp_nonce_field('lmcp_save_field', 'lmcp_field_nonce'); ?>

                <table class="lmcp-form-table">
                    <tr>
                        <th><label for="field_name"><?php echo esc_html__('Field Name', 'lm-certificate-publisher'); ?> *</label></th>
                        <td>
                            <input type="text" name="field_name" id="field_name" placeholder="<?php echo esc_attr__('e.g. Student ID', 'lm-certificate-publisher'); ?>" required>
                            <span class="description"><?php echo esc_html__('Display name for this field', 'lm-certificate-publisher'); ?></span>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="field_slug"><?php echo esc_html__('Field Slug', 'lm-certificate-publisher'); ?> *</label></th>
                        <td>
                            <input type="text" name="field_slug" id="field_slug" placeholder="<?php echo esc_attr__('e.g. student_id', 'lm-certificate-publisher'); ?>" required>
                            <span class="description"><?php echo esc_html__('Unique identifier. Use only lowercase letters, numbers, and underscores.', 'lm-certificate-publisher'); ?></span>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="field_type"><?php echo esc_html__('Field Type', 'lm-certificate-publisher'); ?> *</label></th>
                        <td>
                            <select name="field_type" id="field_type" required>
                                <option value="text"><?php echo esc_html__('Text', 'lm-certificate-publisher'); ?></option>
                                <option value="number"><?php echo esc_html__('Number', 'lm-certificate-publisher'); ?></option>
                                <option value="url"><?php echo esc_html__('URL', 'lm-certificate-publisher'); ?></option>
                                <option value="date"><?php echo esc_html__('Date', 'lm-certificate-publisher'); ?></option>
                                <option value="image"><?php echo esc_html__('Image Upload', 'lm-certificate-publisher'); ?></option>
                                <option value="file"><?php echo esc_html__('File Upload', 'lm-certificate-publisher'); ?></option>
                            </select>
                            <span class="description"><?php echo esc_html__('Select the type of data this field will store', 'lm-certificate-publisher'); ?></span>
                        </td>
                    </tr>
                </table>

                <div class="lmcp-form-actions">
                    <button type="submit" class="lmcp-button lmcp-button-primary"><?php echo esc_html__('Add Field', 'lm-certificate-publisher'); ?></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Existing Fields Card -->
    <div class="lmcp-card">
        <div class="lmcp-card-header">
            <h2><?php echo esc_html__('Existing Custom Fields', 'lm-certificate-publisher'); ?></h2>
        </div>
        <div class="lmcp-card-body" style="padding: 0;">
            <?php $lmcp_custom_fields = get_option('lmcp_custom_fields', array()); ?>

            <form id="lmcp-field-order-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="lmcp_save_field_order">
                <?php wp_nonce_field('lmcp_save_field', 'lmcp_field_nonce'); ?>

                <?php if (!empty($lmcp_custom_fields)) : ?>
                    <table class="lmcp-data-table">
                        <thead>
                            <tr>
                                <th style="width: 40px; text-align:center;"><?php echo esc_html__('Move', 'lm-certificate-publisher'); ?></th>
                                <th><?php echo esc_html__('Field Name', 'lm-certificate-publisher'); ?></th>
                                <th style="width: 220px;"><?php echo esc_html__('Field Slug (Click to copy)', 'lm-certificate-publisher'); ?></th>
                                <th style="width: 120px;"><?php echo esc_html__('Type', 'lm-certificate-publisher'); ?></th>
                                <th style="width: 100px;"><?php echo esc_html__('Action', 'lm-certificate-publisher'); ?></th>
                            </tr>
                        </thead>
                        <tbody id="lmcp-sortable-fields">
                        <?php foreach ($lmcp_custom_fields as $lmcp_index => $lmcp_field) : ?>
                            <?php
                                $lmcp_delete_nonce = wp_create_nonce( 'lmcp_delete_field_' . $lmcp_field['slug'] );
                                $lmcp_delete_url = admin_url('admin.php?page=lmcp_custom_fields&action=delete_field&field_slug=' . $lmcp_field['slug'] . '&_wpnonce=' . $lmcp_delete_nonce);
                            ?>
                            <tr data-slug="<?php echo esc_attr($lmcp_field['slug']); ?>">
                                <td class="lmcp-sort-handle">&#x2630;</td>
                                <td>
                                    <strong><?php echo esc_html($lmcp_field['name']); ?></strong>
                                    <input type="hidden" name="field_order[]" value="<?php echo esc_attr($lmcp_field['slug']); ?>">
                                </td>
                                <td>
                                    <code class="lmcp-copy-sllug" title="<?php echo esc_attr__('Click to copy', 'lm-certificate-publisher'); ?>"><?php echo esc_html($lmcp_field['slug']); ?></code>
                                </td>
                                <td><?php echo esc_html(ucfirst($lmcp_field['type'])); ?></td>
                                <td>
                                    <a href="<?php echo esc_url($lmcp_delete_url); ?>" class="lmcp-table-actions lmcp-delete" onclick="return confirm('<?php echo esc_js(__('Are you sure you want to delete this field? This action cannot be undone.', 'lm-certificate-publisher')); ?>');">
                                        <?php echo esc_html__('Delete', 'lm-certificate-publisher'); ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                     <div class="lmcp-card-body" style="border-top: 1px solid #f0f0f1;">
                        <button type="submit" class="lmcp-button lmcp-button-primary"><?php echo esc_html__('Save Fields Order', 'lm-certificate-publisher'); ?></button>
                    </div>
                <?php else : ?>
                    <div class="lmcp-empty-state">
                        <div class="lmcp-empty-state-icon">⚙️</div>
                        <h3><?php echo esc_html__('No Custom Fields Yet', 'lm-certificate-publisher'); ?></h3>
                        <p><?php echo esc_html__('Create your first custom field to start collecting additional certificate data', 'lm-certificate-publisher'); ?></p>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Pro Features Info -->
    <div class="lmcp-card lmcp-pro-card lmcp-pro-card-mt">
        <div class="lmcp-card-body">
            <div>
                <h3>ℹ️ <?php echo esc_html__('Looking for More Features?', 'lm-certificate-publisher'); ?></h3>
                <p><?php echo esc_html__('The Pro version adds CSV bulk import, PDF generation, QR code verification, email delivery, and Elementor templates.', 'lm-certificate-publisher'); ?></p>
            </div>
            <a href="https://lmwebdesigners.com/plugin/lm-certifypress-students-certificates-results/" target="_blank" rel="noopener noreferrer" class="lmcp-button lmcp-button-secondary"><?php echo esc_html__('Learn More', 'lm-certificate-publisher'); ?></a>
        </div>
    </div>

</div>