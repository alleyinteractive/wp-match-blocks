<?php
/**
 * Class file for BlockValidatorTest
 *
 * (c) Alley <info@alley.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * @package wp-match-blocks
 */

namespace Alley\WP\Tests\Unit\Validator;

use Alley\WP\Validator\Nonempty_Block;
use Laminas\Validator\Exception\InvalidArgumentException;
use Mantle\Testkit\Test_Case;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Unit tests for options handling in the base block validator.
 */
final class BlockValidatorTest extends Test_Case {
	/**
	 * Custom messages passed to `setOptions()` after construction are used.
	 */
	public function test_set_options_messages_after_construction() {
		$validator = new Nonempty_Block();
		$validator->setOptions( [ 'messages' => [ Nonempty_Block::EMPTY_BLOCK => 'Custom empty message.' ] ] );

		$this->assertFalse( $validator->isValid( self::empty_block() ) );
		$this->assertSame( [ Nonempty_Block::EMPTY_BLOCK => 'Custom empty message.' ], $validator->getMessages() );
	}

	/**
	 * Laminas options that can only be set in the constructor are rejected by `setOptions()`.
	 *
	 * @param string $name  Option name.
	 * @param mixed  $value Option value.
	 */
	#[DataProvider( 'data_constructor_only_options' )]
	public function test_set_options_rejects_constructor_only_options( string $name, $value ) {
		$validator = new Nonempty_Block();

		$this->expectException( InvalidArgumentException::class );

		$validator->setOptions( [ $name => $value ] );
	}

	/**
	 * Constructor-only options still work when passed to the constructor.
	 *
	 * @param string $name  Option name.
	 * @param mixed  $value Option value.
	 */
	#[DataProvider( 'data_constructor_only_options' )]
	public function test_constructor_accepts_constructor_only_options( string $name, $value ) {
		$validator = new Nonempty_Block( [ $name => $value ] );

		$this->assertFalse( $validator->isValid( self::empty_block() ) );
	}

	/**
	 * Data provider for Laminas options that only the constructor accepts.
	 *
	 * @return array
	 */
	public static function data_constructor_only_options() {
		return [
			'valueObscured'        => [ 'valueObscured', true ],
			'translatorEnabled'    => [ 'translatorEnabled', false ],
			'translatorTextDomain' => [ 'translatorTextDomain', 'alley' ],
		];
	}

	/**
	 * An empty block.
	 *
	 * @return array
	 */
	private static function empty_block() {
		return [
			'blockName'    => null,
			'attrs'        => [],
			'innerBlocks'  => [],
			'innerHTML'    => "\n\n",
			'innerContent' => [ "\n\n" ],
		];
	}
}
