<?php
/**
 * Renders meta box fields for the PostMeta framework.
 *
 * Field definition keys (all optional except type):
 * - type        text | textarea | number | date | select | image | color_picker | group, or
 *               notice ('text', optional 'when' callable( $post )): a note, not saved
 * - label, desc, placeholder, default, options (select)
 * - control     For selects: 'choice' (cards, with 'icons' => [ value => svg ]) or 'toggle'
 *               (segmented). Selects with only default / on / off become a toggle on their own.
 * - unit        Shown after a number input, e.g. 'px'.
 * - tab         Tab slug, when the box defines 'tabs' => [ slug => [ label, dashicon ] ].
 * - show_if     [ sibling_key => [ values ] ]: shown only while that field has one of the values.
 * - post_types  Only on these post types.
 * - inherit     callable( $post ): the label of the value used when this field is left on "default".
 *
 * Values and input names are the same as before, so saved meta keeps working.
 *
 * @package RadiusHotelCore
 */

namespace RadiusHotelCore\Framework\Postmeta;

defined( 'ABSPATH' ) || exit;

class MetaFields {

	/**
	 * Render a set of fields. A `group` field stores its children as one array meta value.
	 *
	 * @param array $fields
	 * @param int   $post_id
	 * @param array $tabs [ slug => [ label, dashicon ] ]
	 *
	 * @return void
	 */
	public static function display_fields( $fields, $post_id, $tabs = [] ) {
		$post  = get_post( $post_id );
		$rows  = []; // tab => html
		$order = array_keys( $tabs );

		foreach ( $fields as $key => $field ) {
			if ( 'group' === ( $field['type'] ?? '' ) ) {
				$saved = get_post_meta( $post_id, $key, true );
				$saved = is_array( $saved ) ? $saved : [];
				foreach ( (array) ( $field['value'] ?? [] ) as $child_key => $child ) {
					$tab                = isset( $tabs[ $child['tab'] ?? '' ] ) ? $child['tab'] : ( $order[0] ?? '' );
					$rows[ $tab ][] = self::row( $key . '[' . $child_key . ']', $child_key, $child, $saved[ $child_key ] ?? null, $post );
				}
			} else {
				$tab                = isset( $tabs[ $field['tab'] ?? '' ] ) ? $field['tab'] : ( $order[0] ?? '' );
				$rows[ $tab ][] = self::row( $key, $key, $field, get_post_meta( $post_id, $key, true ), $post );
			}
		}

		$tabs = array_filter( $tabs, fn( $slug ) => ! empty( array_filter( $rows[ $slug ] ?? [] ) ), ARRAY_FILTER_USE_KEY );

		echo '<div class="nzm' . ( $tabs ? ' has-tabs' : '' ) . '" data-nzm>';
		if ( $tabs ) {
			echo '<div class="nzm-head"><p class="nzm-status" data-nzm-status data-none="' . esc_attr__( 'Using the site defaults from the Customizer.', 'radiushotel-core' ) . '" data-one="' . esc_attr__( '1 setting differs from the site defaults.', 'radiushotel-core' ) . '" data-many="' . esc_attr__( '%d settings differ from the site defaults.', 'radiushotel-core' ) . '"></p>';
			echo '<button type="button" class="nzm-reset-all" data-nzm-reset-all><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10a6 6 0 1 0 1.8-4.3M4 3.5v3.2h3.2" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>' . esc_html__( 'Reset all', 'radiushotel-core' ) . '</button></div>';
			echo '<div class="nzm-body"><div class="nzm-tabs" role="tablist" aria-orientation="vertical">';
			$first = true;
			foreach ( $tabs as $slug => $tab ) {
				printf(
					'<button type="button" role="tab" class="nzm-tab" id="nzm-tab-%1$s" aria-controls="nzm-panel-%1$s" aria-selected="%2$s" tabindex="%3$s" data-nzm-tab="%1$s"><span class="dashicons %4$s" aria-hidden="true"></span><span class="nzm-tab-label">%5$s</span><span class="nzm-count" data-nzm-count hidden></span></button>',
					esc_attr( $slug ),
					$first ? 'true' : 'false',
					$first ? '0' : '-1',
					esc_attr( $tab[1] ?? 'dashicons-admin-generic' ),
					esc_html( $tab[0] ?? $slug )
				);
				$first = false;
			}
			echo '</div><div class="nzm-panels">';
			$first = true;
			foreach ( $tabs as $slug => $tab ) {
				printf( '<section class="nzm-panel" role="tabpanel" id="nzm-panel-%1$s" aria-labelledby="nzm-tab-%1$s" data-nzm-panel="%1$s"%2$s>', esc_attr( $slug ), $first ? '' : ' hidden' );
				printf( '<h3 class="nzm-panel-title">%s</h3>', esc_html( $tab[0] ?? $slug ) );
				echo implode( '', $rows[ $slug ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in row().
				echo '</section>';
				$first = false;
			}
			echo '</div></div>';
		} else {
			echo implode( '', array_merge( ...array_values( $rows ?: [ [] ] ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in row().
		}
		echo '</div>';
	}

	/**
	 * One field row.
	 *
	 * @param string     $name  Input name.
	 * @param string     $key   Field key (for show_if).
	 * @param array      $field Field definition.
	 * @param mixed|null $value Saved value; the field default is used when empty.
	 * @param \WP_Post   $post
	 *
	 * @return string
	 */
	private static function row( $name, $key, $field, $value, $post ) {
		$type = $field['type'] ?? 'text';
		if ( 'notice' === $type ) { // Information only: never saved.
			if ( isset( $field['when'] ) && is_callable( $field['when'] ) && ! call_user_func( $field['when'], $post ) ) {
				return '';
			}
			return '<div class="nzm-notice"><span class="dashicons dashicons-info-outline" aria-hidden="true"></span><p>' . wp_kses_post( $field['text'] ?? '' ) . '</p></div>';
		}
		if ( ! method_exists( __CLASS__, 'field_' . $type ) ) {
			return '';
		}
		if ( ! empty( $field['post_types'] ) && $post && ! in_array( $post->post_type, (array) $field['post_types'], true ) ) {
			return '';
		}
		$default = (string) ( $field['default'] ?? '' );
		if ( 'number' === $type && ! is_numeric( $default ) ) {
			$default = '';
		}
		if ( null === $value || '' === $value ) {
			$value = $default;
		}
		if ( 'select' === $type && empty( $field['control'] ) && self::is_toggle( $field ) ) {
			$field['control'] = 'toggle';
		}
		$field['inherited'] = isset( $field['inherit'] ) && is_callable( $field['inherit'] ) ? (string) call_user_func( $field['inherit'], $post ) : '';

		$id      = 'nzm-' . sanitize_html_class( str_replace( [ '[', ']' ], '-', $name ) );
		$control = $field['control'] ?? $type;
		$attrs   = ' data-nzm-field="' . esc_attr( $key ) . '" data-default="' . esc_attr( $default ) . '"';
		if ( ! empty( $field['show_if'] ) ) {
			$attrs .= ' data-show-if="' . esc_attr( wp_json_encode( $field['show_if'] ) ) . '"';
		}
		$grouped = in_array( $control, [ 'choice', 'toggle' ], true );

		ob_start();
		echo '<div class="nzm-field nzm-is-' . esc_attr( $control ) . '"' . $attrs . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		if ( ! empty( $field['label'] ) ) {
			echo '<div class="nzm-label">';
			if ( $grouped ) {
				echo '<span class="nzm-label-text" id="' . esc_attr( $id ) . '-label">' . esc_html( $field['label'] ) . '</span>';
			} else {
				echo '<label class="nzm-label-text" for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label>';
			}
			printf(
				'<button type="button" class="nzm-reset" data-nzm-reset title="%1$s" aria-label="%2$s"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10a6 6 0 1 0 1.8-4.3M4 3.5v3.2h3.2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></button>',
				esc_attr__( 'Back to the site default', 'radiushotel-core' ),
				/* translators: %s: field label */
				esc_attr( sprintf( __( 'Reset %s', 'radiushotel-core' ), $field['label'] ) )
			);
			echo '</div>';
		}
		echo '<div class="nzm-control">';
		if ( 'choice' === $control ) {
			self::control_choice( $name, $id, $field, $value );
		} elseif ( 'toggle' === $control ) {
			self::control_toggle( $name, $id, $field, $value );
		} else {
			call_user_func( [ __CLASS__, 'field_' . $type ], $name, $id, $field, $value );
		}
		if ( ! empty( $field['desc'] ) ) {
			echo '<p class="nzm-desc">' . wp_kses_post( $field['desc'] ) . '</p>';
		}
		echo '</div></div>';

		return (string) ob_get_clean();
	}

	/** A select whose options are only default / on / off. */
	private static function is_toggle( $field ) {
		$keys = array_map( 'strval', array_keys( (array) ( $field['options'] ?? [] ) ) );
		sort( $keys );
		return [ 'default', 'off', 'on' ] === $keys;
	}

	/** "Site default · Right Sidebar" */
	private static function default_label( $label, $field ) {
		$label = preg_replace( '/^default from customizer$/i', __( 'Site default', 'radiushotel-core' ), (string) $label );
		return $field['inherited'] ? $label . ' · ' . $field['inherited'] : $label;
	}

	private static function control_toggle( $name, $id, $field, $value ) {
		$labels = [ 'default' => __( 'Default', 'radiushotel-core' ), 'on' => __( 'On', 'radiushotel-core' ), 'off' => __( 'Off', 'radiushotel-core' ) ];
		echo '<div class="nzm-seg" role="radiogroup" aria-labelledby="' . esc_attr( $id ) . '-label">';
		foreach ( (array) ( $field['options'] ?? [] ) as $option => $label ) {
			$option = (string) $option;
			$text   = $labels[ $option ] ?? $label;
			$title  = 'default' === $option ? self::default_label( $label, $field ) : $text;
			printf(
				'<label class="nzm-seg-item" title="%5$s"><input type="radio" name="%1$s" value="%2$s"%3$s><span>%4$s</span></label>',
				esc_attr( $name ),
				esc_attr( $option ),
				checked( (string) $value, $option, false ),
				esc_html( $text ),
				esc_attr( $title )
			);
		}
		echo '</div>';
		if ( $field['inherited'] ) {
			/* translators: %s: the site default, e.g. "On" */
			echo '<span class="nzm-inherit">' . esc_html( sprintf( __( 'Site default: %s', 'radiushotel-core' ), $field['inherited'] ) ) . '</span>';
		}
	}

	private static function control_choice( $name, $id, $field, $value ) {
		echo '<div class="nzm-cards" role="radiogroup" aria-labelledby="' . esc_attr( $id ) . '-label">';
		foreach ( (array) ( $field['options'] ?? [] ) as $option => $label ) {
			$option = (string) $option;
			$is_def = 'default' === $option;
			printf(
				'<label class="nzm-card"><input type="radio" name="%1$s" value="%2$s"%3$s><span class="nzm-card-art">%4$s</span><span class="nzm-card-label">%5$s</span>%6$s</label>',
				esc_attr( $name ),
				esc_attr( $option ),
				checked( (string) $value, $option, false ),
				$field['icons'][ $option ] ?? '', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG from the field definition.
				esc_html( $is_def ? __( 'Site default', 'radiushotel-core' ) : $label ),
				$is_def && $field['inherited'] ? '<span class="nzm-card-sub">' . esc_html( $field['inherited'] ) . '</span>' : ''
			);
		}
		echo '</div>';
	}

	private static function field_text( $name, $id, $field, $value ) {
		printf(
			'<input type="text" class="nzm-input" name="%1$s" id="%2$s" value="%3$s" placeholder="%4$s" />',
			esc_attr( $name ),
			esc_attr( $id ),
			esc_attr( $value ),
			esc_attr( $field['placeholder'] ?? '' )
		);
	}

	private static function field_date( $name, $id, $field, $value ) {
		printf(
			'<input type="date" class="nzm-input nzm-input-short" name="%1$s" id="%2$s" value="%3$s" />',
			esc_attr( $name ),
			esc_attr( $id ),
			esc_attr( $value )
		);
	}

	private static function field_textarea( $name, $id, $field, $value ) {
		printf(
			'<textarea class="nzm-input" rows="3" name="%1$s" id="%2$s" placeholder="%4$s">%3$s</textarea>',
			esc_attr( $name ),
			esc_attr( $id ),
			esc_textarea( $value ),
			esc_attr( $field['placeholder'] ?? '' )
		);
	}

	private static function field_number( $name, $id, $field, $value ) {
		$placeholder = $field['placeholder'] ?? ( $field['inherited'] ?: __( 'Default', 'radiushotel-core' ) );
		printf(
			'<span class="nzm-number"><input type="number" step="any" min="0" class="nzm-input" name="%1$s" id="%2$s" value="%3$s" placeholder="%4$s" />%5$s</span>',
			esc_attr( $name ),
			esc_attr( $id ),
			esc_attr( is_numeric( $value ) ? $value : '' ),
			esc_attr( $placeholder ),
			! empty( $field['unit'] ) ? '<span class="nzm-unit">' . esc_html( $field['unit'] ) . '</span>' : ''
		);
	}

	private static function field_select( $name, $id, $field, $value ) {
		printf( '<select class="nzm-select" name="%1$s" id="%2$s">', esc_attr( $name ), esc_attr( $id ) );
		foreach ( (array) ( $field['options'] ?? [] ) as $option => $label ) {
			printf(
				'<option value="%1$s"%2$s>%3$s</option>',
				esc_attr( $option ),
				selected( (string) $value, (string) $option, false ),
				esc_html( 'default' === (string) $option ? self::default_label( $label, $field ) : $label )
			);
		}
		echo '</select>';
	}

	private static function field_color_picker( $name, $id, $field, $value ) {
		printf(
			'<input type="text" class="radiushotel-metabox-colorpicker" name="%1$s" id="%2$s" value="%3$s" />',
			esc_attr( $name ),
			esc_attr( $id ),
			esc_attr( $value )
		);
	}

	private static function field_image( $name, $id, $field, $value ) {
		$url = $value ? wp_get_attachment_image_url( (int) $value, 'medium' ) : '';
		?>
		<div class="radiushotel-metabox-image nzm-image<?php echo $url ? ' has-image' : ''; ?>">
			<input type="hidden" name="<?php echo esc_attr( $name ); ?>" id="<?php echo esc_attr( $id ); ?>" value="<?php echo esc_attr( $value ); ?>" class="radiushotel-metabox-image-id" />
			<button type="button" class="nzm-image-drop radiushotel-metabox-image-select">
				<img src="<?php echo esc_url( (string) $url ); ?>" alt="" class="radiushotel-metabox-image-preview" />
				<span class="nzm-image-empty"><span class="dashicons dashicons-format-image" aria-hidden="true"></span><?php esc_html_e( 'Choose image', 'radiushotel-core' ); ?></span>
			</button>
			<span class="nzm-image-actions">
				<button type="button" class="button-link radiushotel-metabox-image-select"><?php esc_html_e( 'Replace', 'radiushotel-core' ); ?></button>
				<button type="button" class="button-link button-link-delete radiushotel-metabox-image-remove"><?php esc_html_e( 'Remove', 'radiushotel-core' ); ?></button>
			</span>
		</div>
		<?php
	}
}
