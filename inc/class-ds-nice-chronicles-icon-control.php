<?php
/**
 * Contrôle du Customizer : sélecteur d'icône Font Awesome 5
 * (grille avec recherche et catégories, saisie manuelle possible).
 *
 * La valeur enregistrée reste la même qu'avant : « solid fa-rocket »,
 * « regular fa-gem », « brands fa-facebook-f »…
 *
 * @package DS_Nice_Chronicles
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DS_Nice_Chronicles_Icon_Control extends WP_Customize_Control {

	/**
	 * Type du contrôle (doit correspondre au constructeur JS).
	 *
	 * @var string
	 */
	public $type = 'ds-icon';

	public function render_content() {
		$input_id = '_customize-input-' . $this->id;
		?>
		<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<?php if ( $this->description ) : ?>
			<span class="description customize-control-description"><?php echo wp_kses_post( $this->description ); ?></span>
		<?php endif; ?>

		<div class="ds-icon-picker">
			<div class="ds-icon-current">
				<span class="ds-icon-preview" aria-hidden="true"></span>
				<button type="button" class="button ds-icon-toggle" aria-expanded="false"><?php esc_html_e( 'Choose an icon', 'ds-nice-chronicles' ); ?></button>
				<button type="button" class="button-link ds-icon-clear"><?php esc_html_e( 'Remove', 'ds-nice-chronicles' ); ?></button>
			</div>

			<div class="ds-icon-panel" hidden>
				<div class="ds-icon-filters">
					<label class="screen-reader-text" for="<?php echo esc_attr( $input_id ); ?>-search"><?php esc_html_e( 'Search an icon', 'ds-nice-chronicles' ); ?></label>
					<input type="search" id="<?php echo esc_attr( $input_id ); ?>-search" class="ds-icon-search" placeholder="<?php esc_attr_e( 'Search (e.g. phone, maison, vinyle)…', 'ds-nice-chronicles' ); ?>" />
					<label class="screen-reader-text" for="<?php echo esc_attr( $input_id ); ?>-cat"><?php esc_html_e( 'Category', 'ds-nice-chronicles' ); ?></label>
					<select id="<?php echo esc_attr( $input_id ); ?>-cat" class="ds-icon-category">
						<option value=""><?php esc_html_e( 'All categories', 'ds-nice-chronicles' ); ?></option>
					</select>
				</div>
				<div class="ds-icon-grid" role="listbox" aria-label="<?php esc_attr_e( 'Icons', 'ds-nice-chronicles' ); ?>"></div>
				<p class="ds-icon-status" aria-live="polite"></p>
				<button type="button" class="button ds-icon-more" hidden><?php esc_html_e( 'Show more', 'ds-nice-chronicles' ); ?></button>
			</div>

			<details class="ds-icon-manual">
				<summary><?php esc_html_e( 'Enter the class manually', 'ds-nice-chronicles' ); ?></summary>
				<input type="text" id="<?php echo esc_attr( $input_id ); ?>" class="ds-icon-input" <?php $this->link(); ?> placeholder="solid fa-rocket" />
			</details>
		</div>
		<?php
	}
}
