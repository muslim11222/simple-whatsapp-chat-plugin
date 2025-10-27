<?php
/**
 * Plugin Name: Simple WhatsApp Chat Button
 * Description: Displays a floating WhatsApp chat icon at the bottom-right corner of your site to connect directly with you.
 * Version: 1.0
 * Author: RKC (Hoshino Shingo)
 * License: GPL2
 * Text Domain: simple-whatsapp-chat
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

if ( ! class_exists( 'Simple_WhatsApp_Chat' ) ) {

    class Simple_WhatsApp_Chat {

        private $phone_number = '01794222084'; // Change this to your WhatsApp number

        public function __construct() {
            add_action( 'wp_footer', array( $this, 'render_whatsapp_button' ) );
            add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ) );
        }

        // Enqueue basic styles for the floating button
        public function enqueue_styles() {
            wp_register_style( 'simple-whatsapp-chat-style', false );
            wp_enqueue_style( 'simple-whatsapp-chat-style' );

            $custom_css = "
                .whatsapp-chat-btn {
                    position: fixed;
                    bottom: 20px;
                    right: 20px;
                    background-color: #25D366;
                    color: #fff;
                    border-radius: 50%;
                    width: 60px;
                    height: 60px;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    font-size: 30px;
                    text-decoration: none;
                    box-shadow: 0 4px 6px rgba(0,0,0,0.2);
                    z-index: 9999;
                    transition: transform 0.3s ease;
                }
                .whatsapp-chat-btn:hover {
                    transform: scale(1.1);
                    background-color: #20b958;
                }
            ";
            wp_add_inline_style( 'simple-whatsapp-chat-style', $custom_css );
        }

        // Render the WhatsApp chat button
        public function render_whatsapp_button() {
            $number = preg_replace('/\D/', '', $this->phone_number);
            $link   = 'https://wa.me/' . $number;
            echo '<a href="' . esc_url( $link ) . '" class="whatsapp-chat-btn" target="_blank" aria-label="Chat on WhatsApp">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="white" viewBox="0 0 16 16">
                        <path d="M13.601 2.326A7.982 7.982 0 0 0 8.003.002C3.584.002.003 3.584.003 8.003c0 1.411.366 2.79 1.057 3.995L0 16l4.118-1.044a7.987 7.987 0 0 0 3.884 1.002h.004c4.418 0 7.999-3.582 7.999-8.001a7.949 7.949 0 0 0-2.404-5.631zM8.006 14.5a6.49 6.49 0 0 1-3.317-.9l-.237-.14-2.44.62.65-2.38-.153-.245a6.489 6.489 0 0 1-1.004-3.452c0-3.584 2.918-6.501 6.501-6.501a6.467 6.467 0 0 1 4.601 1.902 6.475 6.475 0 0 1 1.902 4.601c0 3.583-2.918 6.5-6.503 6.5zM11.61 9.383c-.195-.098-1.152-.568-1.332-.633-.18-.065-.312-.098-.444.098-.132.195-.509.632-.625.764-.115.132-.23.147-.425.049-.195-.098-.823-.304-1.567-.97a5.898 5.898 0 0 1-1.09-1.35c-.115-.195-.012-.3.086-.398.088-.087.195-.23.293-.345.098-.115.132-.195.195-.33.065-.132.033-.247-.016-.345-.049-.098-.444-1.07-.609-1.47-.16-.384-.324-.332-.444-.338h-.38c-.132 0-.345.049-.526.247-.18.195-.692.676-.692 1.65s.709 1.912.807 2.047c.098.132 1.394 2.128 3.385 2.982.473.204.841.326 1.128.418.474.151.904.13 1.245.079.38-.056 1.152-.469 1.316-.921.162-.455.162-.845.114-.921-.049-.078-.18-.13-.375-.228z"/>
                    </svg>
                </a>';
        }
    }

    new Simple_WhatsApp_Chat();
}
