<?php
/**
 * WordPress stubs for plugin unit and integration tests.
 *
 * @package CodeSoup\ACFAdminCategories\Tests
 */

declare(strict_types=1);

if ( ! function_exists( 'codesoup_aac_test_reset' ) ) {
	/**
	 * Reset global test fixtures.
	 */
	function codesoup_aac_test_reset(): void {
		$GLOBALS['codesoup_aac_post_meta']     = array();
		$GLOBALS['codesoup_aac_terms']         = array();
		$GLOBALS['codesoup_aac_options']       = array();
		$GLOBALS['codesoup_aac_transients']    = array();
		$GLOBALS['codesoup_aac_actions']       = array();
		$GLOBALS['codesoup_aac_filters']       = array();
		$GLOBALS['codesoup_aac_user_caps']     = array(
			'edit_post'         => true,
			'manage_options'    => true,
			'activate_plugins'  => true,
		);
		$GLOBALS['codesoup_aac_is_admin']      = true;
		$GLOBALS['codesoup_aac_current_screen'] = null;
		$GLOBALS['codesoup_aac_nonce_valid']   = true;
		$GLOBALS['codesoup_aac_taxonomies']    = array();
		$GLOBALS['codesoup_aac_wpdb_results']  = array();
	}

	codesoup_aac_test_reset();
}

if ( ! function_exists( '__' ) ) {
	function __( string $text, ?string $domain = null ): string {
		return $text;
	}
}

if ( ! function_exists( '_x' ) ) {
	function _x( string $text, string $context, ?string $domain = null ): string {
		return $text;
	}
}

if ( ! function_exists( 'esc_html__' ) ) {
	function esc_html__( string $text, ?string $domain = null ): string {
		return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
	}
}

if ( ! function_exists( 'esc_html' ) ) {
	function esc_html( string $text ): string {
		return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
	}
}

if ( ! function_exists( 'esc_attr' ) ) {
	function esc_attr( string $text ): string {
		return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
	}
}

if ( ! function_exists( 'esc_url' ) ) {
	function esc_url( string $url ): string {
		return $url;
	}
}

if ( ! function_exists( 'sanitize_key' ) ) {
	function sanitize_key( string $key ): string {
		return strtolower( preg_replace( '/[^a-z0-9_\-]/', '', $key ) ?? '' );
	}
}

if ( ! function_exists( 'sanitize_text_field' ) ) {
	function sanitize_text_field( string $text ): string {
		return trim( strip_tags( $text ) );
	}
}

if ( ! function_exists( 'sanitize_title' ) ) {
	function sanitize_title( string $title ): string {
		$title = strtolower( $title );
		$title = preg_replace( '/[^a-z0-9\-]+/', '-', $title ) ?? '';
		return trim( $title, '-' );
	}
}

if ( ! function_exists( 'absint' ) ) {
	function absint( $value ): int {
		return abs( (int) $value );
	}
}

if ( ! function_exists( 'wp_unslash' ) ) {
	/**
	 * @param mixed $value Value.
	 * @return mixed
	 */
	function wp_unslash( $value ) {
		if ( is_array( $value ) ) {
			return array_map( 'wp_unslash', $value );
		}
		return is_string( $value ) ? stripslashes( $value ) : $value;
	}
}

if ( ! function_exists( 'add_action' ) ) {
	function add_action( string $hook, $callback, int $priority = 10, int $accepted_args = 1 ): void {
		$GLOBALS['codesoup_aac_actions'][ $hook ][] = $callback;
	}
}

if ( ! function_exists( 'add_filter' ) ) {
	function add_filter( string $hook, $callback, int $priority = 10, int $accepted_args = 1 ): bool {
		$GLOBALS['codesoup_aac_filters'][ $hook ][] = $callback;
		return true;
	}
}

if ( ! function_exists( 'apply_filters' ) ) {
	/**
	 * @param mixed $value Value.
	 * @return mixed
	 */
	function apply_filters( string $hook, $value, ...$args ) {
		$callbacks = $GLOBALS['codesoup_aac_filters'][ $hook ] ?? array();
		foreach ( $callbacks as $callback ) {
			$value = $callback( $value, ...$args );
		}
		return $value;
	}
}

if ( ! function_exists( 'is_admin' ) ) {
	function is_admin(): bool {
		return (bool) $GLOBALS['codesoup_aac_is_admin'];
	}
}

