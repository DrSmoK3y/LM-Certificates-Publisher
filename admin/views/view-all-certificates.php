<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="wrap lmcp-admin-wrapper">

    <!-- Page Header -->
    <div class="lmcp-page-header">
        <div>
            <h1><?php echo esc_html__('All Certificates', 'lm-certificate-publisher'); ?></h1>
            <p class="lmcp-page-description"><?php echo esc_html__('Manage and view all certificate records', 'lm-certificate-publisher'); ?></p>
        </div>
        <div class="lmcp-header-actions">
            <a href="<?php echo esc_url(admin_url('admin.php?page=lmcp_add_certificate')); ?>" class="lmcp-button lmcp-button-primary"><?php echo esc_html__('Add New Certificate', 'lm-certificate-publisher'); ?></a>
        </div>
    </div>

    <?php
    $lmcp_message = filter_input( INPUT_GET, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS );
    if ( $lmcp_message === 'deleted' ) {
        echo '<div class="lmcp-notice success">' . esc_html__( 'Certificate has been deleted successfully.', 'lm-certificate-publisher' ) . '</div>';
    } elseif ( $lmcp_message === 'bulk_deleted' ) {
        echo '<div class="lmcp-notice success">' . esc_html__( 'Selected certificates have been deleted successfully.', 'lm-certificate-publisher' ) . '</div>';
    } elseif ( $lmcp_message === 'saved' ) {
        echo '<div class="lmcp-notice success">' . esc_html__( 'Certificate has been saved successfully.', 'lm-certificate-publisher' ) . '</div>';
    }
    ?>

    <div class="lmcp-certificates-list">
        <form method="get">
            <?php $lmcp_current_page = filter_input( INPUT_GET, 'page', FILTER_SANITIZE_FULL_SPECIAL_CHARS ); ?>
            <input type="hidden" name="page" value="<?php echo esc_attr( $lmcp_current_page ? $lmcp_current_page : 'lmcp_all_certificates' ); ?>" />
            <?php
            if( !class_exists('LMCP_Certificates_List_Table') ){
                 require_once LMCP_PLUGIN_PATH . 'admin/classes/class-certificates-list-table.php';
            }
            $lmcp_list_table = new LMCP_Certificates_List_Table();
            $lmcp_list_table->prepare_items();
            $lmcp_list_table->search_box(esc_html__('Search Certificates', 'lm-certificate-publisher'), 'certificate-search-input');
            $lmcp_list_table->views();
            $lmcp_list_table->display();
            ?>
        </form>
    </div>

    <!-- Pro Features Info -->
    <div class="lmcp-card lmcp-pro-card">
        <div class="lmcp-card-body">
            <div>
                <h3>ℹ️ <?php echo esc_html__('Looking for More Features?', 'lm-certificate-publisher'); ?></h3>
                <p><?php echo esc_html__('The Pro version adds PDF generation, QR code verification, email delivery, CSV bulk import, and Elementor templates.', 'lm-certificate-publisher'); ?></p>
            </div>
            <a href="https://lmwebdesigners.com/plugin/lm-certifypress-students-certificates-results/" target="_blank" rel="noopener noreferrer" class="lmcp-button lmcp-button-secondary"><?php echo esc_html__('Learn More', 'lm-certificate-publisher'); ?></a>
        </div>
    </div>

</div>