<?php
/**
 * Extra psalm
 * Not meant to be included in any bootstrap
 */
namespace {

		/**
		 * Wrongly defined in wordpress-stubs
		 * @param int|string $action
		 * @param string     $query_arg
		 * @phpstan-param -1|string $action
		 * @phpstan-return ($action is -1 ? 1|2|false : 1|2)
		 */                                                                                                    
		function check_admin_referer( $action = -1, $query_arg = '_wpnonce' ) {} 
}