if ( ! function_exists( 'maybe_unserialize' ) ) {
	/**
	 * @param mixed $data Data.
	 * @return mixed
	 */
	function maybe_unserialize( $data ) {
		if ( ! is_string( $data ) ) {
			return $data;
		}
		$unserialized = @unserialize( $data );
		return false === $unserialized ? $data : $unserialized;
	}
}

if ( ! function_exists( 'wp_verify_nonce' ) ) {
	function wp_verify_nonce( string $nonce, string $action ) {
		unset( $nonce, $action );
		return ! empty( $GLOBALS['codesoup_aac_nonce_valid'] ) ? 1 : false;
	}
}

if ( ! function_exists( 'current_user_can' ) ) {
	function current_user_can( string $capability, ...$args ): bool {
		unset( $args );
		return ! empty( $GLOBALS['codesoup_aac_user_caps'][ $capability ] );
	}
}

if ( ! function_exists( 'get_post_meta' ) ) {
	function get_post_meta( int $post_id, string $key = '', bool $single = false ) {
		$meta = $GLOBALS['codesoup_aac_post_meta'][ $post_id ] ?? array();
		if ( '' === $key ) {
			return $meta;
		}
		if ( ! isset( $meta[ $key ] ) ) {
			return $single ? '' : array();
		}
		return $single ? $meta[ $key ] : array( $meta[ $key ] );
	}
}

if ( ! function_exists( 'update_post_meta' ) ) {
	/**
	 * @param mixed $value Meta value.
	 */
	function update_post_meta( int $post_id, string $key, $value ): bool {
		$GLOBALS['codesoup_aac_post_meta'][ $post_id ][ $key ] = $value;
		return true;
	}
}

if ( ! function_exists( 'delete_post_meta' ) ) {
	function delete_post_meta( int $post_id, string $key ): bool {
		unset( $GLOBALS['codesoup_aac_post_meta'][ $post_id ][ $key ] );
		return true;
	}
}

if ( ! function_exists( 'get_option' ) ) {
	function get_option( string $option, $default = false ) {
		return $GLOBALS['codesoup_aac_options'][ $option ] ?? $default;
	}
}

if ( ! function_exists( 'update_option' ) ) {
	function update_option( string $option, $value, $autoload = null ): bool {
		unset( $autoload );
		$GLOBALS['codesoup_aac_options'][ $option ] = $value;
		return true;
	}
}

if ( ! function_exists( 'delete_transient' ) ) {
	function delete_transient( string $transient ): bool {
		unset( $GLOBALS['codesoup_aac_transients'][ $transient ] );
		return true;
	}
}

if ( ! function_exists( 'get_terms' ) ) {
	/**
	 * @param array<string,mixed> $args Args.
	 * @return array<int, object>|object
	 */
	function get_terms( array $args = array() ) {
		$taxonomy = $args['taxonomy'] ?? '';
		$terms      = array_values( array_filter(
			$GLOBALS['codesoup_aac_terms'],
			static function ( $term ) use ( $taxonomy, $args ) {
				if ( $taxonomy && $term->taxonomy !== $taxonomy ) {
					return false;
				}
				if ( isset( $args['include'] ) && is_array( $args['include'] ) ) {
					return in_array( (int) $term->term_id, array_map( 'intval', $args['include'] ), true );
				}
				return true;
			}
		) );
		return $terms;
	}
}

if ( ! function_exists( 'get_term' ) ) {
	function get_term( $term, ?string $taxonomy = null ) {
		$id = (int) $term;
		foreach ( $GLOBALS['codesoup_aac_terms'] as $stored ) {
			if ( (int) $stored->term_id === $id ) {
				if ( null !== $taxonomy && $stored->taxonomy !== $taxonomy ) {
					continue;
				}
				return $stored;
			}
		}
		return null;
	}
}

if ( ! function_exists( 'is_wp_error' ) ) {
	function is_wp_error( $thing ): bool {
		return $thing instanceof WP_Error;
	}
}

if ( ! function_exists( 'get_post_type' ) ) {
	function get_post_type( $post = null ): string {
		unset( $post );
		return 'acf-field-group';
	}
}

if ( ! function_exists( 'plugins_url' ) ) {
	function plugins_url( string $path = '', string $plugin = '' ): string {
		unset( $plugin );
		return 'https://example.test/wp-content/plugins/acf-admin-categories/' . ltrim( $path, '/' );
	}
}

