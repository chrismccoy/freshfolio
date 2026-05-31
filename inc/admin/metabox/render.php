<?php
/**
 * Project Details metabox render layer.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render the full metabox payload.
 */
function freshfolio_render_metabox( $post ) {
	wp_nonce_field( 'freshfolio_save_metabox', FRESHFOLIO_METABOX_NONCE );
	?>
	<div class="freshfolio-mb">
		<?php
		freshfolio_metabox_render_text_fields( $post->ID );
		freshfolio_metabox_render_status_field( $post->ID );
		freshfolio_metabox_render_url_fields( $post->ID );
		freshfolio_metabox_render_overview_field( $post->ID );
		freshfolio_metabox_render_screenshots_field( $post->ID );
		freshfolio_metabox_render_tech_stack_field( $post->ID );
		freshfolio_metabox_render_key_features_field( $post->ID );
		freshfolio_metabox_render_feature_blocks_field( $post->ID );
		freshfolio_metabox_render_clone_templates();
		?>
	</div>
	<?php
}

/**
 * Render the Year / Role / Type text rows.
 */
function freshfolio_metabox_render_text_fields( $post_id ) {
	$field_specs = [
		'year'   => [ 'label' => __( 'Year', FRESHFOLIO_TEXTDOMAIN ), 'placeholder' => __( 'e.g. 2024 or 2024 -> ongoing', FRESHFOLIO_TEXTDOMAIN ) ],
		'role'   => [ 'label' => __( 'Role', FRESHFOLIO_TEXTDOMAIN ), 'placeholder' => __( 'e.g. Lead developer, Designer, Team of 3', FRESHFOLIO_TEXTDOMAIN ) ],
		'type'   => [ 'label' => __( 'Type', FRESHFOLIO_TEXTDOMAIN ), 'placeholder' => __( 'e.g. Client project, Open source, Internal tool', FRESHFOLIO_TEXTDOMAIN ) ],
		'client' => [ 'label' => __( 'Client', FRESHFOLIO_TEXTDOMAIN ), 'placeholder' => __( 'e.g. Acme Inc, Internal / Personal project', FRESHFOLIO_TEXTDOMAIN ) ],
	];

	foreach ( $field_specs as $key => $spec ) {
		$value = freshfolio_get_project_meta( $post_id, $key );
		?>
		<div class="freshfolio-mb-row">
			<label for="freshfolio_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $spec['label'] ); ?></label>
			<input type="text" id="freshfolio_<?php echo esc_attr( $key ); ?>" name="freshfolio_<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>" placeholder="<?php echo esc_attr( $spec['placeholder'] ); ?>" />
		</div>
		<?php
	}
}

/**
 * Render the project Status `<select>`.
 */
