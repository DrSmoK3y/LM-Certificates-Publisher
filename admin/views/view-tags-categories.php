<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="wrap lmcp-admin-wrapper">

    <!-- Page Header -->
    <div class="lmcp-page-header">
        <div>
            <h1><?php echo esc_html__('Tags & Categories', 'lm-certificate-publisher'); ?></h1>
            <p class="lmcp-page-description"><?php echo esc_html__('Organize your certificates using categories and tags', 'lm-certificate-publisher'); ?></p>
        </div>
    </div>

    <!-- Information Notice -->
    <div class="lmcp-notice info">
        <?php echo esc_html__('Categories and tags help you organize and filter certificates. Use the WordPress standard interface to manage them.', 'lm-certificate-publisher'); ?>
    </div>

    <!-- Certificate Categories Card -->
    <div class="lmcp-card">
        <div class="lmcp-card-header">
            <h2><?php echo esc_html__('Certificate Categories', 'lm-certificate-publisher'); ?></h2>
        </div>
        <div class="lmcp-card-body">
            <p class="description"><?php echo esc_html__('Categories are hierarchical and help you group related certificates. Examples: "Diploma", "Completion Certificate", "Achievement Award"', 'lm-certificate-publisher'); ?></p>

            <div class="lmcp-action-links">
                <a href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy=lmc_certificate_category&post_type=lmc_certificate')); ?>" class="lmcp-button lmcp-button-primary"><?php echo esc_html__('Manage Categories', 'lm-certificate-publisher'); ?></a>
            </div>
        </div>
    </div>

    <!-- Certificate Tags Card -->
    <div class="lmcp-card">
        <div class="lmcp-card-header">
            <h2><?php echo esc_html__('Certificate Tags', 'lm-certificate-publisher'); ?></h2>
        </div>
        <div class="lmcp-card-body">
            <p class="description"><?php echo esc_html__('Tags are non-hierarchical and provide more specific labeling. Examples: "2024", "Online Course", "Advanced Level", "Professional Development"', 'lm-certificate-publisher'); ?></p>

            <div class="lmcp-action-links">
                <a href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy=lmc_certificate_tag&post_type=lmc_certificate')); ?>" class="lmcp-button lmcp-button-primary"><?php echo esc_html__('Manage Tags', 'lm-certificate-publisher'); ?></a>
            </div>
        </div>
    </div>

    <!-- Usage Tips Card -->
    <div class="lmcp-card">
        <div class="lmcp-card-header">
            <h2><?php echo esc_html__('Best Practices', 'lm-certificate-publisher'); ?></h2>
        </div>
        <div class="lmcp-card-body">
            <table class="lmcp-form-table">
                <tr>
                    <th style="width: 160px;"><?php echo esc_html__('Categories', 'lm-certificate-publisher'); ?></th>
                    <td>
                        <p style="margin: 0;"><?php echo esc_html__('Use categories for broad groupings that represent the main types of certificates you issue. Keep your category structure simple and logical.', 'lm-certificate-publisher'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th><?php echo esc_html__('Tags', 'lm-certificate-publisher'); ?></th>
                    <td>
                        <p style="margin: 0;"><?php echo esc_html__('Use tags for specific attributes like year, course name, skill level, or department. Tags are flexible and can be applied to multiple certificates.', 'lm-certificate-publisher'); ?></p>
                    </td>
                </tr>
                <tr>
                    <th><?php echo esc_html__('Search & Filter', 'lm-certificate-publisher'); ?></th>
                    <td>
                        <p style="margin: 0;"><?php echo esc_html__('Both categories and tags can be used in the front-end search form to help users find specific certificates quickly.', 'lm-certificate-publisher'); ?></p>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
