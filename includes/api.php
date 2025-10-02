<?php
class VA_Newsletter_API {

    private $namespace = 'va-newsletter/v1';
    private $limit_time = 3600;
    
    public function __construct() {
        $this->register_routes();
    }

    public function register_routes() {
        register_rest_route( $this->namespace, '/subscribe', array(
            'methods' => 'POST',
            'callback' => array( $this, 'handle_subscription' ),
            'permission_callback' => '__return_true',
        ));
    }

    public function handle_subscription( WP_REST_Request $request ) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'newsletter';
        
        $email = sanitize_email( $request['email'] );
        $ip = $this->get_client_ip();

        $ip_transient_key = 'va_newsletter_ip_' . md5($ip);
        
        if ( get_transient( $ip_transient_key ) ) {
            return new WP_REST_Response( array( 
                'success' => false, 
                'message' => 'Por favor, aguarde para tentar novamente.' 
            ), 429 );
        }

        if ( ! is_email( $email ) ) {
            return new WP_REST_Response( array( 'success' => false, 'message' => 'E-mail inválido.' ), 400 );
        }

        $exists = $wpdb->get_var( $wpdb->prepare( 
            "SELECT email FROM $table_name WHERE email = %s", 
            $email 
        ) );
        
        if ( $exists ) {
            set_transient( $ip_transient_key, 'limited', $this->limit_time );
            return new WP_REST_Response( array( 'success' => true, 'message' => 'Você já está inscrito!' ), 200 );
        }

        $result = $wpdb->insert(
            $table_name,
            array(
                'email' => $email,
                'ip_address' => $ip,
                'registered_at' => current_time( 'mysql' ),
            ),
            array( '%s', '%s', '%s' )
        );

        if ( $result === false ) {
            return new WP_REST_Response( array( 'success' => false, 'message' => 'Erro ao salvar a inscrição.' ), 500 );
        }


        set_transient( $ip_transient_key, 'limited', $this->limit_time );

        return new WP_REST_Response( array( 
            'success' => true, 
            'message' => 'Inscrição realizada com sucesso!', 
            'ip' => $ip
        ), 201 );
    }

    private function get_client_ip() {
        if ( ! empty( $_SERVER['HTTP_CLIENT_IP'] ) ) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        
        return explode( ',', $ip )[0]; 
    }
}