function freshfolio_metabox_render_status_field( $post_id ) {
	$status         = freshfolio_get_project_meta( $post_id, 'status' );
	$status_choices = freshfolio_project_status_choices();
	?>
	<div class="freshfolio-mb-row">
		<label for="freshfolio_status"><?php esc_html_e( 'Status', FRESHFOLIO_TEXTDOMAIN ); ?></label>
		<select id="freshfolio_status" name="freshfolio_status">
			<?php foreach ( $status_choices as $key => $label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $status, $key ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<?php
}

/**
 * Render the View-live and Source-on-GitHub URL rows.
 */
function freshfolio_metabox_render_url_fields( $post_id ) {
	$field_specs = [
		'live_url'   => [ 'label' => __( 'View live URL', FRESHFOLIO_TEXTDOMAIN ),        'placeholder' => 'https://example.com' ],
		'github_url' => [ 'label' => __( 'Source on GitHub URL', FRESHFOLIO_TEXTDOMAIN ), 'placeholder' => 'https://github.com/...' ],
	];

	foreach ( $field_specs as $key => $spec ) {
		$value = freshfolio_get_project_meta( $post_id, $key );
		?>
		<div class="freshfolio-mb-row">
			<label for="freshfolio_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $spec['label'] ); ?></label>
			<input type="url" id="freshfolio_<?php echo esc_attr( $key ); ?>" name="freshfolio_<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>" placeholder="<?php echo esc_attr( $spec['placeholder'] ); ?>" />
		</div>
		<?php
	}
}

/**
 * Render the Overview textarea.
 */
function freshfolio_metabox_render_overview_field( $post_id ) {
	$overview = freshfolio_get_project_meta( $post_id, 'overview' );
	?>
	<div class="freshfolio-mb-row">
		<label for="freshfolio_overview"><?php esc_html_e( 'Overview', FRESHFOLIO_TEXTDOMAIN ); ?></label>
		<textarea id="freshfolio_overview" name="freshfolio_overview" rows="5"><?php echo esc_textarea( $overview ); ?></textarea>
	</div>
	<?php
}

/**
 * Render the Screenshots gallery picker.
 */
function freshfolio_metabox_render_screenshots_field( $post_id ) {
	$screenshot_ids = freshfolio_get_screenshots( $post_id );
	?>
	<div class="freshfolio-mb-row">
		<label><?php esc_html_e( 'Screenshots gallery', FRESHFOLIO_TEXTDOMAIN ); ?></label>
		<div>
			<button type="button" class="button" id="freshfolio-shots-pick"><?php esc_html_e( 'Add screenshots', FRESHFOLIO_TEXTDOMAIN ); ?></button>
			<div class="freshfolio-mb-shots" id="freshfolio-shots-list">
				<?php foreach ( $screenshot_ids as $shot_id ) :
					$thumb = wp_get_attachment_image_src( $shot_id, 'thumbnail' );
					if ( ! $thumb ) {
						continue;
					}
					?>
					<div class="freshfolio-mb-shot" data-id="<?php echo esc_attr( $shot_id ); ?>">
						<img src="<?php echo esc_url( $thumb[0] ); ?>" alt="" />
						<button type="button" class="button button-small freshfolio-shot-remove" aria-label="<?php esc_attr_e( 'Remove screenshot', FRESHFOLIO_TEXTDOMAIN ); ?>">&times;</button>
						<input type="hidden" name="freshfolio_screenshots[]" value="<?php echo esc_attr( $shot_id ); ?>" />
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Render the Feature blocks repeater.
 */
function freshfolio_metabox_render_feature_blocks_field( $post_id ) {
	$blocks = freshfolio_get_feature_blocks( $post_id );
	?>
	<div class="freshfolio-mb-row">
		<label><?php esc_html_e( 'Feature blocks', FRESHFOLIO_TEXTDOMAIN ); ?></label>
		<div>
			<div id="freshfolio-blocks">
				<?php foreach ( $blocks as $i => $block ) : ?>
					<div class="freshfolio-mb-block" data-index="<?php echo esc_attr( $i ); ?>">
						<p>
							<label><?php esc_html_e( 'Icon class', FRESHFOLIO_TEXTDOMAIN ); ?><br />
								<input type="text" name="freshfolio_blocks[<?php echo esc_attr( $i ); ?>][icon]" value="<?php echo esc_attr( $block['icon'] ); ?>" placeholder="fa-solid fa-link" />
							</label>
						</p>
						<p>
							<label><?php esc_html_e( 'Title', FRESHFOLIO_TEXTDOMAIN ); ?><br />
								<input type="text" name="freshfolio_blocks[<?php echo esc_attr( $i ); ?>][title]" value="<?php echo esc_attr( $block['title'] ); ?>" />
							</label>
						</p>
						<p>
							<label><?php esc_html_e( 'Accent color', FRESHFOLIO_TEXTDOMAIN ); ?><br />
								<select name="freshfolio_blocks[<?php echo esc_attr( $i ); ?>][color]">
									<?php foreach ( freshfolio_block_accent_color_labels() as $k => $v ) : ?>
										<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $block['color'], $k ); ?>><?php echo esc_html( $v ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
						</p>
						<div class="freshfolio-mb-block-features">
							<?php foreach ( $block['features'] as $feature ) : ?>
								<div class="feat">
									<input type="text" name="freshfolio_blocks[<?php echo esc_attr( $i ); ?>][features][]" value="<?php echo esc_attr( $feature ); ?>" />
									<button type="button" class="button freshfolio-feat-remove">&times;</button>
								</div>
							<?php endforeach; ?>
						</div>
						<p>
							<button type="button" class="button freshfolio-feat-add"><?php esc_html_e( '+ feature', FRESHFOLIO_TEXTDOMAIN ); ?></button>
							<button type="button" class="button-link-delete freshfolio-block-remove freshfolio-block-remove-right"><?php esc_html_e( 'Remove block', FRESHFOLIO_TEXTDOMAIN ); ?></button>
						</p>
					</div>
				<?php endforeach; ?>
			</div>
			<p>
				<button type="button" class="button button-primary" id="freshfolio-block-add"><?php esc_html_e( '+ feature block', FRESHFOLIO_TEXTDOMAIN ); ?></button>
			</p>
		</div>
	</div>
	<?php
}

/**
 * Render the Tech Stack repeater
 */
function freshfolio_metabox_render_tech_stack_field( $post_id ) {
	$rows = freshfolio_get_tech_stack( $post_id );
	?>
	<div class="freshfolio-mb-row">
		<label><?php esc_html_e( 'Tech stack', FRESHFOLIO_TEXTDOMAIN ); ?></label>
		<div>
			<div id="freshfolio-tech-stack">
				<?php foreach ( $rows as $i => $row ) : ?>
					<div class="freshfolio-mb-stackrow" data-index="<?php echo esc_attr( $i ); ?>">
						<p>
							<label><?php esc_html_e( 'Icon class', FRESHFOLIO_TEXTDOMAIN ); ?><br />
								<input type="text" name="freshfolio_tech_stack[<?php echo esc_attr( $i ); ?>][icon]" value="<?php echo esc_attr( $row['icon'] ); ?>" placeholder="fa-brands fa-react" />
							</label>
						</p>
						<p>
							<label><?php esc_html_e( 'Name', FRESHFOLIO_TEXTDOMAIN ); ?><br />
								<input type="text" name="freshfolio_tech_stack[<?php echo esc_attr( $i ); ?>][name]" value="<?php echo esc_attr( $row['name'] ); ?>" placeholder="React 18" />
							</label>
						</p>
						<p>
							<label><?php esc_html_e( 'Label', FRESHFOLIO_TEXTDOMAIN ); ?><br />
								<input type="text" name="freshfolio_tech_stack[<?php echo esc_attr( $i ); ?>][label]" value="<?php echo esc_attr( $row['label'] ); ?>" placeholder="Frontend" />
							</label>
						</p>
						<p>
							<label><?php esc_html_e( 'Icon color', FRESHFOLIO_TEXTDOMAIN ); ?><br />
								<select name="freshfolio_tech_stack[<?php echo esc_attr( $i ); ?>][icon_color]">
									<?php foreach ( freshfolio_block_accent_color_labels() as $k => $v ) : ?>
										<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $row['icon_color'], $k ); ?>><?php echo esc_html( $v ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
						</p>
						<p>
							<button type="button" class="button-link-delete freshfolio-stackrow-remove freshfolio-block-remove-right"><?php esc_html_e( 'Remove tech item', FRESHFOLIO_TEXTDOMAIN ); ?></button>
						</p>
					</div>
				<?php endforeach; ?>
			</div>
			<p>
				<button type="button" class="button button-primary" id="freshfolio-stackrow-add"><?php esc_html_e( '+ tech item', FRESHFOLIO_TEXTDOMAIN ); ?></button>
			</p>
		</div>
	</div>
	<?php
}

/**
 * Render the Key Features repeater
 */
function freshfolio_metabox_render_key_features_field( $post_id ) {
	$rows = freshfolio_get_key_features( $post_id );
	?>
	<div class="freshfolio-mb-row">
		<label><?php esc_html_e( 'Key features (icon + paragraph cards)', FRESHFOLIO_TEXTDOMAIN ); ?></label>
		<div>
			<div id="freshfolio-keyfeatures">
				<?php foreach ( $rows as $i => $row ) : ?>
					<div class="freshfolio-mb-keyfeature" data-index="<?php echo esc_attr( $i ); ?>">
						<p>
							<label><?php esc_html_e( 'Icon class', FRESHFOLIO_TEXTDOMAIN ); ?><br />
								<input type="text" name="freshfolio_key_features[<?php echo esc_attr( $i ); ?>][icon]" value="<?php echo esc_attr( $row['icon'] ); ?>" placeholder="fa-solid fa-bolt" />
							</label>
						</p>
						<p>
							<label><?php esc_html_e( 'Title', FRESHFOLIO_TEXTDOMAIN ); ?><br />
								<input type="text" name="freshfolio_key_features[<?php echo esc_attr( $i ); ?>][title]" value="<?php echo esc_attr( $row['title'] ); ?>" />
							</label>
						</p>
						<p>
							<label><?php esc_html_e( 'Description', FRESHFOLIO_TEXTDOMAIN ); ?><br />
								<textarea rows="3" name="freshfolio_key_features[<?php echo esc_attr( $i ); ?>][description]"><?php echo esc_textarea( $row['description'] ); ?></textarea>
							</label>
						</p>
						<p>
							<label><?php esc_html_e( 'Accent color', FRESHFOLIO_TEXTDOMAIN ); ?><br />
								<select name="freshfolio_key_features[<?php echo esc_attr( $i ); ?>][color]">
									<?php foreach ( freshfolio_block_accent_color_labels() as $k => $v ) : ?>
										<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $row['color'], $k ); ?>><?php echo esc_html( $v ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
						</p>
						<p>
							<button type="button" class="button-link-delete freshfolio-keyfeature-remove freshfolio-block-remove-right"><?php esc_html_e( 'Remove card', FRESHFOLIO_TEXTDOMAIN ); ?></button>
						</p>
					</div>
				<?php endforeach; ?>
			</div>
			<p>
				<button type="button" class="button button-primary" id="freshfolio-keyfeature-add"><?php esc_html_e( '+ key feature card', FRESHFOLIO_TEXTDOMAIN ); ?></button>
			</p>
		</div>
	</div>
	<?php
}

/**
 * Add the `<template>` clone seeds used by the metabox JS.
 */
function freshfolio_metabox_render_clone_templates() {
	?>
	<template id="freshfolio-block-template">
		<div class="freshfolio-mb-block" data-index="__INDEX__">
			<p>
				<label><?php esc_html_e( 'Icon class', FRESHFOLIO_TEXTDOMAIN ); ?><br />
					<input type="text" name="freshfolio_blocks[__INDEX__][icon]" placeholder="fa-solid fa-link" />
				</label>
			</p>
			<p>
				<label><?php esc_html_e( 'Title', FRESHFOLIO_TEXTDOMAIN ); ?><br />
					<input type="text" name="freshfolio_blocks[__INDEX__][title]" />
				</label>
			</p>
			<p>
				<label><?php esc_html_e( 'Accent color', FRESHFOLIO_TEXTDOMAIN ); ?><br />
					<select name="freshfolio_blocks[__INDEX__][color]">
						<?php foreach ( freshfolio_block_accent_color_labels() as $k => $v ) : ?>
							<option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $v ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
			</p>
			<div class="freshfolio-mb-block-features"></div>
			<p>
				<button type="button" class="button freshfolio-feat-add"><?php esc_html_e( '+ feature', FRESHFOLIO_TEXTDOMAIN ); ?></button>
				<button type="button" class="button-link-delete freshfolio-block-remove freshfolio-block-remove-right"><?php esc_html_e( 'Remove block', FRESHFOLIO_TEXTDOMAIN ); ?></button>
			</p>
		</div>
	</template>

	<template id="freshfolio-feature-row-template">
		<div class="feat">
			<input type="text" name="freshfolio_blocks[__INDEX__][features][]" />
			<button type="button" class="button freshfolio-feat-remove">&times;</button>
		</div>
	</template>

	<template id="freshfolio-shot-template">
		<div class="freshfolio-mb-shot" data-id="__ID__">
			<img src="__SRC__" alt="" />
			<button type="button" class="button button-small freshfolio-shot-remove" aria-label="<?php esc_attr_e( 'Remove screenshot', FRESHFOLIO_TEXTDOMAIN ); ?>">&times;</button>
			<input type="hidden" name="freshfolio_screenshots[]" value="__ID__" />
		</div>
	</template>

	<template id="freshfolio-stackrow-template">
		<div class="freshfolio-mb-stackrow" data-index="__INDEX__">
			<p>
				<label><?php esc_html_e( 'Icon class', FRESHFOLIO_TEXTDOMAIN ); ?><br />
					<input type="text" name="freshfolio_tech_stack[__INDEX__][icon]" placeholder="fa-brands fa-react" />
				</label>
			</p>
			<p>
				<label><?php esc_html_e( 'Name', FRESHFOLIO_TEXTDOMAIN ); ?><br />
					<input type="text" name="freshfolio_tech_stack[__INDEX__][name]" placeholder="React 18" />
				</label>
			</p>
			<p>
				<label><?php esc_html_e( 'Label', FRESHFOLIO_TEXTDOMAIN ); ?><br />
					<input type="text" name="freshfolio_tech_stack[__INDEX__][label]" placeholder="Frontend" />
				</label>
			</p>
			<p>
				<label><?php esc_html_e( 'Icon color', FRESHFOLIO_TEXTDOMAIN ); ?><br />
					<select name="freshfolio_tech_stack[__INDEX__][icon_color]">
						<?php foreach ( freshfolio_block_accent_color_labels() as $k => $v ) : ?>
							<option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $v ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
			</p>
			<p>
				<button type="button" class="button-link-delete freshfolio-stackrow-remove freshfolio-block-remove-right"><?php esc_html_e( 'Remove tech item', FRESHFOLIO_TEXTDOMAIN ); ?></button>
			</p>
		</div>
	</template>

	<template id="freshfolio-keyfeature-template">
		<div class="freshfolio-mb-keyfeature" data-index="__INDEX__">
			<p>
				<label><?php esc_html_e( 'Icon class', FRESHFOLIO_TEXTDOMAIN ); ?><br />
					<input type="text" name="freshfolio_key_features[__INDEX__][icon]" placeholder="fa-solid fa-bolt" />
				</label>
			</p>
			<p>
				<label><?php esc_html_e( 'Title', FRESHFOLIO_TEXTDOMAIN ); ?><br />
					<input type="text" name="freshfolio_key_features[__INDEX__][title]" />
				</label>
			</p>
			<p>
				<label><?php esc_html_e( 'Description', FRESHFOLIO_TEXTDOMAIN ); ?><br />
					<textarea rows="3" name="freshfolio_key_features[__INDEX__][description]"></textarea>
				</label>
			</p>
			<p>
				<label><?php esc_html_e( 'Accent color', FRESHFOLIO_TEXTDOMAIN ); ?><br />
					<select name="freshfolio_key_features[__INDEX__][color]">
						<?php foreach ( freshfolio_block_accent_color_labels() as $k => $v ) : ?>
							<option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $v ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
			</p>
			<p>
				<button type="button" class="button-link-delete freshfolio-keyfeature-remove freshfolio-block-remove-right"><?php esc_html_e( 'Remove card', FRESHFOLIO_TEXTDOMAIN ); ?></button>
			</p>
		</div>
	</template>
	<?php
}
