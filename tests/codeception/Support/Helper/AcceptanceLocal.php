<?php

declare( strict_types = 1 );

namespace Tests\Support\Helper;

/**
 * Local acceptance environment module.
 * Methods are available via $I->method_name().
 */
class AcceptanceLocal extends AcceptanceEnvironmentModule {

	/**
	 * Environment identifier
	 */
	protected const REMOTE_OR_LOCAL = 'local';

	/**
	 * WP Post including: 1) an IMDb movie link in post, 2) IMDb widget, 3) inside-post movie
	 */
	protected const ADMIN_POST_ID_TESTS = '/wp-admin/post.php?post=4740&action=edit';

	/**
	 * AutoTitle widget test post
	 */
	protected const ADMIN_POST_AUTOTITLEWIDGET_ID = '/wp-admin/post.php?post=4767&action=edit';

	/**
	 * Expected bot-ban message
	 */
	protected const BAN_BOTS_MSG = 'prevented a bad request.';
}
