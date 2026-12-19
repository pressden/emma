/**
 * ESLint config: the @wordpress/scripts defaults, with the flyout files
 * treated as classic browser scripts that share globals (no bundler).
 */
const wpScriptsConfig = require( '@wordpress/scripts/config/eslint.config.cjs' );

module.exports = [
	...wpScriptsConfig,
	{
		files: [ 'assets/js/**/*.js' ],
		languageOptions: {
			sourceType: 'script',
		},
	},
];