if ( ! function_exists( 'plugin_basename' ) ) {
	function plugin_basename( string $file ): string {
		return 'acf-admin-categories/' . ltrim( $file, '/' );
	}
}

if ( ! function_exists( 'load_plugin_textdomain' ) ) {
	function load_plugin_textdomain( string $domain, bool $deprecated = false, string $plugin_rel_path = '' ): bool {
		$GLOBALS['codesoup_aac_textdomain_load'] = compact( 'domain', 'deprecated', 'plugin_rel_path' );
		return true;
	}
}

if ( ! function_exists( 'register_taxonomy' ) ) {
	function register_taxonomy( string $taxonomy, $object_type, array $args = array() ): void {
		$GLOBALS['codesoup_aac_taxonomies'][ $taxonomy ] = compact( 'object_type', 'args' );
	}
}

if ( ! function_exists( 'get_current_screen' ) ) {
	function get_current_screen() {
		return $GLOBALS['codesoup_aac_current_screen'];
	}
}

if ( ! function_exists( 'admin_url' ) ) {
	function admin_url( string $path = '' ): string {
		return 'https://example.test/wp-admin/' . ltrim( $path, '/' );
	}
}

if ( ! function_exists( 'add_query_arg' ) ) {
	function add_query_arg( array $args, string $url ): string {
		$separator = str_contains( $url, '?' ) ? '&' : '?';
		return $url . $separator . http_build_query( $args );
	}
}

if ( ! function_exists( 'selected' ) ) {
	function selected( $selected, $current, bool $echo = true ): string {
		$result = (string) $selected === (string) $current ? ' selected="selected"' : '';
		if ( $echo ) {
			return $result;
		}
		return $result;
	}
}

if ( ! function_exists( 'checked' ) ) {
	function checked( $checked, $current, bool $echo = true ): string {
		$result = (string) $checked === (string) $current ? ' checked="checked"' : '';
		if ( $echo ) {
			return $result;
		}
		return $result;
	}
}

if ( ! function_exists( 'wp_kses' ) ) {
	function wp_kses( string $string, array $allowed_html ): string {
		unset( $allowed_html );
		return $string;
	}
}

if ( ! function_exists( 'untrailingslashit' ) ) {
	function untrailingslashit( string $string ): string {
		return rtrim( $string, '/\\' );
	}
}

if ( ! function_exists( 'trailingslashit' ) ) {
	function trailingslashit( string $string ): string {
		return untrailingslashit( $string ) . '/';
	}
}

if ( ! function_exists( 'error_log' ) ) {
	function error_log( string $message ): void {
		$GLOBALS['codesoup_aac_error_log'][] = $message;
	}
}

if ( ! class_exists( 'WP_Error' ) ) {
	class WP_Error {
		public string $code;

		public function __construct( string $code, string $message = '' ) {
			unset( $message );
			$this->code = $code;
		}
	}
}

if ( ! class_exists( 'WP_Screen' ) ) {
	class WP_Screen {
		public string $id;

		public function __construct( string $id ) {
			$this->id = $id;
		}
	}
}

if ( ! class_exists( 'WP_Query' ) ) {
	class WP_Query {
		private bool $main_query = true;
		/** @var array<string,mixed> */
		private array $vars = array();

		public function is_main_query(): bool {
			return $this->main_query;
		}

		public function set_main_query( bool $main ): void {
			$this->main_query = $main;
		}

		/**
		 * @param mixed $value Value.
		 */
		public function set( string $key, $value ): void {
			$this->vars[ $key ] = $value;
		}

		/**
		 * @return mixed
		 */
		public function get( string $key ) {
			return $this->vars[ $key ] ?? null;
		}
	}
}

if ( ! class_exists( 'wpdb' ) ) {
	class wpdb {
		public string $postmeta = 'wp_postmeta';

		public string $posts = 'wp_posts';

		public string $terms = 'wp_terms';

		/** @var array<int, object> */
		public array $mock_results = array();

		/**
		 * @param mixed ...$args Args.
		 */
		public function prepare( string $query, ...$args ): string {
			unset( $args );
			return $query;
		}

		/**
		 * @return array<int, object>
		 */
		public function get_results( string $query ): array {
			unset( $query );
			return $this->mock_results;
		}
	}
}

if ( ! isset( $GLOBALS['wpdb'] ) ) {
	$GLOBALS['wpdb'] = new wpdb();
}