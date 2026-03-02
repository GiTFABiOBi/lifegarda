<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php
		$class = 'entry-header-wrapper';    
		if ( ! has_post_thumbnail( get_the_ID() ) ) {
			$class .= ' no-image';
		}
	?>
	<div class="<?php echo esc_attr( $class ); ?>">
		<div class="entry-header-background">
			<?php the_post_thumbnail( 'luviana-x-large' ); ?>
		</div>
		<?php luviana_render_header_image(); ?>
		<div class="entry-header">
			<?php  the_title( '<h1 class="entry-title" style="text-transform:uppercase;">', '</h1>' ); ?>
		</div><!-- .entry-header -->
		<?php
		if ( has_excerpt() ):
			?>
			<div class="entry-summary">
				<?php
				the_excerpt();
				?>
			</div>
		<?php
		endif;
		?>

	</div>




	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages( array(
			'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'luviana' ),
			'after'  => '</div>',
		) );
		?>
	</div><!-- .entry-content -->

	<?php if ( get_edit_post_link() ) : ?>
		<footer class="entry-footer">
			<?php
			edit_post_link(
				sprintf(
					wp_kses(
						/* translators: %s: Name of current post. Only visible to screen readers */
						__( 'Edit <span class="screen-reader-text">%s</span>', 'luviana' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					get_the_title()
				),
				'<span class="edit-link">',
				'</span>'
			);
			?>
		</footer><!-- .entry-footer -->
	<?php endif; ?>
</article><!-- #post-<?php the_ID(); ?> -->