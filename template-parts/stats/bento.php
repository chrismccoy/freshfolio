<?php
/**
 * Stats page bento grid partial.
 */

defined( 'ABSPATH' ) || exit;

$context = isset( $args['context'] ) && is_array( $args['context'] )
	? $args['context']
	: freshfolio_stats_bento_context();

$data            = isset( $context['data'] ) && is_array( $context['data'] ) ? $context['data'] : [];
$total_eyebrow   = (string) ( $context['total_eyebrow'] ?? '' );
$total_sub       = (string) ( $context['total_sub'] ?? '' );
$bk_disc_lbl     = (string) ( $context['bk_disc_lbl'] ?? '' );
$bk_fe_lbl       = (string) ( $context['bk_fe_lbl'] ?? '' );
$bk_be_lbl       = (string) ( $context['bk_be_lbl'] ?? '' );
$distrib_title   = (string) ( $context['distrib_title'] ?? '' );
$facts_title     = (string) ( $context['facts_title'] ?? '' );
$fact_active_lbl = (string) ( $context['fact_active_lbl'] ?? '' );
$fact_disc_lbl   = (string) ( $context['fact_disc_lbl'] ?? '' );
$fact_total_lbl  = (string) ( $context['fact_total_lbl'] ?? '' );
$fact_be_lbl     = (string) ( $context['fact_be_lbl'] ?? '' );
$fact_fe_lbl     = (string) ( $context['fact_fe_lbl'] ?? '' );
$meta_cards      = isset( $context['meta_cards'] ) && is_array( $context['meta_cards'] ) ? $context['meta_cards'] : [];
$most_active     = $context['most_active'] ?? null;
?>
<section class="stats-body">
	<div class="container-bento">
		<div class="bento">

			<div class="b-total">
				<div class="inner">
					<?php if ( '' !== $total_eyebrow ) : ?>
						<span class="eyebrow"><?php echo esc_html( $total_eyebrow ); ?></span>
					<?php endif; ?>
					<p class="big-num"><?php echo esc_html( number_format_i18n( $data['total'] ) ); ?></p>
					<?php if ( '' !== $total_sub ) : ?>
						<p class="sub"><?php echo wp_kses_post( $total_sub ); ?></p>
					<?php endif; ?>
					<div class="breakdown">
						<div class="item">
							<span class="num"><?php echo esc_html( (string) $data['discipline_n'] ); ?></span>
							<span class="lbl"><?php echo esc_html( $bk_disc_lbl ); ?></span>
						</div>
						<div class="item">
							<span class="num"><?php echo esc_html( $data['pct_frontend'] . '%' ); ?></span>
							<span class="lbl"><?php echo esc_html( $bk_fe_lbl ); ?></span>
						</div>
						<div class="item">
							<span class="num"><?php echo esc_html( $data['pct_backend'] . '%' ); ?></span>
							<span class="lbl"><?php echo esc_html( $bk_be_lbl ); ?></span>
						</div>
					</div>
				</div>
			</div>

			<?php
			$render_order = array_keys( $data['stacks'] );
			$emitted      = 0;
			foreach ( $render_order as $slug ) :
				if ( ! isset( $data['stacks'][ $slug ] ) ) {
					continue;
				}
				$s = $data['stacks'][ $slug ];
				?>
				<div class="stat-card b-stat">
					<div class="stat-head">
						<div class="icon-tile <?php echo esc_attr( $s['icon_tile_class'] ); ?>">
							<?php freshfolio_render_icon( $s['icon'] ); ?>
						</div>
						<span class="stat-tag"><?php echo esc_html( $s['stat_tag'] ); ?></span>
					</div>
					<div>
						<p class="stat-num"><?php echo esc_html( number_format_i18n( $s['count'] ) ); ?></p>
						<p class="stat-name"><?php echo esc_html( $s['label'] ); ?></p>
						<?php if ( '' !== $s['subtitle'] ) : ?>
							<p class="stat-sub"><?php echo esc_html( $s['subtitle'] ); ?></p>
						<?php endif; ?>
					</div>
					<div class="bar-track">
						<div class="bar-fill <?php echo esc_attr( $s['bar_class'] ); ?>" style="width: <?php echo esc_attr( $s['bar_pct'] ); ?>%"></div>
					</div>
				</div>
				<?php
				$emitted++;
				if ( 2 === $emitted ) :
					?>
					<div class="card b-distrib">
						<?php if ( '' !== $distrib_title ) : ?>
							<h2 class="card-title"><?php echo esc_html( $distrib_title ); ?></h2>
						<?php endif; ?>
						<?php foreach ( $data['distribution'] as $row ) : ?>
							<div class="distrib-row">
								<div class="distrib-head">
									<span class="distrib-name"><?php echo esc_html( $row['label'] ); ?></span>
									<span class="distrib-count">
										<?php
										echo esc_html(
											sprintf(
												/* translators: %s: project count */
												_n( '%s project', '%s projects', $row['count'], FRESHFOLIO_TEXTDOMAIN ),
												number_format_i18n( $row['count'] )
											)
										);
										?>
									</span>
								</div>
								<div class="bar-track">
									<div class="bar-fill <?php echo esc_attr( $row['bar_class'] ); ?>" style="width: <?php echo esc_attr( $row['bar_pct'] ); ?>%"></div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>

					<div class="card b-facts">
						<?php if ( '' !== $facts_title ) : ?>
							<h2 class="card-title"><?php echo esc_html( $facts_title ); ?></h2>
						<?php endif; ?>
						<div class="facts-list">
							<div class="fact-row">
								<span class="fact-label"><?php echo esc_html( $fact_active_lbl ); ?></span>
								<?php if ( $most_active ) : ?>
									<span class="pill <?php echo esc_attr( $most_active['pill_class'] ); ?>"><?php echo esc_html( $most_active['label'] ); ?></span>
								<?php else : ?>
									<span class="fact-value">-</span>
								<?php endif; ?>
							</div>
							<div class="fact-row">
								<span class="fact-label"><?php echo esc_html( $fact_disc_lbl ); ?></span>
								<span class="fact-value"><?php echo esc_html( (string) $data['discipline_n'] ); ?></span>
							</div>
							<div class="fact-row">
								<span class="fact-label"><?php echo esc_html( $fact_total_lbl ); ?></span>
								<span class="fact-value"><?php echo esc_html( number_format_i18n( $data['total'] ) ); ?></span>
							</div>
							<div class="fact-row">
								<span class="fact-label"><?php echo esc_html( $fact_be_lbl ); ?></span>
								<span class="fact-value"><?php echo esc_html( $data['pct_backend'] . '%' ); ?></span>
							</div>
							<div class="fact-row">
								<span class="fact-label"><?php echo esc_html( $fact_fe_lbl ); ?></span>
								<span class="fact-value"><?php echo esc_html( $data['pct_frontend'] . '%' ); ?></span>
							</div>
						</div>
					</div>
					<?php
				endif;
			endforeach;
			?>

			<?php foreach ( $meta_cards as $card ) : ?>
				<div class="card b-meta">
					<div class="meta-card">
						<div class="meta-icon <?php echo esc_attr( $card['tone'] ); ?>">
							<?php freshfolio_render_icon( $card['icon'] ); ?>
						</div>
						<div class="meta-body">
							<?php if ( '' !== $card['num'] ) : ?>
								<span class="meta-num"><?php echo esc_html( $card['num'] ); ?></span>
							<?php endif; ?>
							<?php if ( '' !== $card['label'] ) : ?>
								<span class="meta-lbl"><?php echo esc_html( $card['label'] ); ?></span>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>

		</div>
	</div>
</section>
