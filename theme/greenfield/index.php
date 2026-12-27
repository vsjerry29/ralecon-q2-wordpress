<?php

get_header();
?>
<section class="page-header">
	<div class="container">
		<h1>
			<?php
			if ( is_search() ) {
				echo 'Search Results';
			} else {
				echo esc_html( get_bloginfo( 'name' ) );
			}
			?>
		</h1>
	</div>
</section>

<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="news-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'news-item' ); ?>>
						<p class="news-date"><?php echo esc_html( get_the_date() ); ?></p>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="pagination">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<p>No content found.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
