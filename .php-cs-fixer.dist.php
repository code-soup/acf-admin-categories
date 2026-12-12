<?php
/**
 * PHP CS Fixer configuration aligned with WordPress-style PHP in this plugin.
 *
 * @package CodeSoup\ACFAdminCategories
 */

declare(strict_types=1);

$finder = PhpCsFixer\Finder::create()
	->in( __DIR__ . '/includes' )
	->name( '*.php' )
	->notName( 'index.php' );

return ( new PhpCsFixer\Config() )
	->setRiskyAllowed( true )
	->setRules(
		array(
			'@PhpCsFixer'               => false,
			'array_syntax'              => array( 'syntax' => 'long' ),
			'binary_operator_spaces'    => array( 'default' => 'align_single_space_minimal' ),
			'blank_line_before_statement' => array( 'statements' => array( 'return' ) ),
			'cast_spaces'               => true,
			'concat_space'              => array( 'spacing' => 'one' ),
			'indentation_type'          => true,
			'line_ending'               => true,
			'lowercase_keywords'        => true,
			'method_argument_space'     => array(
				'on_multiline' => 'ensure_fully_multiline',
			),
			'no_extra_blank_lines'      => true,
			'no_trailing_whitespace'    => true,
			'no_unused_imports'         => true,
			'ordered_imports'           => array( 'sort_algorithm' => 'alpha' ),
			'single_quote'              => true,
			'trailing_comma_in_multiline' => array( 'elements' => array( 'arrays' ) ),
			'visibility_required'       => array(
				'elements' => array( 'method', 'property' ),
			),
		)
	)
	->setIndent( "\t" )
	->setFinder( $finder );