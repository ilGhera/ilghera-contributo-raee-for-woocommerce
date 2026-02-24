<?php
/**
 * ilGhera Notice class extension
 *
 * @author ilGhera
 * @package ilghera-notice/
 * @since 1.0.1
 */

// Include the base class if not already included
if ( ! class_exists( 'Ilghera_Notice' ) ) {
    require_once plugin_dir_path( __FILE__ ) . 'class-ilghera-notice.php';
}

/* The extension */
if ( ! class_exists( 'WCCD_Notice' ) ) {

    /**
     * Class xxxx
     *
     * @since 1.1.0
     */
    class xxxx extends Ilghera_Notice {

        /**
         * The construct
         *
         * @return void
         */
        public function __construct() {

            $this->products[] = array(
                'name'   => '',
                'slug'   => '',
                'sign'   => '',
                'domain' => '',
            );

            add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );

            $this->check_license();

        }

    }

    // Instantiate only if not already done
    if ( ! isset( $GLOBALS['wccd_notice_instance'] ) ) {
        $GLOBALS['wccd_notice_instance'] = new WCCD_Notice();
    }

}

